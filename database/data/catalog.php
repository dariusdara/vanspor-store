<?php

// Vanspor FK resmî mağaza demosu kataloğu. Kulüp renkleri kırmızı-siyah; tüm baskı tasarımları özgün ve temsilidir.
$C = [
    'siyah' => ['name' => 'Siyah', 'hex' => '#121212'],
    'beyaz' => ['name' => 'Beyaz', 'hex' => '#F7F5F2'],
    'kirmizi' => ['name' => 'Kırmızı', 'hex' => '#D0121B'],
    'ekru' => ['name' => 'Ekru', 'hex' => '#E9E1D3'],
];
$c = fn (...$k) => array_map(fn ($x) => $C[$x], $k);

$categories = [
    ['tisort', 'Tişört', 'tshirt', 'Günlük kullanım için yumuşak penye, Van temalı özgün baskılar.'],
    ['oversize-tisort', 'Oversize Tişört', 'oversize', 'Düşük omuz, bol kalıp streetwear kesimler.'],
    ['hoodie', 'Hoodie', 'hoodie', 'Kapüşonlu, şardonlu, tribün soğuğuna hazır.'],
    ['sweatshirt', 'Sweatshirt', 'sweatshirt', 'Bisiklet yaka, ribanalı klasik sweatshirt.'],
    ['atki', 'Atkı', 'scarf', 'Tribünün vazgeçilmezi örme atkılar.'],
    ['sapka', 'Şapka', 'cap', 'Nakışlı, ayarlanabilir kep ve şapkalar.'],
    ['esofman', 'Eşofman', 'tracksuit', 'Kapüşonlu üst ve jogger alttan oluşan takımlar.'],
    ['bez-canta', 'Bez Çanta', 'tote', 'Kalın kanvas, her güne bir Van hikâyesi.'],
    ['kupa', 'Kupa', 'mug', 'Sabah çayından maç gecesine seramik kupalar.'],
    ['anahtarlik', 'Anahtarlık', 'keychain', 'Akrilik, hafif ve dayanıklı anahtarlıklar.'],
    ['telefon-kilifi', 'Telefon Kılıfı', 'phonecase', 'Darbe emici kenarlı, mat baskılı kılıflar.'],
    ['sticker', 'Sticker', 'sticker', 'Suya dayanıklı vinil sticker ve setler.'],
    ['poster', 'Poster', 'poster', 'Mat kuşe, duvarına şehir ruhu.'],
    ['rozet', 'Rozet', 'pin', 'Çantana, ceketine, atkına iğneli rozetler.'],
    ['ozel-koleksiyon', 'Özel Koleksiyon', null, 'Sınırlı sayıda üretilecek özel tasarımlar.'],
    ['memleket-kutusu', 'Taraftar Kutusu', 'box', 'Gurbetteki Vansporlulara özenle hazırlanmış taraftar kutuları.'],
];

$collections = [
    ['gol-serisi', 'Göl Serisi', 'Dalgaların ritmi, gün batımının rengi.', 'lake', 'bordo', true, 'Van Gölü\'nün sonsuz maviliğini ve kıyıya vuran dalgalarını minimal grafiklerle taşıyan seri.'],
    ['tarihi-van', 'Tarihi Van', 'Surlardan bugüne uzanan hikâye.', 'castle', 'dark', true, 'Van Kalesi, Akdamar ve şehrin binlerce yıllık silüetinden ilham alan tasarımlar.'],
    ['tribun-kulturu', 'Tribün Kültürü', 'Kırmızı-siyah, omuz omuza.', 'tribune', 'red', true, 'Kırmızı-siyah meşaleler, atkılar ve Vanspor tribününün enerjisini sokağa taşıyan streetwear seçkisi.'],
    ['van-kedisi', 'Van Kedisi', 'İki göz, tek sevda.', 'cat', 'light', true, 'Şehrin en sevimli simgesi Van kedisinin mavi ve kehribar gözlerinden doğan neşeli seri.'],
    ['65-serisi', 'Vanspor 1982 Serisi', 'Kuruluştan bugüne imza.', 'wave65', 'dark', true, 'Kulübün kuruluş yılı 1982\'ye selam veren, numaralı ve sınırlı üretim planlanan özel tasarım koleksiyonu.'],
    ['memleket', 'Memleket', 'Gurbette bir parça Van.', 'tea', 'light', false, 'Van kahvaltısı, çay bardağı ve memleket özlemi üzerine sıcak tasarımlar.'],
];

