<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $smartphone = Category::where('slug', 'smartphone')->first();
        $tablet = Category::where('slug', 'tablet')->first();
        $casing = Category::where('slug', 'casing-cover')->first();
        $charger = Category::where('slug', 'charger-kabel')->first();
        $earphone = Category::where('slug', 'earphone-headset')->first();
        $powerbank = Category::where('slug', 'power-bank')->first();
        $tg = Category::where('slug', 'tempered-glass')->first();
        $memory = Category::where('slug', 'memory-card')->first();

        $products = [
            // ── Smartphones ──────────────────────────────────────────────
            [
                'category_id' => $smartphone->id,
                'name' => 'Samsung Galaxy A55 5G',
                'brand' => 'Samsung',
                'description' => 'Samsung Galaxy A55 5G hadir dengan layar Super AMOLED 6.6 inci, kamera utama 50MP OIS, dan baterai 5000mAh dengan fast charging 45W. Didukung chipset Exynos 1480 yang bertenaga untuk multitasking lancar.',
                'price' => 5499000,
                'discount_price' => 4999000,
                'stock' => 25,
                'sku' => 'SAM-A55-5G',
                'condition' => 'new',
                'is_featured' => true,
                'specifications' => [
                    'Layar' => '6.6" Super AMOLED 120Hz',
                    'Chipset' => 'Exynos 1480',
                    'RAM' => '8 GB',
                    'Storage' => '256 GB',
                    'Kamera Utama' => '50MP + 12MP + 5MP',
                    'Kamera Depan' => '32MP',
                    'Baterai' => '5000mAh, 45W Fast Charge',
                    'OS' => 'Android 14, One UI 6.1',
                ],
            ],
            [
                'category_id' => $smartphone->id,
                'name' => 'iPhone 15 128GB',
                'brand' => 'Apple',
                'description' => 'iPhone 15 dengan chip A16 Bionic, kamera 48MP generasi terbaru, Dynamic Island, dan port USB-C. Performa luar biasa dalam desain yang elegan.',
                'price' => 14499000,
                'discount_price' => null,
                'stock' => 15,
                'sku' => 'APL-IP15-128',
                'condition' => 'new',
                'is_featured' => true,
                'specifications' => [
                    'Layar' => '6.1" Super Retina XDR OLED',
                    'Chipset' => 'Apple A16 Bionic',
                    'RAM' => '6 GB',
                    'Storage' => '128 GB',
                    'Kamera Utama' => '48MP + 12MP',
                    'Kamera Depan' => '12MP TrueDepth',
                    'Baterai' => '3279mAh, MagSafe',
                    'OS' => 'iOS 17',
                ],
            ],
            [
                'category_id' => $smartphone->id,
                'name' => 'Xiaomi Redmi Note 13 Pro 5G',
                'brand' => 'Xiaomi',
                'description' => 'Redmi Note 13 Pro 5G menghadirkan kamera 200MP, layar AMOLED 1.5K 120Hz, dan fast charging 67W. Pilihan terbaik di kelasnya.',
                'price' => 3999000,
                'discount_price' => 3599000,
                'stock' => 40,
                'sku' => 'XMI-RN13P-5G',
                'condition' => 'new',
                'is_featured' => true,
                'specifications' => [
                    'Layar' => '6.67" AMOLED 1.5K 120Hz',
                    'Chipset' => 'Snapdragon 7s Gen 2',
                    'RAM' => '8 GB',
                    'Storage' => '256 GB',
                    'Kamera Utama' => '200MP + 8MP + 2MP',
                    'Kamera Depan' => '16MP',
                    'Baterai' => '5100mAh, 67W Turbo Charge',
                    'OS' => 'Android 13, MIUI 14',
                ],
            ],
            [
                'category_id' => $smartphone->id,
                'name' => 'OPPO Reno11 F 5G',
                'brand' => 'OPPO',
                'description' => 'OPPO Reno11 F 5G hadir dengan desain premium, kamera 64MP, dan baterai 5000mAh dengan SuperVOOC 67W.',
                'price' => 4299000,
                'discount_price' => 3899000,
                'stock' => 30,
                'sku' => 'OPP-RN11F-5G',
                'condition' => 'new',
                'is_featured' => false,
                'specifications' => [
                    'Layar' => '6.7" AMOLED 120Hz',
                    'Chipset' => 'MediaTek Dimensity 6080',
                    'RAM' => '8 GB',
                    'Storage' => '256 GB',
                    'Kamera Utama' => '64MP + 8MP + 2MP',
                    'Kamera Depan' => '32MP',
                    'Baterai' => '5000mAh, 67W SuperVOOC',
                    'OS' => 'Android 14, ColorOS 14',
                ],
            ],
            [
                'category_id' => $smartphone->id,
                'name' => 'Vivo V29e 5G',
                'brand' => 'Vivo',
                'description' => 'Vivo V29e 5G dengan layar AMOLED 120Hz, kamera portrait 64MP, dan baterai 4800mAh dengan fast charging 44W.',
                'price' => 3799000,
                'discount_price' => null,
                'stock' => 20,
                'sku' => 'VVO-V29E-5G',
                'condition' => 'new',
                'is_featured' => false,
                'specifications' => [
                    'Layar' => '6.67" AMOLED 120Hz',
                    'Chipset' => 'Snapdragon 695',
                    'RAM' => '8 GB',
                    'Storage' => '128 GB',
                    'Kamera Utama' => '64MP + 2MP',
                    'Kamera Depan' => '50MP',
                    'Baterai' => '4800mAh, 44W FlashCharge',
                    'OS' => 'Android 13, Funtouch OS 13',
                ],
            ],
            [
                'category_id' => $smartphone->id,
                'name' => 'Realme C67 5G',
                'brand' => 'Realme',
                'description' => 'Realme C67 5G entry-level terbaik dengan chipset Snapdragon, kamera 50MP, dan baterai 5000mAh.',
                'price' => 2199000,
                'discount_price' => 1999000,
                'stock' => 50,
                'sku' => 'RLM-C67-5G',
                'condition' => 'new',
                'is_featured' => false,
                'specifications' => [
                    'Layar' => '6.72" IPS LCD 120Hz',
                    'Chipset' => 'Snapdragon 685',
                    'RAM' => '6 GB',
                    'Storage' => '128 GB',
                    'Kamera Utama' => '50MP + 2MP',
                    'Kamera Depan' => '8MP',
                    'Baterai' => '5000mAh, 33W SUPERVOOC',
                    'OS' => 'Android 14, realme UI 5.0',
                ],
            ],

            // ── Tablets ───────────────────────────────────────────────────
            [
                'category_id' => $tablet->id,
                'name' => 'Samsung Galaxy Tab A9+',
                'brand' => 'Samsung',
                'description' => 'Tablet premium dengan layar 11 inci, suara Dolby Atmos quad-speaker, dan performa Snapdragon 695 untuk hiburan dan produktivitas.',
                'price' => 4499000,
                'discount_price' => 3999000,
                'stock' => 18,
                'sku' => 'SAM-TABA9P',
                'condition' => 'new',
                'is_featured' => true,
                'specifications' => [
                    'Layar' => '11" TFT LCD 90Hz',
                    'Chipset' => 'Snapdragon 695',
                    'RAM' => '8 GB',
                    'Storage' => '128 GB',
                    'Kamera Belakang' => '8MP',
                    'Kamera Depan' => '5MP',
                    'Baterai' => '7040mAh, 15W',
                    'OS' => 'Android 13, One UI 5.1',
                ],
            ],
            [
                'category_id' => $tablet->id,
                'name' => 'Xiaomi Pad 6',
                'brand' => 'Xiaomi',
                'description' => 'Xiaomi Pad 6 dengan layar 11 inci 144Hz, Dolby Vision, Snapdragon 870, dan baterai 8840mAh.',
                'price' => 5299000,
                'discount_price' => null,
                'stock' => 12,
                'sku' => 'XMI-PAD6',
                'condition' => 'new',
                'is_featured' => false,
                'specifications' => [
                    'Layar' => '11" IPS 144Hz, 2.8K',
                    'Chipset' => 'Snapdragon 870',
                    'RAM' => '8 GB',
                    'Storage' => '256 GB',
                    'Kamera Belakang' => '13MP',
                    'Kamera Depan' => '8MP',
                    'Baterai' => '8840mAh, 33W',
                    'OS' => 'Android 13, MIUI Pad 14',
                ],
            ],

            // ── Casing & Cover ────────────────────────────────────────────
            [
                'category_id' => $casing->id,
                'name' => 'Spigen Ultra Hybrid Samsung S24',
                'brand' => 'Spigen',
                'description' => 'Casing transparan anti-kuning dengan teknologi Air Cushion untuk perlindungan sudut optimal.',
                'price' => 299000,
                'discount_price' => 249000,
                'stock' => 60,
                'sku' => 'SPG-UH-S24',
                'condition' => 'new',
                'is_featured' => false,
                'specifications' => [
                    'Material' => 'PC + TPU',
                    'Kompatibel' => 'Samsung Galaxy S24',
                    'Fitur' => 'Air Cushion, Anti Kuning',
                ],
            ],
            [
                'category_id' => $casing->id,
                'name' => 'Ringke Fusion iPhone 15',
                'brand' => 'Ringke',
                'description' => 'Casing hybrid transparan dengan frame PC keras dan back TPU fleksibel untuk perlindungan ganda.',
                'price' => 199000,
                'discount_price' => null,
                'stock' => 45,
                'sku' => 'RGK-FUS-IP15',
                'condition' => 'new',
                'is_featured' => false,
                'specifications' => [
                    'Material' => 'PC + TPU',
                    'Kompatibel' => 'iPhone 15',
                    'Fitur' => 'Drop Protection, Shock Absorbent',
                ],
            ],

            // ── Charger & Kabel ───────────────────────────────────────────
            [
                'category_id' => $charger->id,
                'name' => 'Anker 65W USB-C GaN Charger',
                'brand' => 'Anker',
                'description' => 'Charger GaN 65W ultra-compact dengan teknologi PowerIQ 4.0. Cocok untuk laptop, tablet, dan smartphone.',
                'price' => 449000,
                'discount_price' => 399000,
                'stock' => 35,
                'sku' => 'ANK-65W-GAN',
                'condition' => 'new',
                'is_featured' => true,
                'specifications' => [
                    'Daya Output' => '65W',
                    'Port' => '2x USB-C, 1x USB-A',
                    'Teknologi' => 'GaN, PowerIQ 4.0',
                    'Kompatibel' => 'Universal',
                ],
            ],
            [
                'category_id' => $charger->id,
                'name' => 'Baseus Kabel USB-C to USB-C 100W 2m',
                'brand' => 'Baseus',
                'description' => 'Kabel USB-C 100W dengan material nilon fleksibel, mendukung fast charging dan transfer data 480Mbps.',
                'price' => 129000,
                'discount_price' => 99000,
                'stock' => 80,
                'sku' => 'BAS-CC-100W',
                'condition' => 'new',
                'is_featured' => false,
                'specifications' => [
                    'Daya' => '100W',
                    'Transfer Data' => '480Mbps',
                    'Panjang' => '2 meter',
                    'Material' => 'Nylon Braided',
                ],
            ],

            // ── Earphone & Headset ────────────────────────────────────────
            [
                'category_id' => $earphone->id,
                'name' => 'Samsung Galaxy Buds2 Pro',
                'brand' => 'Samsung',
                'description' => 'TWS premium dengan ANC 3-mic, suara Hi-Fi 24-bit, dan ketahanan air IPX7.',
                'price' => 2299000,
                'discount_price' => 1999000,
                'stock' => 22,
                'sku' => 'SAM-BUDS2P',
                'condition' => 'new',
                'is_featured' => true,
                'specifications' => [
                    'Tipe' => 'True Wireless In-Ear',
                    'ANC' => 'Ya, Intelligent ANC',
                    'Baterai Bud' => '5 jam (ANC on)',
                    'Baterai Case' => 'Total 29 jam',
                    'IPX' => 'IPX7',
                    'Codec' => 'SSC HiFi, AAC, SBC',
                ],
            ],
            [
                'category_id' => $earphone->id,
                'name' => 'Xiaomi Redmi Buds 5 Pro',
                'brand' => 'Xiaomi',
                'description' => 'TWS dengan ANC 52dB, driver 12.4mm, latensi rendah untuk gaming, dan baterai 38 jam.',
                'price' => 699000,
                'discount_price' => 599000,
                'stock' => 40,
                'sku' => 'XMI-RB5P',
                'condition' => 'new',
                'is_featured' => false,
                'specifications' => [
                    'Tipe' => 'True Wireless In-Ear',
                    'ANC' => 'Ya, hingga 52dB',
                    'Baterai Bud' => '9 jam',
                    'Baterai Case' => 'Total 38 jam',
                    'IPX' => 'IP54',
                    'Driver' => '12.4mm Dynamic',
                ],
            ],

            // ── Power Bank ────────────────────────────────────────────────
            [
                'category_id' => $powerbank->id,
                'name' => 'Anker PowerCore 20000mAh 22.5W',
                'brand' => 'Anker',
                'description' => 'Power bank kapasitas besar 20000mAh dengan output 22.5W, mendukung Huawei SuperCharge dan Samsung 25W.',
                'price' => 599000,
                'discount_price' => 499000,
                'stock' => 30,
                'sku' => 'ANK-PC20K',
                'condition' => 'new',
                'is_featured' => true,
                'specifications' => [
                    'Kapasitas' => '20000mAh',
                    'Output Maksimal' => '22.5W',
                    'Port' => '1x USB-C, 2x USB-A',
                    'Input' => 'USB-C 18W',
                    'Berat' => '340g',
                ],
            ],
            [
                'category_id' => $powerbank->id,
                'name' => 'Baseus Magnetic 10000mAh MagSafe',
                'brand' => 'Baseus',
                'description' => 'Power bank magnetic 10000mAh kompatibel MagSafe untuk iPhone, dengan wireless 15W dan USB-C 20W.',
                'price' => 499000,
                'discount_price' => null,
                'stock' => 25,
                'sku' => 'BAS-MAG10K',
                'condition' => 'new',
                'is_featured' => false,
                'specifications' => [
                    'Kapasitas' => '10000mAh',
                    'Wireless Output' => '15W (MagSafe)',
                    'USB-C Output' => '20W PD',
                    'Kompatibel' => 'iPhone 12 ke atas',
                    'Berat' => '220g',
                ],
            ],

            // ── Tempered Glass ────────────────────────────────────────────
            [
                'category_id' => $tg->id,
                'name' => 'Spigen GLAS.tR Slim Samsung S24',
                'brand' => 'Spigen',
                'description' => 'Tempered glass ultra-tipis 0.2mm dengan kekerasan 9H, oleophobic coating, dan instalasi mudah.',
                'price' => 149000,
                'discount_price' => 119000,
                'stock' => 100,
                'sku' => 'SPG-TG-S24',
                'condition' => 'new',
                'is_featured' => false,
                'specifications' => [
                    'Ketebalan' => '0.2mm',
                    'Kekerasan' => '9H',
                    'Kompatibel' => 'Samsung Galaxy S24',
                    'Fitur' => 'Oleophobic, Anti Sidik Jari',
                ],
            ],
            [
                'category_id' => $tg->id,
                'name' => 'ESR Tempered Glass iPhone 15 Pro (2-pack)',
                'brand' => 'ESR',
                'description' => 'Tempered glass layar penuh untuk iPhone 15 Pro, dengan teknologi Auto-Align untuk pemasangan sempurna.',
                'price' => 179000,
                'discount_price' => null,
                'stock' => 75,
                'sku' => 'ESR-TG-IP15P',
                'condition' => 'new',
                'is_featured' => false,
                'specifications' => [
                    'Isi' => '2 pcs',
                    'Kekerasan' => '9H',
                    'Kompatibel' => 'iPhone 15 Pro',
                    'Fitur' => 'Auto-Align Frame, Anti Gores',
                ],
            ],

            // ── Memory Card ───────────────────────────────────────────────
            [
                'category_id' => $memory->id,
                'name' => 'SanDisk Extreme microSDXC 256GB A2',
                'brand' => 'SanDisk',
                'description' => 'MicroSD kelas A2 dengan kecepatan baca 190MB/s dan tulis 130MB/s. Tahan air, suhu ekstrim, dan magnet.',
                'price' => 599000,
                'discount_price' => 499000,
                'stock' => 45,
                'sku' => 'SDK-EXT-256',
                'condition' => 'new',
                'is_featured' => false,
                'specifications' => [
                    'Kapasitas' => '256 GB',
                    'Kecepatan Baca' => '190 MB/s',
                    'Kecepatan Tulis' => '130 MB/s',
                    'Kelas' => 'A2, V30, U3',
                    'Ketahanan' => 'Waterproof, Shockproof, X-ray proof',
                ],
            ],
            [
                'category_id' => $memory->id,
                'name' => 'Samsung PRO Plus microSDXC 128GB',
                'brand' => 'Samsung',
                'description' => 'MicroSD premium Samsung dengan kecepatan baca 180MB/s, ideal untuk foto dan video 4K.',
                'price' => 349000,
                'discount_price' => 299000,
                'stock' => 55,
                'sku' => 'SAM-PPM-128',
                'condition' => 'new',
                'is_featured' => false,
                'specifications' => [
                    'Kapasitas' => '128 GB',
                    'Kecepatan Baca' => '180 MB/s',
                    'Kecepatan Tulis' => '130 MB/s',
                    'Kelas' => 'A2, V30, U3',
                    'Garansi' => '10 Tahun',
                ],
            ],
        ];

        foreach ($products as $data) {
            $specifications = $data['specifications'];
            unset($data['specifications']);

            $slug = Str::slug($data['name']);
            $product = Product::firstOrCreate(
                ['sku' => $data['sku']],
                array_merge($data, [
                    'slug' => $slug,
                    'specifications' => $specifications,
                ])
            );
        }
    }
}
