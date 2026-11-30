<?php

namespace Tests\Feature;

use App\Models\Collection;
use App\Models\Order;
use App\Models\Product;
use App\Support\Cart;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_catalog_seeded_with_at_least_50_demo_products(): void
    {
        $this->assertGreaterThanOrEqual(50, Product::count());
        $this->assertSame(0, Product::where('status', '!=', 'DEMO')->count());
        $this->assertSame(16, \App\Models\Category::count());
        foreach (Product::all() as $p) {
            $this->assertNotEmpty($p->colors, $p->code);
            $this->assertNotEmpty($p->sizes, $p->code);
            foreach ($p->images as $color => $views) {
                foreach (['front', 'back', 'detail'] as $v) {
                    $this->assertFileExists(public_path($views[$v]), "$p->code $color $v");
                }
            }
        }
    }

    public function test_public_pages_render(): void
    {
        $p = Product::first();
        $this->get('/')->assertOk()->assertSee('VANSPOR')->assertSee('Çok satanlar')->assertSee('Yeni drop');
        $this->get('/magaza')->assertOk();
        $this->get('/magaza?kategori=hoodie&sirala=fiyat-artan')->assertOk()->assertSee('Hoodie');
        $this->get('/magaza?q=kedi')->assertOk()->assertSee('Van Kedisi');
        $this->get('/urun/'.$p->slug)->assertOk()->assertSee($p->name)->assertSee($p->code)->assertSee('Benzer ürünler');
        $this->get('/koleksiyon/'.Collection::first()->slug)->assertOk();
        $this->get('/sepet')->assertOk()->assertSee('Sepet bomboş');
        $this->get('/demo-hakkinda')->assertOk();
        $this->get('/urun/olmayan-urun')->assertNotFound();
    }

    public function test_product_view_counter_increments_once_per_session(): void
    {
        $p = Product::first();
        $before = $p->views;
        $this->get('/urun/'.$p->slug);
        $this->get('/urun/'.$p->slug);
        $this->assertSame($before + 1, $p->fresh()->views);
    }

    public function test_unpublished_product_is_hidden(): void
    {
        $p = Product::first();
        $p->update(['is_published' => false]);
        $this->get('/urun/'.$p->slug)->assertNotFound();
    }

    public function test_sql_injection_attempt_in_search_is_harmless(): void
    {
        $this->get('/magaza?q='.urlencode("' OR 1=1 -- "))->assertOk()->assertSee('Burada kimse yok');
        $this->assertGreaterThanOrEqual(50, Product::count());
    }

    public function test_cart_add_update_remove_and_totals(): void
    {
        $p = Product::where('code', 'VS-TS-001')->first();
        $this->post('/sepet', ['product_id' => $p->id, 'color' => 'Kırmızı', 'size' => 'M', 'qty' => 2])->assertSessionHas('cart_added');
        $this->assertSame(2, Cart::count());
        $key = array_key_first(Cart::raw());
        $this->get('/sepet')->assertOk()->assertSee($p->name)->assertSee('Kırmızı');

        $this->patch("/sepet/$key", ['qty' => 3])->assertRedirect('/sepet');
        $this->assertSame(3, Cart::count());
        $totals = Cart::totals();
        $this->assertEquals(549 * 3, $totals['subtotal']);
        $this->assertEquals(0, $totals['shipping']); // 750 üzeri ücretsiz

        $this->delete("/sepet/$key")->assertRedirect('/sepet');
        $this->assertSame(0, Cart::count());
    }

    public function test_cart_shipping_fee_below_limit(): void
    {
        $p = Product::where('code', 'VS-ST-002')->first(); // 59 TL
        $this->post('/sepet', ['product_id' => $p->id, 'color' => 'Beyaz', 'size' => 'Tekli']);
        $t = Cart::totals();
        $this->assertEquals(79.90, $t['shipping']);
        $this->assertEquals(59 + 79.90, $t['total']);
    }

    public function test_cart_rejects_invalid_options(): void
    {
        $p = Product::where('code', 'VS-TS-001')->first();
        $this->post('/sepet', ['product_id' => $p->id, 'color' => 'Mor', 'size' => 'M'])->assertSessionHasErrors('color');
        $this->post('/sepet', ['product_id' => $p->id, 'color' => 'Siyah', 'size' => 'XXXL'])->assertSessionHasErrors('size');
        $this->post('/sepet', ['product_id' => $p->id, 'color' => 'Siyah', 'size' => 'M', 'qty' => 99])->assertSessionHasErrors('qty');
        $this->post('/sepet', ['product_id' => 999999])->assertSessionHasErrors('product_id');
        $this->assertSame(0, Cart::count());
    }

    public function test_demo_checkout_creates_demo_order(): void
    {
        $p = Product::where('code', 'VS-HD-001')->first();
        $sold = $p->sold_count;
        $this->post('/sepet', ['product_id' => $p->id, 'color' => 'Siyah', 'size' => 'L', 'qty' => 1]);

        $this->post('/siparis', [])->assertSessionHasErrors(['customer_name', 'customer_email', 'customer_phone', 'city', 'address', 'demo_ok']);

        $res = $this->post('/siparis', [
            'customer_name' => 'Test Taraftar', 'customer_email' => 'test@example.com', 'customer_phone' => '0532 000 00 00',
            'city' => 'Van', 'district' => 'Tuşba', 'address' => 'Deneme Mahallesi, Göl Sokak No: 65', 'demo_ok' => '1',
        ]);
        $order = Order::latest('id')->first();
        $res->assertRedirect(route('checkout.success', $order->order_number));
        $this->assertTrue($order->is_demo);
        $this->assertSame('beklemede', $order->status);
        $this->assertMatchesRegularExpression('/^VS-DEMO-\d{6}-[A-F0-9]{5}$/', $order->order_number);
        $this->assertCount(1, $order->items);
        $this->assertEquals(1249, $order->total);
        $this->assertSame($sold + 1, $p->fresh()->sold_count);
        $this->assertSame(0, Cart::count());
        $this->get(route('checkout.success', $order->order_number))->assertOk()->assertSee($order->order_number)->assertSee('DEMO');
    }

    public function test_success_page_is_private_to_buyer_session(): void
    {
        $order = Order::first();
        $this->get(route('checkout.success', $order->order_number))->assertNotFound();
    }

    public function test_checkout_with_empty_cart_redirects(): void
    {
        $this->get('/siparis')->assertRedirect('/sepet');
    }

    public function test_newsletter_signup(): void
    {
        $this->post('/bulten', ['email' => 'Fan@Example.com'])->assertSessionHas('success');
        $this->assertDatabaseHas('newsletter_subscribers', ['email' => 'fan@example.com']);
        $this->post('/bulten', ['email' => 'gecersiz'])->assertSessionHasErrors('email');
    }
}