$story = [
    'silhouette' => 'Van\'ın dağlarla çevrili silüetini ve kalenin eteğinde uzanan şehir çizgisini sade bir grafikle yorumladık.',
    'lake' => 'Van Gölü\'nün dalgaları ve gün batımı, minimal çizgilerle bu üründe buluşuyor.',
    'castle' => 'Binlerce yıllık Van Kalesi surlarından ilham alan özgün çizim; tarihi şehre bir selam.',
    'cat' => 'İki farklı renkte gözleriyle ünlü Van kedisi bu kez tribünde. Mavi ve kehribar gözler, tek sevda.',
    'tribune' => 'Meşalelerin dumanı ve omuz omuza tribün sıraları; maç günü atmosferini taşıyan grafik.',
    'plate' => '65 plakasını gururla taşıyanlar için plaka formunda tipografik bir tasarım.',
    'ring' => '"Şehrin Ruhu · Taraftarın Tutkusu" sözleri dairesel bir rozet kompozisyonunda.',
    'tea' => 'Van kahvaltısı olmadan sabah olmaz: ince belli çay bardağı ve memleket sofrası.',
    'mountain' => 'Şehrin üzerinde yükselen Erek Dağı\'nın karlı zirvesinden ilham alan grafik.',
    'island' => 'Göl ortasındaki Akdamar Adası, gün batımı ve dalgalar; tamamen özgün bir çizim.',
    'wave65' => '65 rakamının içinde Van Gölü\'nün dalgaları; şehir ve göl tek bir formda.',
    'heart' => 'Kalbi Van\'da atanlar için sade ve güçlü bir mesaj.',
    'retro' => '70\'lerin tribün posterlerinden ilham alan retro güneş ışınları ve kalın tipografi.',
    'stripes' => 'Tribün atkılarının çapraz çizgilerinden doğan dinamik grafik.',
    'type' => 'Büyük, cesur ve net: VAN yazısı dolu ve kontur olarak üst üste.',
];

