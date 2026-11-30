# VANSPOR STORE – Demo E-Ticaret

*Taraftarın tutkusu, şehrin ruhu.*

Van temalı özgün taraftar ürünleri için Laravel 12 + Blade + Tailwind CSS + Alpine.js ile geliştirilmiş demo mağaza ve yönetim paneli. Hostinger paylaşımlı hostingde, Node.js veya ücretli servis gerektirmeden çalışır.

- 58 özgün ürün (16 kategori, 6 koleksiyon), her renk için ön / arka / detay SVG mockup
- Sepet ve demo sipariş sistemi (ödeme / kart bilgisi yok)
- Türkçe yönetim paneli: dashboard, ürün, kategori, koleksiyon, sipariş, banner, ayarlar
- Kurulum: [KURULUM.md](KURULUM.md) · Testler: [TEST_RAPORU.md](TEST_RAPORU.md)

> Bu bir demodur. Ürünler resmî lisanslı değildir; hiçbir kulüp logosu veya resmî marka görseli kullanılmamıştır.

## Ürün görselleri ve lisanslar

Ürün fotoğrafları, [Pexels lisansı](https://www.pexels.com/license/) ile ücretsiz kullanılabilen boş (baskısız) stok fotoğraflar temel alınarak hazırlanmış mockup'lardır. Giysiler yeniden renklendirilmiş, baskılar bu proje için çizilmiş özgün SVG tasarımlardan kumaş kıvrımlarına uydurularak eklenmiştir. Hiçbir kulüp logosu veya tescilli marka görseli kullanılmamıştır.

Kullanılan Pexels fotoğraf numaraları: 12039633, 11671964, 9558601, 9558713, 8217308, 8217415, 8217516, 18819441, 18819442, 6311503, 9869067, 6786896, 11075707, 13360742, 6373486, 12486012, 8015700, 6373160, 13261413 (`https://www.pexels.com/photo/<numara>/`).

Görseller `public/images/products/{kod}/{renk}-{front|back|detail}.webp` yolunda durur. `CatalogImages` bir ürün için WEBP bulursa onu kullanır, bulamazsa SVG çizimini üretir; yeni ürünler bu sayede görselsiz kalmaz.
