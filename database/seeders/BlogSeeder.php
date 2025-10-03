<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class BlogSeeder extends Seeder
{
    public function run()
    {
        $blogPosts = [
            [
                'title' => 'Tips Memilih Rak Minimarket yang Tepat untuk Toko Anda',
                'slug' => 'tips-memilih-rak-minimarket-yang-tepat',
                'excerpt' => 'Panduan lengkap memilih rak minimarket yang sesuai dengan kebutuhan dan anggaran toko Anda. Ketahui material, ukuran, dan tips lainnya.',
                'content' => '
                <p>Memilih rak minimarket yang tepat merupakan investasi penting untuk kesuksesan bisnis retail Anda. Berikut adalah panduan lengkap untuk membantu Anda membuat keputusan yang tepat:</p>

                <h2>1. Pertimbangkan Ukuran dan Layout Toko</h2>
                <p>Ukuran rak harus disesuaikan dengan luas lantai toko Anda. Pastikan ada cukup ruang untuk sirkulasi pelanggan yang nyaman (minimal 90 cm antar rak).</p>

                <h2>2. Pilih Material yang Berkualitas</h2>
                <p>Rak dengan material besi berkualitas tinggi dan dilapisi cat powder coating akan lebih tahan lama dan anti karat. Investasi awal yang lebih tinggi akan menghemat biaya perawatan jangka panjang.</p>

                <h2>3. Perhatikan Kapasitas Beban</h2>
                <p>Pastikan rak dapat menahan beban produk yang akan dipajang. Rak minimarket standar biasanya dapat menahan 30-50 kg per shelf.</p>

                <h2>4. Fleksibilitas dan Modular</h2>
                <p>Pilih rak yang memiliki sistem modular sehingga dapat dikustomisasi sesuai kebutuhan dan mudah dipindah atau ditambah.</p>

                <h2>5. Budget dan ROI</h2>
                <p>Hitung return of investment dengan mempertimbangkan daya tahan, biaya maintenance, dan dampak terhadap penjualan.</p>

                <p>Untuk konsultasi gratis tentang pemilihan rak minimarket yang tepat untuk toko Anda, hubungi tim ahli Dewa Rackindo di 0823-3659-0859.</p>
                ',
                'featured_image' => null,
                'category_id' => null,
                'tags' => ['rak minimarket', 'tips bisnis', 'retail', 'toko'],
                'meta_title' => 'Tips Memilih Rak Minimarket yang Tepat - Panduan Lengkap 2025',
                'meta_description' => 'Panduan lengkap memilih rak minimarket yang tepat untuk toko Anda. Tips material, ukuran, budget, dan ROI. Konsultasi gratis dengan ahli rak.',
                'meta_keywords' => 'tips rak minimarket, cara memilih rak toko, rak minimarket berkualitas, panduan beli rak',
                'is_published' => true,
                'is_featured' => true,
                'published_at' => Carbon::now()->subDays(7),
                'reading_time' => 5,
            ],
            [
                'title' => '7 Keuntungan Menggunakan Rak Gudang Heavy Duty untuk Warehouse',
                'slug' => 'keuntungan-rak-gudang-heavy-duty',
                'excerpt' => 'Mengapa rak gudang heavy duty menjadi pilihan terbaik untuk warehouse modern? Ketahui keuntungan dan manfaatnya untuk efisiensi operasional.',
                'content' => '
                <p>Rak gudang heavy duty menjadi solusi penyimpanan terbaik untuk warehouse modern. Berikut adalah 7 keuntungan utama yang akan Anda dapatkan:</p>

                <h2>1. Kapasitas Beban Tinggi</h2>
                <p>Rak heavy duty dapat menahan beban hingga 2000-5000 kg per level, sangat cocok untuk barang-barang berat dan pallet.</p>

                <h2>2. Optimalisasi Ruang Vertikal</h2>
                <p>Dengan tinggi hingga 10 meter, Anda dapat memaksimalkan penggunaan ruang vertikal gudang dan meningkatkan kapasitas penyimpanan.</p>

                <h2>3. Efisiensi Operasional</h2>
                <p>Sistem pallet rack memungkinkan akses mudah dengan forklift, meningkatkan kecepatan loading dan unloading barang.</p>

                <h2>4. Fleksibilitas Layout</h2>
                <p>Sistem modular memungkinkan perubahan konfigurasi sesuai kebutuhan tanpa merombak seluruh struktur.</p>

                <h2>5. Keamanan dan Safety</h2>
                <p>Dilengkapi dengan safety feature seperti beam lock dan protector untuk mencegah kecelakaan kerja.</p>

                <h2>6. Durabilitas Tinggi</h2>
                <p>Material steel berkualitas tinggi dengan galvanized coating tahan hingga 15-20 tahun dengan maintenance minimal.</p>

                <h2>7. ROI Jangka Panjang</h2>
                <p>Investasi yang menguntungkan dengan payback period yang relatif cepat melalui peningkatan efisiensi operasional.</p>

                <p>Konsultasikan kebutuhan rak gudang heavy duty Anda dengan tim ahli Dewa Rackindo untuk mendapatkan solusi terbaik.</p>
                ',
                'featured_image' => null,
                'category_id' => null,
                'tags' => ['rak gudang', 'heavy duty', 'warehouse', 'logistik'],
                'meta_title' => '7 Keuntungan Rak Gudang Heavy Duty untuk Warehouse Modern',
                'meta_description' => 'Ketahui 7 keuntungan utama rak gudang heavy duty untuk warehouse: kapasitas tinggi, efisiensi operasional, ROI jangka panjang, dan lainnya.',
                'meta_keywords' => 'rak gudang heavy duty, keuntungan rak warehouse, pallet rack, rak industri',
                'is_published' => true,
                'is_featured' => true,
                'published_at' => Carbon::now()->subDays(14),
                'reading_time' => 6,
            ],
            [
                'title' => 'Tren Desain Rak Supermarket Modern untuk Meningkatkan Penjualan',
                'slug' => 'tren-desain-rak-supermarket-modern',
                'excerpt' => 'Desain rak supermarket yang tepat dapat meningkatkan penjualan hingga 30%. Pelajari tren terbaru dan strategi visual merchandising.',
                'content' => '
                <p>Desain rak supermarket yang strategis dapat meningkatkan penjualan hingga 30%. Berikut adalah tren terbaru dalam desain rak supermarket modern:</p>

                <h2>1. End Cap Display yang Menarik</h2>
                <p>Ujung rak (end cap) merupakan area dengan tingkat visibility tertinggi. Gunakan untuk memajang produk promosi atau barang impulsif.</p>

                <h2>2. Eye-Level Placement Strategy</h2>
                <p>Tempatkan produk high-margin di tingkat mata (eye level) untuk memaksimalkan penjualan produk dengan profit tinggi.</p>

                <h2>3. Color Coordination</h2>
                <p>Koordinasi warna rak dengan kategori produk membantu customer navigation dan menciptakan shopping experience yang lebih baik.</p>

                <h2>4. Flexible Shelving System</h2>
                <p>Sistem shelf yang dapat disesuaikan memungkinkan optimalisasi space untuk berbagai ukuran produk dan seasonal display.</p>

                <h2>5. Integrated Technology</h2>
                <p>Electronic shelf label (ESL) dan digital signage terintegrasi dengan rak untuk informasi produk yang real-time.</p>

                <h2>6. Sustainable Materials</h2>
                <p>Tren material ramah lingkungan dan energy-efficient lighting untuk memenuhi standar green building.</p>

                <h2>Tips Visual Merchandising:</h2>
                <ul>
                <li>Gunakan rule of three untuk display produk</li>
                <li>Ciptakan focal point di setiap aisle</li>
                <li>Manfaatkan vertical space secara optimal</li>
                <li>Pastikan clear sight lines untuk customer flow</li>
                </ul>

                <p>Untuk konsultasi desain rak supermarket yang dapat meningkatkan penjualan Anda, hubungi Dewa Rackindo.</p>
                ',
                'featured_image' => null,
                'category_id' => null,
                'tags' => ['rak supermarket', 'visual merchandising', 'desain retail', 'strategi penjualan'],
                'meta_title' => 'Tren Desain Rak Supermarket Modern - Tingkatkan Penjualan 30%',
                'meta_description' => 'Pelajari tren desain rak supermarket modern yang dapat meningkatkan penjualan hingga 30%. Tips visual merchandising dan strategi layout terbaru.',
                'meta_keywords' => 'desain rak supermarket, visual merchandising, tren rak retail, strategi display produk',
                'is_published' => true,
                'is_featured' => false,
                'published_at' => Carbon::now()->subDays(21),
                'reading_time' => 7,
            ],
            [
                'title' => 'Panduan Maintenance Rak Minimarket agar Awet dan Tahan Lama',
                'slug' => 'panduan-maintenance-rak-minimarket',
                'excerpt' => 'Tips perawatan rak minimarket yang tepat dapat memperpanjang usia hingga 15 tahun. Simak panduan maintenance lengkap dari ahli.',
                'content' => '
                <p>Perawatan rak minimarket yang tepat dapat memperpanjang usia pakai hingga 15 tahun dan menghemat biaya replacement. Berikut panduan maintenance lengkap:</p>

                <h2>Daily Maintenance</h2>
                <ul>
                <li>Bersihkan permukaan rak dari debu dan kotoran</li>
                <li>Periksa stabilitas dan kekuatan koneksi</li>
                <li>Pastikan tidak ada beban berlebih di shelf</li>
                <li>Cek kondisi hook dan aksesoris</li>
                </ul>

                <h2>Weekly Maintenance</h2>
                <ul>
                <li>Pembersihan menyeluruh dengan cleaning agent</li>
                <li>Inspeksi visual untuk kerusakan atau karat</li>
                <li>Periksa alignment dan levelness rak</li>
                <li>Rotasi posisi produk untuk menghindari beban tidak merata</li>
                </ul>

                <h2>Monthly Maintenance</h2>
                <ul>
                <li>Deep cleaning dengan desinfektan</li>
                <li>Kencangkan semua baut dan koneksi</li>
                <li>Touch up cat pada area yang mulai mengelupas</li>
                <li>Dokumentasi kondisi dan catat kerusakan</li>
                </ul>

                <h2>Tanda-tanda Rak Perlu Diganti:</h2>
                <ul>
                <li>Karat yang sudah meluas dan dalam</li>
                <li>Deformasi atau bengkok yang signifikan</li>
                <li>Koneksi yang longgar dan tidak bisa dikencangkan</li>
                <li>Kapasitas beban sudah menurun drastis</li>
                </ul>

                <h2>Tips Perawatan Khusus:</h2>
                <ul>
                <li>Hindari penggunaan chemical cleaner yang terlalu keras</li>
                <li>Gunakan cloth yang lembut untuk menghindari goresan</li>
                <li>Lakukan load balancing untuk distribusi berat yang merata</li>
                <li>Simpan spare parts untuk replacement cepat</li>
                </ul>

                <p>Untuk service maintenance profesional atau konsultasi perawatan rak, hubungi technical support Dewa Rackindo.</p>
                ',
                'featured_image' => null,
                'category_id' => null,
                'tags' => ['maintenance rak', 'perawatan rak', 'tips rak awet', 'rak minimarket'],
                'meta_title' => 'Panduan Maintenance Rak Minimarket - Tips Awet 15 Tahun',
                'meta_description' => 'Panduan lengkap maintenance rak minimarket agar awet dan tahan lama hingga 15 tahun. Tips perawatan harian, mingguan, dan bulanan.',
                'meta_keywords' => 'maintenance rak minimarket, perawatan rak toko, tips rak awet, cara merawat rak',
                'is_published' => true,
                'is_featured' => false,
                'published_at' => Carbon::now()->subDays(30),
                'reading_time' => 8,
            ],
        ];

        foreach ($blogPosts as $postData) {
            BlogPost::create($postData);
        }
    }
}