$typeInfo = [
    'tshirt' => [['%100 penye pamuk, 180 g/m²', 'Bisiklet yaka, ribanalı', 'Su bazlı serigrafi baskı (temsili)', 'Ters yüz, 30°C\'de yıkama'], ['XS', 'S', 'M', 'L', 'XL', 'XXL'], 'Regular kalıp. Manken 1,82 m boyunda ve L beden giyiyor (temsili).'],
    'oversize' => [['%100 pamuk, 220 g/m² ağır gramaj', 'Düşük omuz, bol kesim', 'Kalın ribana yaka', 'Ön ve sırt baskı'], ['S', 'M', 'L', 'XL'], 'Oversize kalıp; normal kalıp için bir beden küçük seçin.'],
    'hoodie' => [['%80 pamuk %20 polyester, 3 iplik şardonlu', 'Çift katlı kapüşon, ayarlanabilir ip', 'Kanguru cep', 'Ribanalı bilek ve etek'], ['XS', 'S', 'M', 'L', 'XL', 'XXL'], 'Rahat kalıp. Göğüs çevresi M beden: 112 cm (temsili).'],
    'sweatshirt' => [['%70 pamuk %30 polyester, şardonlu', 'Bisiklet yaka', 'Ribanalı bilek ve etek', 'Nakış ve baskı detay'], ['XS', 'S', 'M', 'L', 'XL', 'XXL'], 'Regular kalıp. Kendi bedeninizi seçin.'],
    'tracksuit' => [['Şardonlu, yumuşak iç yüzey', 'Kapüşonlu üst, kanguru cep', 'Manşetli jogger paça', 'Lastikli, bağcıklı bel'], ['S', 'M', 'L', 'XL', 'XXL'], 'Üst ve alt aynı beden olarak gönderilir.'],
    'scarf' => [['Akrilik örme, çift taraflı desen', 'Püsküllü uçlar', 'Ölçü: 140 x 18 cm', 'Elde yıkama önerilir'], ['Standart'], 'Tek ebat: 140 x 18 cm.'],
    'cap' => [['%100 pamuk twill', 'Ön panelde 3D nakış', 'Arkadan ayarlanabilir metal tokalı', 'Havalandırma delikleri'], ['Standart'], 'Ayarlanabilir: 54–60 cm baş çevresi.'],
    'tote' => [['12 oz kalın kanvas', 'Uzun sap, omuzda taşıma', 'İç cep', 'Ölçü: 38 x 42 cm'], ['Standart'], 'Ölçü: 38 x 42 cm, sap boyu 65 cm.'],
    'mug' => [['Seramik, 330 ml', 'Bulaşık makinesinde yıkanabilir', 'Mikrodalgaya uygun', 'Çift taraflı baskı'], ['330 ml'], 'Hacim: 330 ml, yükseklik 9,5 cm.'],
    'keychain' => [['5 mm şeffaf akrilik', 'Çift taraflı UV baskı', 'Paslanmaz çelik halka', 'Ölçü: 4 x 6 cm'], ['Standart'], 'Ölçü: 4 x 6 cm.'],
    'phonecase' => [['Darbe emici TPU kenar', 'Sert PC sırt, mat yüzey', 'Kamera çıkıntısı korumalı', 'Kablosuz şarja uyumlu'], ['iPhone 15', 'iPhone 14', 'iPhone 13', 'Galaxy S24', 'Galaxy A55', 'Redmi Note 13'], 'Model seçimini dikkatli yapınız.'],
    'sticker' => [['Suya dayanıklı vinil', 'Mat laminasyon', 'Kesim çizgili (die-cut)', 'Laptop, matara, kask için ideal'], ['Tekli', '5\'li Set'], 'Tekli: 8 cm çap; set A5 tabaka.'],
    'poster' => [['250 g mat kuşe kâğıt', 'Canlı renk, solmaya dayanıklı', 'Çerçeve dahil değildir', 'Rulo ambalaj'], ['30x40 cm', '50x70 cm'], 'Çerçeve görseli temsilidir.'],
    'pin' => [['Metal gövde, iğneli', 'Parlak laminasyon', 'Kelebek kilit arka', 'Çap: 44 mm'], ['44 mm', '58 mm'], 'Çap seçeneği seçiniz.'],
    'box' => [['Kraft hediye kutusu', 'İçinde atkı, kupa, sticker ve kartpostal (temsili)', 'Kişisel not kartı', 'Gurbete özel paketleme'], ['Standart', 'Büyük'], 'Standart: 4 ürün, Büyük: 7 ürün (temsili içerik).'],
];

