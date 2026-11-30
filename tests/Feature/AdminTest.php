<?php

namespace Tests\Feature;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Collection;
use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private function admin(bool $mustChange = false): User
    {
        return User::create(['name' => 'Test Admin', 'email' => 'a@test.local', 'password' => 'GucluSifre123', 'is_admin' => true, 'must_change_password' => $mustChange]);
    }

    public function test_guests_and_non_admins_are_blocked(): void
    {
        foreach (['/yonetim', '/yonetim/urunler', '/yonetim/siparisler', '/yonetim/ayarlar', '/yonetim/bannerlar'] as $u) {
            $this->get($u)->assertRedirect(route('admin.login'));
        }
        $user = User::create(['name' => 'Müşteri', 'email' => 'm@test.local', 'password' => 'x12345678', 'is_admin' => false]);
        $this->actingAs($user)->get('/yonetim')->assertRedirect(route('admin.login'));
    }

    public function test_password_is_hashed_and_login_works(): void
    {
        $u = $this->admin();
        $this->assertNotSame('GucluSifre123', $u->getRawOriginal('password'));
        $this->assertTrue(Hash::check('GucluSifre123', $u->password));
        $this->post('/yonetim/giris', ['email' => 'a@test.local', 'password' => 'yanlis'])->assertSessionHasErrors('email');
        $this->post('/yonetim/giris', ['email' => 'a@test.local', 'password' => 'GucluSifre123'])->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($u);
    }

    public function test_login_is_rate_limited(): void
    {
        $this->admin();
        for ($i = 0; $i < 5; $i++) {
            $this->post('/yonetim/giris', ['email' => 'a@test.local', 'password' => 'yanlis']);
        }
        $this->post('/yonetim/giris', ['email' => 'a@test.local', 'password' => 'GucluSifre123'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_first_login_forces_password_change(): void
    {
        $u = $this->admin(true);
        $this->actingAs($u)->get('/yonetim')->assertRedirect(route('admin.password'));
        $this->actingAs($u)->put('/yonetim/sifre', ['current_password' => 'GucluSifre123', 'password' => 'kisa', 'password_confirmation' => 'kisa'])->assertSessionHasErrors('password');
        $this->actingAs($u)->put('/yonetim/sifre', ['current_password' => 'GucluSifre123', 'password' => 'YeniSifre2026', 'password_confirmation' => 'YeniSifre2026'])->assertRedirect(route('admin.dashboard'));
        $this->assertFalse($u->fresh()->must_change_password);
        $this->actingAs($u->fresh())->get('/yonetim')->assertOk();
    }

    public function test_dashboard_and_all_admin_pages_render(): void
    {
        $this->actingAs($this->admin());
        $this->get('/yonetim')->assertOk()->assertSee('Örnek veri')->assertSee('Son siparişler')->assertSee('En çok incelenen');
        $p = Product::first();
        foreach (['/yonetim/urunler', '/yonetim/urunler/create', "/yonetim/urunler/{$p->slug}/edit", '/yonetim/kategoriler', '/yonetim/kategoriler/create',
            '/yonetim/koleksiyonlar', '/yonetim/koleksiyonlar/create', '/yonetim/bannerlar', '/yonetim/bannerlar/create', '/yonetim/siparisler',
            '/yonetim/siparisler/'.Order::first()->id, '/yonetim/ayarlar', '/yonetim/sifre'] as $u) {
            $this->get($u)->assertOk();
        }
    }

    public function test_product_crud_with_image_upload(): void
    {
        $this->actingAs($this->admin());
        $cat = Category::first();
        $res = $this->post('/yonetim/urunler', [
            'name' => 'Test Ürünü', 'code' => 'vs-test-1', 'category_id' => $cat->id, 'price' => 300, 'old_price' => 400, 'stock' => 5,
            'sizes_text' => 'S, M', 'status' => 'DEMO', 'is_published' => 1,
            'colors' => [['name' => 'Siyah', 'hex' => '#121212']],
            'color_images' => [['front' => UploadedFile::fake()->image('on.jpg', 800, 1000)]],
            'main_image_upload' => UploadedFile::fake()->image('kapak.png', 800, 1000),
        ]);
        $p = Product::where('code', 'VS-TEST-1')->firstOrFail();
        $res->assertRedirect(route('admin.products.edit', $p));
        $this->assertSame(['S', 'M'], $p->sizes);
        $this->assertFileExists(public_path($p->main_image));
        $this->assertFileExists(public_path($p->images['Siyah']['front']));
        $this->get('/urun/'.$p->slug)->assertOk();

        $this->put(route('admin.products.update', $p), ['name' => 'Test Ürünü 2', 'code' => 'VS-TEST-1', 'category_id' => $cat->id, 'price' => 250, 'stock' => 9, 'status' => 'AKTİF', 'colors' => [['name' => 'Siyah', 'hex' => '#121212']]])->assertSessionHasNoErrors();
        $p = $p->fresh();
        $this->assertEquals(250, $p->price);
        $this->assertSame(9, $p->stock);
        $this->assertFalse($p->is_published);

        $this->patch(route('admin.products.toggle', $p))->assertSessionHas('success');
        $this->assertTrue($p->fresh()->is_published);

        $main = $p->main_image;
        $this->delete(route('admin.products.destroy', $p))->assertRedirect(route('admin.products.index'));
        $this->assertModelMissing($p);
        $this->assertFileDoesNotExist(public_path($main));
    }

    public function test_upload_rejects_dangerous_or_large_files(): void
    {
        $this->actingAs($this->admin());
        $cat = Category::first();
        $base = ['name' => 'X', 'code' => 'VS-X-1', 'category_id' => $cat->id, 'price' => 10, 'stock' => 1, 'status' => 'DEMO'];
        $this->post('/yonetim/urunler', $base + ['main_image_upload' => UploadedFile::fake()->createWithContent('kotu.php', '<?php echo 1;')])->assertSessionHasErrors('main_image_upload');
        $this->post('/yonetim/urunler', $base + ['main_image_upload' => UploadedFile::fake()->createWithContent('x.svg', '<svg onload="alert(1)"/>')])->assertSessionHasErrors('main_image_upload');
        $this->post('/yonetim/urunler', $base + ['main_image_upload' => UploadedFile::fake()->image('buyuk.jpg')->size(5000)])->assertSessionHasErrors('main_image_upload');
        $this->assertDatabaseMissing('products', ['code' => 'VS-X-1']);
    }

    public function test_product_validation(): void
    {
        $this->actingAs($this->admin());
        $this->post('/yonetim/urunler', ['name' => '', 'code' => 'VS-TS-001', 'price' => 100, 'old_price' => 50])->assertSessionHasErrors(['name', 'code', 'category_id', 'old_price', 'stock']);
    }

    public function test_category_crud_and_delete_protection(): void
    {
        $this->actingAs($this->admin());
        $this->post('/yonetim/kategoriler', ['name' => 'Yeni Kategori', 'is_active' => 1, 'image_upload' => UploadedFile::fake()->image('k.webp')])->assertRedirect(route('admin.categories.index'));
        $c = Category::where('slug', 'yeni-kategori')->firstOrFail();
        $this->assertNotNull($c->image);
        $this->put("/yonetim/kategoriler/{$c->id}", ['name' => 'Yeni Kategori 2', 'slug' => 'yeni-kategori'])->assertSessionHasNoErrors();
        $this->assertSame('Yeni Kategori 2', $c->fresh()->name);
        $this->delete("/yonetim/kategoriler/{$c->id}")->assertSessionHas('success');
        $full = Category::has('products')->first();
        $this->delete("/yonetim/kategoriler/{$full->id}")->assertSessionHas('error');
        $this->assertModelExists($full);
    }

    public function test_collection_management(): void
    {
        $this->actingAs($this->admin());
        $ids = Product::limit(3)->pluck('id')->all();
        $this->post('/yonetim/koleksiyonlar', ['name' => 'Kış Serisi', 'theme' => 'dark', 'is_active' => 1, 'products' => $ids, 'image_upload' => UploadedFile::fake()->image('c.jpg')])->assertRedirect(route('admin.collections.index'));
        $col = Collection::where('slug', 'kis-serisi')->firstOrFail();
        $this->assertSame(3, $col->products()->count());
        $this->get('/koleksiyon/kis-serisi')->assertOk();
    }

    public function test_order_status_and_cancel(): void
    {
        $this->actingAs($this->admin());
        $o = Order::where('status', 'beklemede')->first();
        $this->patch("/yonetim/siparisler/{$o->id}/durum", ['status' => 'kargoda'])->assertSessionHas('success');
        $this->assertSame('kargoda', $o->fresh()->status);
        $this->patch("/yonetim/siparisler/{$o->id}/durum", ['status' => 'uydurma'])->assertSessionHasErrors('status');
        $this->patch("/yonetim/siparisler/{$o->id}/iptal");
        $this->assertSame('iptal', $o->fresh()->status);
    }

    public function test_banner_management_and_ordering(): void
    {
        $this->actingAs($this->admin());
        $this->post('/yonetim/bannerlar', ['title' => 'Yeni Banner', 'theme' => 'dark', 'is_active' => 1, 'button_url' => '/magaza', 'image_upload' => UploadedFile::fake()->image('b.jpg', 1600, 900)])->assertRedirect(route('admin.banners.index'));
        $this->post('/yonetim/bannerlar', ['title' => 'Kötü', 'theme' => 'dark', 'button_url' => 'javascript:alert(1)'])->assertSessionHasErrors('button_url');
        $b = Banner::where('title', 'Yeni Banner')->first();
        $this->assertSame(3, $b->sort_order);
        $this->patch("/yonetim/bannerlar/{$b->id}/yukari");
        $this->assertSame(2, $b->fresh()->sort_order);
        $first = Banner::orderBy('sort_order')->first();
        $this->delete("/yonetim/bannerlar/{$first->id}");
        $this->assertModelMissing($first);
    }

    public function test_settings_update_reflects_on_storefront(): void
    {
        $this->actingAs($this->admin());
        $this->put('/yonetim/ayarlar', ['store_name' => 'VANSPOR STORE', 'hero_slogan' => 'TEST SLOGANI', 'contact_phone' => '0432 111 11 11', 'instagram' => 'https://instagram.com/test', 'logo_upload' => UploadedFile::fake()->image('logo.png', 300, 100)])->assertSessionHas('success');
        $this->assertSame('TEST SLOGANI', Setting::get('hero_slogan'));
        $this->assertStringStartsWith('uploads/logo/', Setting::get('logo'));
        $this->get('/')->assertSee('TEST SLOGANI')->assertSee('0432 111 11 11');
        $this->put('/yonetim/ayarlar', ['store_name' => 'VANSPOR STORE', 'instagram' => 'bağlantı değil'])->assertSessionHasErrors('instagram');
    }

    protected function tearDown(): void
    {
        // test yüklemelerini temizle
        File::deleteDirectory(public_path('uploads'));
        parent::tearDown();
    }
}
