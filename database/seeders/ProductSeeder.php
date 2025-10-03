<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $products = [
            // Rak Minimarket
            [
                'name' => 'Rak Gondola Single Side 150cm',
                'slug' => 'rak-gondola-single-side-150cm',
                'description' => 'Rak gondola single side tinggi 150cm cocok untuk dinding toko minimarket. Dilengkapi dengan shelving yang adjustable dan back panel yang kuat. Material besi berkualitas dengan cat powder coating anti karat.',
                'short_description' => 'Rak gondola single side 150cm untuk minimarket dengan shelving adjustable',
                'specifications' => [
                    'Tinggi' => '150 cm',
                    'Lebar' => '90 cm',
                    'Kedalaman' => '35 cm',
                    'Material' => 'Besi dengan cat powder coating',
                    'Kapasitas' => '50 kg per shelf',
                    'Jumlah Shelf' => '4 tingkat',
                    'Sistem' => 'Knockdown (bongkar pasang)',
                    'Garansi' => '1 tahun dari pabrik'
                ],
                'price' => 850000,
                'sku' => 'RGS-150',
                'category_id' => 1, // Rak Minimarket
                'meta_title' => 'Rak Gondola Single Side 150cm - Rak Minimarket Berkualitas',
                'meta_description' => 'Rak gondola single side 150cm untuk minimarket. Material berkualitas, cat powder coating anti karat. Harga pabrik, garansi resmi.',
                'meta_keywords' => ['rak gondola single', 'rak minimarket', 'jual rak gondola', 'rak toko'],
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Rak Gondola Double Side 150cm',
                'slug' => 'rak-gondola-double-side-150cm',
                'description' => 'Rak gondola double side tinggi 150cm untuk area tengah toko. Dapat diakses dari dua sisi, maksimalkan ruang display produk. Sistem knockdown memudahkan instalasi.',
                'short_description' => 'Rak gondola double side 150cm untuk area tengah minimarket',
                'specifications' => [
                    'Tinggi' => '150 cm',
                    'Lebar' => '90 cm',
                    'Kedalaman' => '70 cm',
                    'Material' => 'Besi dengan cat powder coating',
                    'Kapasitas' => '50 kg per shelf',
                    'Jumlah Shelf' => '8 tingkat (4 per sisi)',
                    'Sistem' => 'Knockdown (bongkar pasang)',
                    'Garansi' => '1 tahun dari pabrik'
                ],
                'price' => 1200000,
                'sku' => 'RGD-150',
                'category_id' => 1, // Rak Minimarket
                'meta_title' => 'Rak Gondola Double Side 150cm - Rak Tengah Minimarket',
                'meta_description' => 'Rak gondola double side 150cm untuk area tengah minimarket. Efisien, kokoh, cat powder coating.',
                'meta_keywords' => ['rak gondola double', 'rak tengah minimarket', 'rak gondola 2 sisi'],
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Rak Gondola Single Side 180cm',
                'slug' => 'rak-gondola-single-side-180cm',
                'description' => 'Rak gondola single side tinggi 180cm untuk toko dengan ceiling tinggi. Memberikan kapasitas display yang lebih besar dengan desain yang kokoh dan tahan lama.',
                'short_description' => 'Rak gondola single side 180cm untuk toko besar',
                'specifications' => [
                    'Tinggi' => '180 cm',
                    'Lebar' => '90 cm',
                    'Kedalaman' => '35 cm',
                    'Material' => 'Besi dengan cat powder coating',
                    'Kapasitas' => '50 kg per shelf',
                    'Jumlah Shelf' => '5 tingkat',
                    'Sistem' => 'Knockdown (bongkar pasang)',
                    'Garansi' => '1 tahun dari pabrik'
                ],
                'price' => 950000,
                'sku' => 'RGS-180',
                'category_id' => 1, // Rak Minimarket
                'meta_title' => 'Rak Gondola Single Side 180cm - Rak Minimarket Tinggi',
                'meta_description' => 'Rak gondola single side 180cm untuk toko besar. Kapasitas display lebih besar, material berkualitas.',
                'meta_keywords' => ['rak gondola 180cm', 'rak minimarket tinggi', 'rak toko besar'],
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 3,
            ],

            // Rak Supermarket
            [
                'name' => 'Rak Supermarket Heavy Duty 200cm',
                'slug' => 'rak-supermarket-heavy-duty-200cm',
                'description' => 'Rak supermarket heavy duty tinggi 200cm untuk beban berat. Cocok untuk produk kemasan besar dan area high traffic. Konstruksi kokoh dengan material premium.',
                'short_description' => 'Rak supermarket heavy duty 200cm untuk beban berat',
                'specifications' => [
                    'Tinggi' => '200 cm',
                    'Lebar' => '120 cm',
                    'Kedalaman' => '40 cm',
                    'Material' => 'Besi tebal 2mm dengan cat powder coating',
                    'Kapasitas' => '100 kg per shelf',
                    'Jumlah Shelf' => '5 tingkat',
                    'Sistem' => 'Knockdown (bongkar pasang)',
                    'Garansi' => '2 tahun dari pabrik'
                ],
                'price' => 1800000,
                'sku' => 'RSH-200',
                'category_id' => 2, // Rak Supermarket
                'meta_title' => 'Rak Supermarket Heavy Duty 200cm - Rak Swalayan Kuat',
                'meta_description' => 'Rak supermarket heavy duty 200cm untuk beban berat. Material premium, kapasitas 100kg per shelf.',
                'meta_keywords' => ['rak supermarket', 'rak swalayan', 'heavy duty rack', 'rak beban berat'],
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Rak Supermarket Standard 180cm',
                'slug' => 'rak-supermarket-standard-180cm',
                'description' => 'Rak supermarket standard tinggi 180cm untuk kebutuhan display produk umum. Design minimalis dengan kekuatan optimal untuk operasional harian.',
                'short_description' => 'Rak supermarket standard 180cm untuk display produk',
                'specifications' => [
                    'Tinggi' => '180 cm',
                    'Lebar' => '100 cm',
                    'Kedalaman' => '35 cm',
                    'Material' => 'Besi dengan cat powder coating',
                    'Kapasitas' => '75 kg per shelf',
                    'Jumlah Shelf' => '4 tingkat',
                    'Sistem' => 'Knockdown (bongkar pasang)',
                    'Garansi' => '1 tahun dari pabrik'
                ],
                'price' => 1400000,
                'sku' => 'RSS-180',
                'category_id' => 2, // Rak Supermarket
                'meta_title' => 'Rak Supermarket Standard 180cm - Rak Swalayan Ekonomis',
                'meta_description' => 'Rak supermarket standard 180cm untuk display produk. Design minimalis, kekuatan optimal.',
                'meta_keywords' => ['rak supermarket standard', 'rak swalayan ekonomis', 'rak display'],
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 2,
            ],

            // Rak Gudang
            [
                'name' => 'Rak Gudang Heavy Duty 3 Meter',
                'slug' => 'rak-gudang-heavy-duty-3-meter',
                'description' => 'Rak gudang heavy duty tinggi 3 meter untuk penyimpanan barang berat. Sistem pallet rack dengan kapasitas tinggi dan konstruksi industrial grade.',
                'short_description' => 'Rak gudang heavy duty 3 meter untuk warehouse',
                'specifications' => [
                    'Tinggi' => '300 cm',
                    'Lebar' => '270 cm',
                    'Kedalaman' => '110 cm',
                    'Material' => 'Besi profil heavy duty dengan cat powder coating',
                    'Kapasitas' => '2000 kg per level',
                    'Jumlah Level' => '3 tingkat',
                    'Sistem' => 'Pallet rack knockdown',
                    'Garansi' => '3 tahun dari pabrik'
                ],
                'price' => 8500000,
                'sku' => 'RGH-300',
                'category_id' => 3, // Rak Gudang
                'meta_title' => 'Rak Gudang Heavy Duty 3 Meter - Sistem Penyimpanan Warehouse',
                'meta_description' => 'Rak gudang heavy duty 3 meter untuk warehouse. Kapasitas 2000kg per level, sistem pallet rack.',
                'meta_keywords' => ['rak gudang', 'pallet rack', 'rak warehouse', 'heavy duty storage'],
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 1,
            ],

            // Perlengkapan Toko
            [
                'name' => 'Meja Kasir dengan Rak Rokok',
                'slug' => 'meja-kasir-dengan-rak-rokok',
                'description' => 'Meja kasir khusus minimarket dengan rak display rokok terintegrasi. Desain ergonomis dan fungsional dengan tempat penyimpanan yang memadai untuk operasional kasir.',
                'short_description' => 'Meja kasir minimarket dengan rak rokok terintegrasi',
                'specifications' => [
                    'Tinggi' => '85 cm',
                    'Lebar' => '120 cm',
                    'Kedalaman' => '60 cm',
                    'Material' => 'Kombinasi besi dan kaca tempered',
                    'Fitur' => 'Rak rokok, laci, tempat printer, cable management',
                    'Warna' => 'Silver dengan aksen hitam',
                    'Sistem' => 'Knockdown (bongkar pasang)',
                    'Garansi' => '1 tahun dari pabrik'
                ],
                'price' => 2500000,
                'sku' => 'MKR-001',
                'category_id' => 4, // Perlengkapan Toko
                'meta_title' => 'Meja Kasir dengan Rak Rokok - Counter Kasir Minimarket',
                'meta_description' => 'Meja kasir minimarket dengan rak rokok terintegrasi. Desain modern, fungsional, material berkualitas.',
                'meta_keywords' => ['meja kasir', 'rak rokok', 'counter kasir', 'perlengkapan toko'],
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Rak Display Snack',
                'slug' => 'rak-display-snack',
                'description' => 'Rak display khusus untuk snack dan makanan ringan. Desain miring yang memudahkan customer mengambil produk dengan visibility yang optimal.',
                'short_description' => 'Rak display snack dengan desain miring',
                'specifications' => [
                    'Tinggi' => '120 cm',
                    'Lebar' => '80 cm',
                    'Kedalaman' => '40 cm',
                    'Material' => 'Besi dengan cat powder coating',
                    'Tipe' => 'Display miring adjustable',
                    'Jumlah Level' => '4 tingkat',
                    'Sistem' => 'Knockdown (bongkar pasang)',
                    'Garansi' => '1 tahun dari pabrik'
                ],
                'price' => 750000,
                'sku' => 'RDS-001',
                'category_id' => 4, // Perlengkapan Toko
                'meta_title' => 'Rak Display Snack - Rak Makanan Ringan Minimarket',
                'meta_description' => 'Rak display snack dengan desain miring untuk minimarket. Visibility optimal, mudah diakses customer.',
                'meta_keywords' => ['rak display snack', 'rak makanan ringan', 'display minimarket'],
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 2,
            ],
        ];

        foreach ($products as $productData) {
            Product::create($productData);
        }
    }
}