// [kod, ad, kategori, tip, motif, renkler, fiyat, eski fiyat, bayraklar(f=öne çıkan,n=yeni,b=çok satan), koleksiyonlar, kısa açıklama, sırt yazısı, motif metni]
$products = [
    ['TS-001', 'Vanspor Silüet Tişört', 'tisort', 'tshirt', 'silhouette', ['siyah', 'beyaz', 'kirmizi'], 549, 649, 'fb', ['tarihi-van'], 'Dağlar, kale ve şehir tek çizgide.', 'VANSPOR 1982'],
    ['TS-002', 'Vanspor Göl Dalgası Tişört', 'tisort', 'tshirt', 'lake', ['beyaz', 'siyah'], 549, null, 'b', ['gol-serisi'], 'Van Gölü\'nden bir gün batımı.', 'VANSPOR 65'],
    ['TS-003', 'Vanspor Van Kedisi Tişört', 'tisort', 'tshirt', 'cat', ['beyaz', 'siyah'], 579, 699, 'fbn', ['van-kedisi'], 'Mavi ve kehribar gözlü sevimli taraftar.', 'VANSPOR 1982'],
    ['TS-004', 'Vanspor Tribün Ateşi Tişört', 'tisort', 'tshirt', 'tribune', ['siyah', 'kirmizi'], 549, null, 'b', ['tribun-kulturu'], 'Meşaleler yanar, tribün susmaz.', 'VANSPOR 65'],
    ['TS-005', 'Vanspor 65 Plaka Tişört', 'tisort', 'tshirt', 'plate', ['beyaz', 'siyah', 'kirmizi'], 499, 599, '', ['65-serisi'], 'Plakandaki gurur göğsünde.', 'VANSPOR 1982'],
    ['TS-006', 'Vanspor Akdamar Tişört', 'tisort', 'tshirt', 'island', ['siyah', 'beyaz'], 579, null, 'n', ['tarihi-van', 'gol-serisi'], 'Ada, güneş ve dalgalar.', 'VANSPOR 65'],
    ['TS-007', 'Kalbim Vanspor\'da Tişört', 'tisort', 'tshirt', 'heart', ['beyaz', 'siyah'], 499, null, '', ['memleket'], 'Sade, net, içten.', 'VANSPOR 1982'],
    ['TS-008', 'Vanspor Erek Tişört', 'tisort', 'tshirt', 'mountain', ['siyah', 'beyaz'], 549, null, 'n', ['tarihi-van'], 'Şehrin üzerindeki karlı zirve.', 'VANSPOR 65'],

    ['OS-001', 'Vanspor 1982 Oversize Tişört', 'oversize-tisort', 'oversize', 'ring', ['siyah', 'beyaz', 'kirmizi'], 749, 899, 'fbn', ['65-serisi'], 'Dairesel slogan baskı, ağır gramaj.', 'VANSPOR 1982'],
    ['OS-002', 'Vanspor Retro Oversize Tişört', 'oversize-tisort', 'oversize', 'retro', ['beyaz', 'siyah'], 749, null, 'n', ['tribun-kulturu'], '70\'ler poster estetiği.', 'VANSPOR 65'],
    ['OS-003', 'Vanspor Kale Oversize Tişört', 'oversize-tisort', 'oversize', 'castle', ['siyah', 'beyaz'], 749, 849, 'b', ['tarihi-van'], 'Surların gölgesinde streetwear.', 'VANSPOR 1982'],
    ['OS-004', 'Vanspor 65 Dalga Oversize Tişört', 'oversize-tisort', 'oversize', 'wave65', ['beyaz', 'siyah'], 799, null, 'f', ['65-serisi', 'gol-serisi'], 'Rakamın içinde göl.', 'VANSPOR 65'],
    ['OS-005', 'Vanspor Çapraz Şerit Oversize Tişört', 'oversize-tisort', 'oversize', 'stripes', ['kirmizi', 'beyaz'], 749, null, '', ['tribun-kulturu'], 'Tribün atkısından ilham.', 'VANSPOR 1982'],

    ['HD-001', 'Vanspor Göl Hoodie', 'hoodie', 'hoodie', 'lake', ['kirmizi', 'siyah', 'beyaz'], 1249, 1499, 'fb', ['gol-serisi'], 'Göl esintisine karşı şardonlu konfor.', 'VANSPOR 65'],
    ['HD-002', 'Vanspor Tribün Gecesi Hoodie', 'hoodie', 'hoodie', 'tribune', ['siyah', 'kirmizi'], 1249, null, 'b', ['tribun-kulturu'], 'Gece maçlarının tribün üniforması.', 'VANSPOR 1982'],
    ['HD-003', 'Vanspor Van Kedisi Hoodie', 'hoodie', 'hoodie', 'cat', ['beyaz', 'siyah'], 1299, null, 'n', ['van-kedisi'], 'Sıcak, yumuşak, sevimli.', 'VANSPOR 65'],
    ['HD-004', 'Vanspor Silüet Hoodie', 'hoodie', 'hoodie', 'silhouette', ['siyah', 'kirmizi'], 1249, 1399, '', ['tarihi-van'], 'Şehrin silüeti göğsünde.', 'VANSPOR 1982'],
    ['HD-005', 'VANSPOR Tipografi Hoodie', 'hoodie', 'hoodie', 'type', ['siyah', 'beyaz', 'kirmizi'], 1199, null, 'f', ['65-serisi'], 'Dolu ve kontur VANSPOR yazısı.', 'VANSPOR 65'],

    ['SW-001', 'Vanspor Kale Sweatshirt', 'sweatshirt', 'sweatshirt', 'castle', ['kirmizi', 'siyah'], 999, 1149, 'b', ['tarihi-van'], 'Surlardan ilham alan klasik.', 'VANSPOR 1982'],
    ['SW-002', 'Vanspor Akdamar Sweatshirt', 'sweatshirt', 'sweatshirt', 'island', ['beyaz', 'kirmizi'], 999, null, 'n', ['gol-serisi'], 'Adanın sakin ruhu.', 'VANSPOR 65'],
    ['SW-003', 'Vanspor 65 Plaka Sweatshirt', 'sweatshirt', 'sweatshirt', 'plate', ['beyaz', 'siyah'], 949, null, '', ['65-serisi'], 'Plaka tipografisi, ribanalı yaka.', 'VANSPOR 1982'],
    ['SW-004', 'Vanspor Kahvaltı Sweatshirt', 'sweatshirt', 'sweatshirt', 'tea', ['beyaz', 'siyah'], 999, null, 'n', ['memleket'], 'Sabahın en güzel hâli.', 'VANSPOR 65'],

    ['AT-001', 'Vanspor Klasik Taraftar Atkısı', 'atki', 'scarf', 'type', ['kirmizi', 'siyah'], 449, 549, 'fb', ['tribun-kulturu'], 'Çift taraflı örme, püsküllü.', 'KIRMIZI SİYAH', 'VANSPOR'],
    ['AT-002', 'Vanspor 1982 Atkı', 'atki', 'scarf', 'type', ['siyah', 'kirmizi'], 449, null, 'b', ['65-serisi'], 'Bir yüzü VANSPOR, bir yüzü 1982.', '1982', 'VANSPOR'],
    ['AT-003', 'Vanspor Kış Atkısı', 'atki', 'scarf', 'type', ['siyah', 'beyaz'], 429, null, 'n', ['gol-serisi'], 'Kış maçları için sıcak örgü.', 'TARAFTAR', 'VANSPOR'],
    ['AT-004', 'Vanspor Tribün Bandana Atkı', 'atki', 'scarf', 'type', ['kirmizi', 'siyah'], 399, null, '', ['tribun-kulturu'], 'İnce örgü, hafif.', '65', 'TRİBÜN'],

    ['SP-001', 'Vanspor 65 Nakışlı Kep', 'sapka', 'cap', 'plate', ['siyah', 'kirmizi', 'beyaz'], 449, null, 'b', ['65-serisi'], 'Ön panelde plaka nakışı.', 'VANSPOR 1982'],
    ['SP-002', 'Vanspor Van Kedisi Kep', 'sapka', 'cap', 'cat', ['beyaz', 'siyah'], 479, 549, 'n', ['van-kedisi'], 'Neşeli nakış, ayarlanabilir.', 'VANSPOR'],
    ['SP-003', 'Vanspor Erek Kep', 'sapka', 'cap', 'mountain', ['siyah', 'kirmizi'], 449, null, '', ['tarihi-van'], 'Erek zirvesi nakışı.', 'EREK'],

    ['ES-001', 'Vanspor Tribün Eşofman Takımı', 'esofman', 'tracksuit', 'type', ['siyah', 'kirmizi'], 1899, 2199, 'fb', ['tribun-kulturu'], 'Kapüşonlu üst, jogger alt. Tek parça gibi duran takım.', 'VANSPOR 1982'],
    ['ES-002', 'Vanspor 1982 Eşofman Takımı', 'esofman', 'tracksuit', 'ring', ['siyah', 'kirmizi'], 1899, null, 'n', ['65-serisi'], 'Günlük kullanıma uygun esnek kumaş.', 'VANSPOR 65'],
    ['ES-003', 'Vanspor Antrenman Takımı', 'esofman', 'tracksuit', 'lake', ['beyaz', 'siyah'], 1799, null, '', ['gol-serisi'], 'Hafif, nefes alan yapı.', 'VANSPOR 1982'],

    ['BC-001', 'Vanspor Tribün Bez Çanta', 'bez-canta', 'tote', 'tribune', ['ekru', 'siyah'], 279, null, 'b', ['tribun-kulturu'], 'Kalın kanvas, uzun sap.', 'VANSPOR TRİBÜN'],
    ['BC-002', 'Vanspor Van Kedisi Bez Çanta', 'bez-canta', 'tote', 'cat', ['ekru', 'kirmizi'], 299, 349, 'n', ['van-kedisi'], 'Pazar alışverişinin yıldızı.', 'VANSPOR'],
    ['BC-003', 'Vanspor Göl Bez Çanta', 'bez-canta', 'tote', 'lake', ['siyah', 'ekru'], 279, null, '', ['gol-serisi'], 'Minimal göl grafiği.', 'VANSPOR'],

    ['KP-001', 'Vanspor Kahvaltı Kupa', 'kupa', 'mug', 'tea', ['beyaz', 'siyah'], 249, null, 'fb', ['memleket'], 'Çay da olur, kahve de.', 'GÜNAYDIN'],
    ['KP-002', 'Vanspor Kale Kupa', 'kupa', 'mug', 'castle', ['siyah', 'kirmizi'], 249, 299, '', ['tarihi-van'], 'Masaüstünde tarih.', 'VANSPOR'],
    ['KP-003', 'Vanspor Van Kedisi Kupa', 'kupa', 'mug', 'cat', ['beyaz', 'siyah'], 269, null, 'n', ['van-kedisi'], 'Her yudumda iki renkli bakış.', 'VANSPOR'],

    ['AN-001', 'Vanspor 65 Anahtarlık', 'anahtarlik', 'keychain', 'wave65', ['kirmizi', 'siyah'], 129, null, 'b', ['65-serisi'], 'Çift taraflı akrilik.', 'VANSPOR 1982'],
    ['AN-002', 'Vanspor Van Kedisi Anahtarlık', 'anahtarlik', 'keychain', 'cat', ['beyaz', 'kirmizi'], 129, 159, 'n', ['van-kedisi'], 'Anahtarlarına sevimli bir eşlikçi.', 'VANSPOR'],
    ['AN-003', 'Kalbim Vanspor\'da Anahtarlık', 'anahtarlik', 'keychain', 'heart', ['beyaz', 'siyah'], 119, null, '', ['memleket'], 'Küçük ama anlamlı.', 'VANSPOR'],

    ['TK-001', 'Vanspor 1982 Telefon Kılıfı', 'telefon-kilifi', 'phonecase', 'ring', ['siyah', 'kirmizi'], 349, 429, 'b', ['65-serisi'], 'Darbe emici kenar, mat baskı.', 'VANSPOR'],
    ['TK-002', 'Vanspor Akdamar Telefon Kılıfı', 'telefon-kilifi', 'phonecase', 'island', ['siyah', 'beyaz'], 349, null, 'n', ['tarihi-van'], 'Avucunda gün batımı.', 'VANSPOR'],
    ['TK-003', 'Vanspor Tribün Telefon Kılıfı', 'telefon-kilifi', 'phonecase', 'tribune', ['kirmizi', 'siyah'], 349, null, '', ['tribun-kulturu'], 'Maç günü modu.', 'TRİBÜN'],

    ['ST-001', 'Vanspor Sticker Seti', 'sticker', 'sticker', 'heart', ['kirmizi', 'siyah'], 99, null, 'b', ['memleket'], 'Laptopuna kırmızı-siyah dokunuş.', 'VANSPOR'],
    ['ST-002', 'Vanspor Van Kedisi Sticker', 'sticker', 'sticker', 'cat', ['beyaz', 'kirmizi'], 59, null, 'n', ['van-kedisi'], 'Suya dayanıklı vinil.', 'VANSPOR'],
    ['ST-003', 'Vanspor Retro Sticker', 'sticker', 'sticker', 'retro', ['siyah', 'beyaz'], 59, null, '', ['tribun-kulturu'], 'Retro güneş ışınları.', 'RETRO'],

    ['PS-001', 'Vanspor Akdamar Poster', 'poster', 'poster', 'island', ['siyah', 'kirmizi'], 299, null, 'f', ['tarihi-van', 'gol-serisi'], 'Mat kuşe, iki ebat.', 'AKDAMAR · 1982'],
    ['PS-002', 'Vanspor Tribün Posteri', 'poster', 'poster', 'tribune', ['kirmizi', 'siyah'], 299, 349, 'b', ['tribun-kulturu'], 'Duvarına maç atmosferi.', 'VANSPOR TRİBÜN'],
    ['PS-003', 'Vanspor Silüet Poster', 'poster', 'poster', 'silhouette', ['kirmizi', 'beyaz'], 299, null, 'n', ['tarihi-van'], 'Şehrin çizgisi, salonunda.', 'VAN · 1982'],

    ['RZ-001', 'Vanspor Retro Rozet', 'rozet', 'pin', 'retro', ['kirmizi', 'siyah'], 79, null, 'b', ['tribun-kulturu'], 'Atkına, ceketine.', 'RETRO'],
    ['RZ-002', 'Vanspor 65 Rozet', 'rozet', 'pin', 'plate', ['beyaz', 'kirmizi'], 79, null, '', ['65-serisi'], 'Parlak laminasyonlu.', '65'],
    ['RZ-003', 'Vanspor Van Kedisi Rozet', 'rozet', 'pin', 'cat', ['kirmizi', 'beyaz'], 89, null, 'n', ['van-kedisi'], 'Sevimli ve dikkat çekici.', 'VANSPOR'],

    ['OK-001', 'Vanspor 1982 İmza Varsity Hoodie', 'ozel-koleksiyon', 'hoodie', 'wave65', ['siyah', 'kirmizi'], 1699, 1999, 'fn', ['65-serisi'], 'Sınırlı üretim planlanan imza hoodie.', 'VANSPOR 65'],
    ['OK-002', 'Vanspor Tribün Arşivi Oversize Tişört', 'ozel-koleksiyon', 'oversize', 'tribune', ['beyaz', 'siyah'], 899, null, 'f', ['65-serisi', 'tribun-kulturu'], 'Numaralı etiketli özel seri.', 'VANSPOR 1982'],
    ['OK-003', 'Vanspor Gece Maçı Özel Atkı', 'ozel-koleksiyon', 'scarf', 'type', ['siyah', 'kirmizi'], 599, null, 'n', ['65-serisi', 'gol-serisi'], 'Jakar örgü, hediye kutusunda.', 'GECE MAÇI', 'VANSPOR'],

    ['MK-001', 'Vanspor Taraftar Kutusu – Klasik', 'memleket-kutusu', 'box', 'mountain', ['kirmizi', 'siyah'], 899, 1049, 'fb', ['memleket'], 'Atkı, kupa, sticker ve kartpostal.', 'VANSPOR\'DAN SEVGİLERLE'],
    ['MK-002', 'Vanspor Taraftar Kutusu – Kahvaltı', 'memleket-kutusu', 'box', 'tea', ['kirmizi', 'siyah'], 749, null, 'n', ['memleket'], 'Kupa, çay bardağı seti ve not kartı.', 'GÜNAYDIN VANSPOR'],
];

return compact('C', 'categories', 'collections', 'story', 'typeInfo', 'products');
