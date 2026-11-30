# Vanspor Store – Hostinger Kurulum Rehberi

Bu rehber, Vanspor Store demo mağazasını **mevcut Hostinger paylaşımlı hosting hesabına**, ücretsiz geçici alan adıyla (`*.hostingersite.com`) kurmayı anlatır. Hiçbir ücretli servis, eklenti veya alan adı gerekmez. Sunucuda Node.js, Composer veya SSH **zorunlu değildir**; her şey hazır derlenmiş olarak gelir.

## Gereksinimler (Hostinger Premium planında hazır)

| Gereksinim | Durum (hesabınızda kontrol edildi) |
|---|---|
| PHP 8.2+ | PHP 8.3 aktif |
| MySQL / MariaDB | Var |
| PHP eklentileri: pdo_mysql, mbstring, fileinfo, zip, gd, intl | Hepsi açık |
| SSH / Composer | Var ama gerekmez |
| Node.js | Gerekmez (CSS/JS önceden derlendi) |

## Dizin yapısı

```
domains/<alan-adınız>/
├── vanspor_app/        ← Laravel uygulaması (web'den ERİŞİLEMEZ: .env, kod, vendor, storage)
└── public_html/        ← Sadece herkese açık dosyalar (index.php, css, js, fonts, images, uploads)
```

Laravel'in `public` klasörü doğrudan `public_html` olarak yayınlanır; `.env` ve kaynak kod web kökünün **dışında** kalır. `storage:link` (symlink) gerekmez: yönetim panelinden yüklenen görseller doğrudan `public_html/uploads/` altına kaydedilir.

## Hazır durumda olanlar

- Hostinger hesabında yeni site: **noted-forestgreen-wolverine-96.hostingersite.com** (boş, ücretsiz geçici alan adı)
- MySQL veritabanı ve kullanıcısı bu siteye bağlı olarak oluşturuldu (bilgiler size ayrıca iletildi).

## Kurulum – 5 dakika (Dosya Yöneticisi ile, SSH gerekmez)

1. **hPanel → Web Siteleri → noted-forestgreen-wolverine-96… → Dosya Yöneticisi**'ni açın ve `public_html` klasörüne girin. İçinde varsayılan bir `default.php` / `index.html` varsa silin.
2. Şu iki dosyayı `public_html` içine yükleyin:
   - `vanspor_package.zip` (≈26 MB)
   - `install.php`
3. Tarayıcıda açın: `https://<alan-adınız>/install.php?token=<install_token.txt içindeki kod>`
4. **1. Adım – Paketi aç** düğmesine basın. (`vanspor_app/` ve `public_html/` dosyaları yerine yerleşir.)
5. **2. Adım** formunu doldurun:
   - Veritabanı sunucusu: `127.0.0.1` (değiştirmeyin)
   - Veritabanı adı / kullanıcı / şifre: hPanel → Veritabanları'ndaki bilgiler
   - Site adresi: `https://<alan-adınız>`
   - Yönetici e-postası ve geçici şifre (en az 10 karakter)
   
   **Kurulumu tamamla**'ya basın. Tablolar oluşturulur, 58 demo ürün, 16 kategori, 6 koleksiyon, 3 banner ve 6 örnek sipariş eklenir, ürün görselleri üretilir ve önbellekler hazırlanır.
6. **3. Adım – Kurulum dosyalarını sil** düğmesine basın. `install.php` ve zip silinir. (Silinmezse Dosya Yöneticisi'nden elle silin.)
7. `https://<alan-adınız>/yonetim/giris` adresinden giriş yapın. **İlk girişte şifrenizi değiştirmeniz istenir.**

### Alternatif: phpMyAdmin ile veritabanı içe aktarma

`database/sql/vanspor_demo.sql` dosyası hazır bir MySQL yedeğidir (yönetici hesabı içermez). hPanel → phpMyAdmin → İçe Aktar ile yükleyebilirsiniz. Ardından yine `install.php` 2. adımını çalıştırın; mevcut veriler korunur, yalnızca yönetici hesabı eklenir.

### Alternatif: SSH ile kurulum

```bash
cd ~/domains/<alan-adınız>
unzip vanspor_package.zip            # public_html içine yüklediyseniz: unzip public_html/vanspor_package.zip
cd vanspor_app && cp .env.example .env && nano .env   # DB_* ve APP_URL değerlerini girin, APP_DEBUG=false
php artisan key:generate
ADMIN_EMAIL=admin@ornek.com ADMIN_INITIAL_PASSWORD='GeciciSifre123' php artisan migrate --seed --force
php artisan config:cache && php artisan route:cache && php artisan view:cache
```

## İzinler

| Yol | İzin |
|---|---|
| `vanspor_app/storage/` ve alt klasörleri | 755 (dosyalar 644) |
| `vanspor_app/bootstrap/cache/` | 755 |
| `vanspor_app/.env` | 600 (kurulum sihirbazı otomatik ayarlar) |
| `public_html/uploads/` | 755 |

Hostinger'da PHP sizin kullanıcınızla çalıştığı için 777 **gerekmez ve kullanılmamalıdır**.

## Güvenlik notları

- `.env` web kökünün dışında; ayrıca `public_html/.htaccess` nokta ile başlayan tüm dosyalara erişimi engeller, `vanspor_app/.htaccess` her şeyi reddeder.
- `APP_DEBUG=false`, HTTPS yönlendirmesi ve güvenli oturum çerezi açık.
- Şifreler bcrypt ile saklanır; yönetici girişine 5 deneme / dakika sınırı vardır.
- Tüm formlarda CSRF koruması; sorgular Eloquent / parametreli sorgularla yapılır.
- Yüklemelerde yalnızca JPG/PNG/WEBP, en fazla 2 MB ve 4000 px kabul edilir; SVG/PHP yüklenemez, `uploads/` içinde PHP çalıştırılamaz.
- Yönetici şifresi kaynak kodda yoktur; kurulumda girilir ve ilk girişte değiştirilmesi zorunludur.

## Güncelleme

Yeni sürümde yalnızca `vanspor_app/` (`.env` ve `storage/` hariç) ve `public_html/` (`uploads/` hariç) dosyalarını değiştirin, ardından `php artisan migrate --force` ve önbellek komutlarını çalıştırın.

## Yerelde geliştirme

```bash
composer install && npm install
cp .env.example .env && php artisan key:generate
touch database/database.sqlite   # veya .env içinde MySQL ayarları
ADMIN_INITIAL_PASSWORD='YerelSifre123' php artisan migrate --seed
npm run build    # Tailwind CSS derlemesi (sadece tasarım değişince)
php artisan serve
php artisan test # 25 otomatik test
bash deploy/build.sh   # dist/ altında Hostinger paketini üretir
```
