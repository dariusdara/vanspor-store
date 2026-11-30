# Vanspor Store – Test Raporu

**Tarih:** 30 Kasım 2026 · **Sürüm:** Demo 1.0 · **Ortam:** PHP 8.3, Laravel 12.74

## Özet

| Test türü | Sonuç |
|---|---|
| Otomatik testler (SQLite) | **25/25 geçti**, 678 kontrol |
| Otomatik testler (MariaDB/MySQL) | **25/25 geçti**, 678 kontrol |
| Hostinger paket testi (vanspor_app + public_html düzeni) | Geçti: migrate + seed, ana sayfa ve ürün sayfası 200 |
| Tarayıcı uçtan uca akış (Chromium) | Geçti: ürün seç → sepete ekle → demo sipariş → panelde görünür; JS hatası yok |
| Mobil görünüm (390 px) | Geçti: mobil menü, hero, ürün sayfası |

## Otomatik test kapsamı

### Mağaza (12 test)
- En az 50 ürün (58) seed edilir, hepsi **DEMO** durumunda; 16 kategori; her ürünün renk, beden ve her renk için ön / arka / detay görseli diskte mevcut.
- Ana sayfa, mağaza, kategori filtresi, sıralama, arama, ürün detayı, koleksiyon, sepet ve "Demo hakkında" sayfaları açılır; olmayan ürün 404.
- Ürün görüntülenme sayacı oturum başına bir kez artar.
- Yayından kaldırılan ürün mağazada görünmez.
- SQL injection denemesi (`' OR 1=1 --`) zararsız: sonuç yok, veri bozulmaz.
- Sepet: ekleme, miktar değiştirme, silme, ara toplam, 750 ₺ üzeri ücretsiz kargo, altında 79,90 ₺ kargo.
- Geçersiz renk / beden / adet (99) / ürün reddedilir.
- Demo sipariş: zorunlu alan doğrulaması, "demo olduğunu onaylıyorum" zorunlu, sipariş numarası `VS-DEMO-YYMMDD-XXXXX`, durum "beklemede (demo)", `is_demo=1`, kalemler kaydedilir, satış adedi artar, sepet boşalır.
- Sipariş onay sayfası sadece siparişi veren oturuma açık.
- Boş sepetle sipariş sayfası sepete yönlendirir.
- Bülten kaydı ve geçersiz e-posta doğrulaması.

### Yönetim paneli (13 test)
- Ziyaretçi ve yönetici olmayan kullanıcı tüm panel sayfalarından girişe yönlendirilir.
- Şifre bcrypt ile saklanır; yanlış şifre reddedilir, doğru şifre girer.
- Giriş denemesi sınırı: 5 hatalı denemeden sonra doğru şifre de geçici olarak reddedilir.
- İlk girişte şifre değişikliği zorunlu; zayıf şifre (10 karakter, harf + rakam kuralı) reddedilir.
- Dashboard ve 13 panel sayfası hatasız açılır; örnek veriler "Örnek veri" etiketiyle işaretli.
- Ürün ekle (renk bazlı görsel + kapak görseli yükleme), düzenle (fiyat, stok, durum), yayın aç/kapa, sil (yüklenen dosya da silinir).
- Yükleme güvenliği: `.php`, `.svg` ve 5 MB dosya reddedilir.
- Ürün formu doğrulaması (eski fiyat > satış fiyatı, benzersiz kod vb.).
- Kategori oluştur / düzenle / görsel yükle / sil; içinde ürün olan kategori silinemez.
- Koleksiyon oluştur, ürün ekle, görsel yükle; mağazada görünür.
- Sipariş durumu değiştir, geçersiz durum reddedilir, sipariş iptal.
- Banner ekle, `javascript:` bağlantısı reddedilir, sırala (yukarı/aşağı), sil.
- Ayarlar: slogan, iletişim, sosyal medya, logo yükleme; değişiklik mağazada anında görünür; geçersiz URL reddedilir.

## Manuel kontroller
- CSRF: Laravel `VerifyCsrfToken` tüm POST/PUT/PATCH/DELETE isteklerinde aktif (formlarda `@csrf`).
- `.env` web kökü dışında; `.htaccess` gizli dosyaları ve `uploads/` içinde PHP çalıştırmayı engelliyor.
- Görseller tamamen özgün SVG; harici görsel, font veya CDN bağımlılığı yok (fontlar ve Alpine.js yerel).
- Sayfa ağırlığı: CSS 54 KB (minify), Alpine.js 44 KB, ürün görselleri 3–8 KB SVG.

## Bilinen sınırlamalar (demo kapsamı)
- Gerçek ödeme, kargo entegrasyonu ve e-posta gönderimi yok (bilinçli olarak).
- Dashboard'daki aylık satış grafiği ve başlangıç görüntülenme sayıları örnek veridir; panelde işaretlidir.
- Ürün görselleri temsilî mockup'tır; gerçek ürün fotoğrafları panelden yüklenebilir.
