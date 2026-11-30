<?php

// Vanspor Store demo kataloğu. Tüm tasarımlar özgün ve temsilidir; resmî lisanslı ürün değildir.
$C = [
    'siyah' => ['name' => 'Siyah', 'hex' => '#121212'],
    'beyaz' => ['name' => 'Beyaz', 'hex' => '#F7F5F2'],
    'bordo' => ['name' => 'Bordo', 'hex' => '#7A1428'],
    'kirmizi' => ['name' => 'Kırmızı', 'hex' => '#C8102E'],
    'gri' => ['name' => 'Açık Gri', 'hex' => '#B9B9B9'],
    'antrasit' => ['name' => 'Antrasit', 'hex' => '#3A3A3C'],
    'ekru' => ['name' => 'Ekru', 'hex' => '#E9E1D3'],
    'krem' => ['name' => 'Krem', 'hex' => '#EFE6D8'],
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
    ['memleket-kutusu', 'Memleket Kutusu', 'box', 'Gurbetteki Vanlılara özenle hazırlanmış hediye kutuları.'],
];

$collections = [
    ['gol-serisi', 'Göl Serisi', 'Dalgaların ritmi, gün batımının rengi.', 'lake', 'bordo', true, 'Van Gölü\'nün sonsuz maviliğini ve kıyıya vuran dalgalarını minimal grafiklerle taşıyan seri.'],
    ['tarihi-van', 'Tarihi Van', 'Surlardan bugüne uzanan hikâye.', 'castle', 'dark', true, 'Van Kalesi, Akdamar ve şehrin binlerce yıllık silüetinden ilham alan tasarımlar.'],
    ['tribun-kulturu', 'Tribün Kültürü', 'Omuz omuza, ses sese.', 'tribune', 'red', true, 'Meşaleler, atkılar ve tribün sıralarının enerjisini sokağa taşıyan streetwear seçkisi.'],
    ['van-kedisi', 'Van Kedisi', 'İki göz, tek sevda.', 'cat', 'light', true, 'Şehrin en sevimli simgesi Van kedisinin mavi ve kehribar gözlerinden doğan neşeli seri.'],
    ['65-serisi', '65 Özel Tasarım Serisi', 'Plakadan doğan imza.', 'wave65', 'dark', true, 'Vanspor Store tasarım ekibinin imzasını taşıyan, numaralı ve sınırlı üretim planlanan özel tasarım koleksiyonu.'],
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
    ['TS-001', 'Van Silüet Tişört', 'tisort', 'tshirt', 'silhouette', ['siyah', 'beyaz', 'bordo'], 549, 649, 'fb', ['tarihi-van'], 'Dağlar, kale ve şehir tek çizgide.', 'VAN 65'],
    ['TS-002', 'Göl Dalgası Tişört', 'tisort', 'tshirt', 'lake', ['beyaz', 'siyah', 'gri'], 549, null, 'b', ['gol-serisi'], 'Van Gölü\'nden bir gün batımı.', 'GÖL 65'],
    ['TS-003', 'Van Kedisi Tişört', 'tisort', 'tshirt', 'cat', ['beyaz', 'gri', 'siyah'], 579, 699, 'fbn', ['van-kedisi'], 'Mavi ve kehribar gözlü sevimli taraftar.', 'MİYAV 65'],
    ['TS-004', 'Tribün Ateşi Tişört', 'tisort', 'tshirt', 'tribune', ['siyah', 'kirmizi'], 549, null, 'b', ['tribun-kulturu'], 'Meşaleler yanar, tribün susmaz.', 'TRİBÜN 65'],
    ['TS-005', '65 Plaka Tişört', 'tisort', 'tshirt', 'plate', ['beyaz', 'siyah', 'bordo'], 499, 599, '', ['65-serisi'], 'Plakandaki gurur göğsünde.', 'VAN 65'],
    ['TS-006', 'Akdamar Gün Batımı Tişört', 'tisort', 'tshirt', 'island', ['siyah', 'krem'], 579, null, 'n', ['tarihi-van', 'gol-serisi'], 'Ada, güneş ve dalgalar.', 'ADA 65'],
    ['TS-007', 'Kalbim Van\'da Tişört', 'tisort', 'tshirt', 'heart', ['beyaz', 'gri'], 499, null, '', ['memleket'], 'Sade, net, içten.', 'VAN 65'],
    ['TS-008', 'Erek Zirvesi Tişört', 'tisort', 'tshirt', 'mountain', ['antrasit', 'beyaz'], 549, null, 'n', ['tarihi-van'], 'Şehrin üzerindeki karlı zirve.', 'EREK 65'],

    ['OS-001', 'Şehrin Ruhu Oversize Tişört', 'oversize-tisort', 'oversize', 'ring', ['siyah', 'beyaz', 'bordo'], 749, 899, 'fbn', ['65-serisi'], 'Dairesel slogan baskı, ağır gramaj.', 'ŞEHRİN RUHU'],
    ['OS-002', 'Retro Tribün Oversize Tişört', 'oversize-tisort', 'oversize', 'retro', ['krem', 'siyah'], 749, null, 'n', ['tribun-kulturu'], '70\'ler poster estetiği.', 'RETRO 65'],
    ['OS-003', 'Kale Surları Oversize Tişört', 'oversize-tisort', 'oversize', 'castle', ['antrasit', 'beyaz'], 749, 849, 'b', ['tarihi-van'], 'Surların gölgesinde streetwear.', 'KALE 65'],
    ['OS-004', '65 Dalga Oversize Tişört', 'oversize-tisort', 'oversize', 'wave65', ['beyaz', 'siyah'], 799, null, 'f', ['65-serisi', 'gol-serisi'], 'Rakamın içinde göl.', 'VAN 65'],
    ['OS-005', 'Çapraz Atkı Oversize Tişört', 'oversize-tisort', 'oversize', 'stripes', ['bordo', 'gri'], 749, null, '', ['tribun-kulturu'], 'Tribün atkısından ilham.', 'TRİBÜN 65'],

    ['HD-001', 'Van Gölü Hoodie', 'hoodie', 'hoodie', 'lake', ['bordo', 'siyah', 'gri'], 1249, 1499, 'fb', ['gol-serisi'], 'Göl esintisine karşı şardonlu konfor.', 'GÖL 65'],
    ['HD-002', 'Tribün Gecesi Hoodie', 'hoodie', 'hoodie', 'tribune', ['siyah', 'kirmizi'], 1249, null, 'b', ['tribun-kulturu'], 'Gece maçlarının resmî olmayan üniforması.', 'TRİBÜN 65'],
    ['HD-003', 'Van Kedisi Hoodie', 'hoodie', 'hoodie', 'cat', ['krem', 'gri', 'siyah'], 1299, null, 'n', ['van-kedisi'], 'Sıcak, yumuşak, sevimli.', 'MİYAV 65'],
    ['HD-004', 'Tarihi Van Hoodie', 'hoodie', 'hoodie', 'silhouette', ['antrasit', 'bordo'], 1249, 1399, '', ['tarihi-van'], 'Şehrin silüeti göğsünde.', 'VAN 65'],
    ['HD-005', 'VAN Tipografi Hoodie', 'hoodie', 'hoodie', 'type', ['siyah', 'beyaz', 'kirmizi'], 1199, null, 'f', ['65-serisi'], 'Dolu ve kontur VAN yazısı.', 'VAN 65'],

    ['SW-001', 'Kale Sweatshirt', 'sweatshirt', 'sweatshirt', 'castle', ['kirmizi', 'siyah'], 999, 1149, 'b', ['tarihi-van'], 'Surlardan ilham alan klasik.', 'KALE 65'],
    ['SW-002', 'Akdamar Sweatshirt', 'sweatshirt', 'sweatshirt', 'island', ['krem', 'bordo'], 999, null, 'n', ['gol-serisi'], 'Adanın sakin ruhu.', 'ADA 65'],
    ['SW-003', '65 Plaka Sweatshirt', 'sweatshirt', 'sweatshirt', 'plate', ['gri', 'siyah'], 949, null, '', ['65-serisi'], 'Plaka tipografisi, ribanalı yaka.', 'VAN 65'],
    ['SW-004', 'Van Kahvaltısı Sweatshirt', 'sweatshirt', 'sweatshirt', 'tea', ['beyaz', 'krem'], 999, null, 'n', ['memleket'], 'Sabahın en güzel hâli.', 'ÇAY 65'],

    ['AT-001', 'Klasik Tribün Atkısı', 'atki', 'scarf', 'type', ['bordo', 'kirmizi'], 449, 549, 'fb', ['tribun-kulturu'], 'Çift taraflı örme, püsküllü.', 'ŞEHRİN RUHU', 'VAN'],
    ['AT-002', 'Şehrin Ruhu Atkı', 'atki', 'scarf', 'type', ['siyah', 'bordo'], 449, null, 'b', ['65-serisi'], 'Bir yüzü VAN, bir yüzü slogan.', 'TUTKU', 'ŞEHRİN RUHU'],
    ['AT-003', 'Göl Mavisi Atkı', 'atki', 'scarf', 'type', ['antrasit', 'beyaz'], 429, null, 'n', ['gol-serisi'], 'Kış maçları için sıcak örgü.', 'VAN GÖLÜ', 'GÖL'],
    ['AT-004', 'Tribün Bandana Atkı', 'atki', 'scarf', 'type', ['kirmizi', 'siyah'], 399, null, '', ['tribun-kulturu'], 'İnce örgü, hafif.', '65', 'TRİBÜN'],

    ['SP-001', '65 Nakışlı Kep', 'sapka', 'cap', 'plate', ['siyah', 'bordo', 'beyaz'], 449, null, 'b', ['65-serisi'], 'Ön panelde plaka nakışı.', 'VAN 65'],
    ['SP-002', 'Van Kedisi Kep', 'sapka', 'cap', 'cat', ['beyaz', 'krem'], 479, 549, 'n', ['van-kedisi'], 'Neşeli nakış, ayarlanabilir.', 'MİYAV'],
    ['SP-003', 'Dağ Silüeti Kep', 'sapka', 'cap', 'mountain', ['antrasit', 'kirmizi'], 449, null, '', ['tarihi-van'], 'Erek zirvesi nakışı.', 'EREK'],

    ['ES-001', 'Tribün Eşofman Takımı', 'esofman', 'tracksuit', 'type', ['siyah', 'bordo'], 1899, 2199, 'fb', ['tribun-kulturu'], 'Kapüşonlu üst, jogger alt. Tek parça gibi duran takım.', 'VAN 65'],
    ['ES-002', 'Şehir Eşofman Takımı', 'esofman', 'tracksuit', 'ring', ['antrasit', 'kirmizi'], 1899, null, 'n', ['65-serisi'], 'Günlük kullanıma uygun esnek kumaş.', 'ŞEHRİN RUHU'],
    ['ES-003', 'Göl Antrenman Takımı', 'esofman', 'tracksuit', 'lake', ['gri', 'siyah'], 1799, null, '', ['gol-serisi'], 'Hafif, nefes alan yapı.', 'GÖL 65'],

    ['BC-001', 'Tribün Bez Çanta', 'bez-canta', 'tote', 'tribune', ['ekru', 'siyah'], 279, null, 'b', ['tribun-kulturu'], 'Kalın kanvas, uzun sap.', 'TRİBÜN 65'],
    ['BC-002', 'Van Kedisi Bez Çanta', 'bez-canta', 'tote', 'cat', ['ekru', 'bordo'], 299, 349, 'n', ['van-kedisi'], 'Pazar alışverişinin yıldızı.', 'MİYAV'],
    ['BC-003', 'Göl Silüeti Bez Çanta', 'bez-canta', 'tote', 'lake', ['siyah', 'ekru'], 279, null, '', ['gol-serisi'], 'Minimal göl grafiği.', 'GÖL'],

    ['KP-001', 'Van Kahvaltısı Kupa', 'kupa', 'mug', 'tea', ['beyaz', 'siyah'], 249, null, 'fb', ['memleket'], 'Çay da olur, kahve de.', 'GÜNAYDIN'],
    ['KP-002', 'Kale Kupa', 'kupa', 'mug', 'castle', ['siyah', 'kirmizi'], 249, 299, '', ['tarihi-van'], 'Masaüstünde tarih.', 'KALE'],
    ['KP-003', 'Van Kedisi Kupa', 'kupa', 'mug', 'cat', ['beyaz', 'krem'], 269, null, 'n', ['van-kedisi'], 'Her yudumda iki renkli bakış.', 'MİYAV'],

    ['AN-001', '65 Dalga Anahtarlık', 'anahtarlik', 'keychain', 'wave65', ['kirmizi', 'siyah'], 129, null, 'b', ['65-serisi'], 'Çift taraflı akrilik.', 'VAN 65'],
    ['AN-002', 'Van Kedisi Anahtarlık', 'anahtarlik', 'keychain', 'cat', ['beyaz', 'bordo'], 129, 159, 'n', ['van-kedisi'], 'Anahtarlarına sevimli bir eşlikçi.', 'MİYAV'],
    ['AN-003', 'Kalbim Van\'da Anahtarlık', 'anahtarlik', 'keychain', 'heart', ['beyaz', 'siyah'], 119, null, '', ['memleket'], 'Küçük ama anlamlı.', 'VAN'],

    ['TK-001', 'Şehrin Ruhu Telefon Kılıfı', 'telefon-kilifi', 'phonecase', 'ring', ['siyah', 'bordo'], 349, 429, 'b', ['65-serisi'], 'Darbe emici kenar, mat baskı.', 'ŞEHRİN RUHU'],
    ['TK-002', 'Akdamar Telefon Kılıfı', 'telefon-kilifi', 'phonecase', 'island', ['siyah', 'krem'], 349, null, 'n', ['tarihi-van'], 'Avucunda gün batımı.', 'AKDAMAR'],
    ['TK-003', 'Tribün Telefon Kılıfı', 'telefon-kilifi', 'phonecase', 'tribune', ['kirmizi', 'siyah'], 349, null, '', ['tribun-kulturu'], 'Maç günü modu.', 'TRİBÜN'],

    ['ST-001', 'Van Sticker Seti', 'sticker', 'sticker', 'heart', ['bordo', 'siyah'], 99, null, 'b', ['memleket'], 'Laptopuna Van dokunuşu.', 'VAN'],
    ['ST-002', 'Van Kedisi Sticker', 'sticker', 'sticker', 'cat', ['beyaz', 'kirmizi'], 59, null, 'n', ['van-kedisi'], 'Suya dayanıklı vinil.', 'MİYAV'],
    ['ST-003', 'Retro Tribün Sticker', 'sticker', 'sticker', 'retro', ['siyah', 'krem'], 59, null, '', ['tribun-kulturu'], 'Retro güneş ışınları.', 'RETRO'],

    ['PS-001', 'Akdamar Poster', 'poster', 'poster', 'island', ['siyah', 'bordo'], 299, null, 'f', ['tarihi-van', 'gol-serisi'], 'Mat kuşe, iki ebat.', 'AKDAMAR'],
    ['PS-002', 'Tribün Posteri', 'poster', 'poster', 'tribune', ['kirmizi', 'siyah'], 299, 349, 'b', ['tribun-kulturu'], 'Duvarına maç atmosferi.', 'TRİBÜN 65'],
    ['PS-003', 'Van Silüet Poster', 'poster', 'poster', 'silhouette', ['bordo', 'krem'], 299, null, 'n', ['tarihi-van'], 'Şehrin çizgisi, salonunda.', 'VAN'],

    ['RZ-001', 'Retro Tribün Rozet', 'rozet', 'pin', 'retro', ['kirmizi', 'siyah'], 79, null, 'b', ['tribun-kulturu'], 'Atkına, ceketine.', 'RETRO'],
    ['RZ-002', '65 Plaka Rozet', 'rozet', 'pin', 'plate', ['beyaz', 'bordo'], 79, null, '', ['65-serisi'], 'Parlak laminasyonlu.', '65'],
    ['RZ-003', 'Van Kedisi Rozet', 'rozet', 'pin', 'cat', ['bordo', 'beyaz'], 89, null, 'n', ['van-kedisi'], 'Sevimli ve dikkat çekici.', 'MİYAV'],

    ['OK-001', '65 İmza Varsity Hoodie', 'ozel-koleksiyon', 'hoodie', 'wave65', ['siyah', 'bordo'], 1699, 1999, 'fn', ['65-serisi'], 'Sınırlı üretim planlanan imza hoodie.', 'İMZA 65'],
    ['OK-002', 'Tribün Arşivi Oversize Tişört', 'ozel-koleksiyon', 'oversize', 'tribune', ['krem', 'siyah'], 899, null, 'f', ['65-serisi', 'tribun-kulturu'], 'Numaralı etiketli özel seri.', 'ARŞİV 65'],
    ['OK-003', 'Göl Gecesi Özel Atkı', 'ozel-koleksiyon', 'scarf', 'type', ['siyah', 'kirmizi'], 599, null, 'n', ['65-serisi', 'gol-serisi'], 'Jakar örgü, hediye kutusunda.', 'GÖL GECESİ', 'VAN 65'],

    ['MK-001', 'Memleket Kutusu – Klasik', 'memleket-kutusu', 'box', 'mountain', ['bordo', 'siyah'], 899, 1049, 'fb', ['memleket'], 'Atkı, kupa, sticker ve kartpostal.', 'VAN\'DAN SEVGİLERLE'],
    ['MK-002', 'Memleket Kutusu – Kahvaltı', 'memleket-kutusu', 'box', 'tea', ['kirmizi', 'siyah'], 749, null, 'n', ['memleket'], 'Kupa, çay bardağı seti ve not kartı.', 'GÜNAYDIN VAN'],
];

return compact('C', 'categories', 'collections', 'story', 'typeInfo', 'products');
