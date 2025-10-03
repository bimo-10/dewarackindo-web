<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\BlogPost;
use App\Models\Category;

class BlogPostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $blogPosts = [
            [
                'title' => 'Tips Memilih Rak Gondola yang Tepat untuk Minimarket',
                'slug' => 'tips-memilih-rak-gondola-yang-tepat-untuk-minimarket',
                'excerpt' => 'Panduan lengkap memilih rak gondola yang sesuai dengan kebutuhan toko minimarket Anda. Dari ukuran, material, hingga layout yang optimal.',
                'content' => '<h2>Mengapa Pemilihan Rak Gondola Penting?</h2>

<p>Rak gondola merupakan jantung dari sebuah minimarket. Pemilihan yang tepat akan mempengaruhi efisiensi operasional, kenyamanan berbelanja customer, dan tentunya profitabilitas toko Anda.</p>

<h3>1. Pertimbangan Ukuran dan Dimensi</h3>

<p>Ukuran rak gondola harus disesuaikan dengan:</p>
<ul>
<li><strong>Luas area toko</strong> - Pastikan ada ruang yang cukup untuk customer berjalan</li>
<li><strong>Tinggi ceiling</strong> - Rak yang terlalu tinggi akan sulit dijangkau</li>
<li><strong>Target demographic</strong> - Pertimbangkan tinggi rata-rata customer</li>
</ul>

<h3>2. Material dan Kualitas</h3>

<p>Pilih rak dengan material berkualitas:</p>
<ul>
<li><strong>Besi dengan cat powder coating</strong> - Tahan karat dan awet</li>
<li><strong>Load capacity yang sesuai</strong> - Minimal 50kg per shelf</li>
<li><strong>Sistem knockdown</strong> - Memudahkan instalasi dan maintenance</li>
</ul>

<h3>3. Layout dan Traffic Flow</h3>

<p>Desain layout yang optimal:</p>
<ul>
<li>Rak single side untuk area dinding</li>
<li>Rak double side untuk area tengah</li>
<li>Lebar lorong minimal 120cm untuk 2 trolley</li>
<li>Area kasir yang mudah diakses</li>
</ul>

<h3>4. Budget dan ROI</h3>

<p>Pertimbangkan investasi jangka panjang:</p>
<ul>
<li>Harga vs kualitas - Jangan terjebak harga murah</li>
<li>Garansi dari manufacturer</li>
<li>Service dan maintenance support</li>
<li>Upgrade possibility di masa depan</li>
</ul>

<h2>Rekomendasi Dewa Rackindo</h2>

<p>Dewa Rackindo menawarkan konsultasi gratis untuk layout toko Anda. Dengan pengalaman 30 tahun melayani ribuan toko di Indonesia, kami memahami kebutuhan spesifik setiap jenis usaha retail.</p>

<p><strong>Hubungi kami untuk konsultasi gratis:</strong><br>
WhatsApp: 0823-3659-0859<br>
Email: dewarackindo@gmail.com</p>',
                'category_id' => 6, // Panduan Produk
                'tags' => ['rak gondola', 'tips minimarket', 'layout toko', 'retail'],
                'meta_title' => 'Tips Memilih Rak Gondola Minimarket - Panduan Lengkap',
                'meta_description' => 'Panduan lengkap memilih rak gondola yang tepat untuk minimarket. Tips ukuran, material, layout, dan budget dari expert Dewa Rackindo.',
                'meta_keywords' => ['rak gondola', 'tips minimarket', 'memilih rak', 'layout toko'],
                'is_published' => true,
                'is_featured' => true,
                'published_at' => '2024-09-15 10:00:00',
                'reading_time' => 5,
            ],
            [
                'title' => '5 Kesalahan Layout Toko yang Harus Dihindari',
                'slug' => '5-kesalahan-layout-toko-yang-harus-dihindari',
                'excerpt' => 'Hindari 5 kesalahan fatal dalam mendesain layout toko yang dapat mengurangi penjualan dan kenyamanan customer berbelanja.',
                'content' => '<h2>Layout Toko yang Buruk = Penjualan yang Buruk</h2>

<p>Layout toko yang tidak optimal dapat mengurangi penjualan hingga 30%. Berikut 5 kesalahan yang sering terjadi dan cara menghindarinya:</p>

<h3>1. Lorong yang Terlalu Sempit</h3>

<p><strong>Masalah:</strong> Customer merasa sesak dan tidak nyaman berbelanja</p>
<p><strong>Solusi:</strong> Pastikan lebar lorong minimal 120cm untuk 2 trolley berpapasan</p>

<h3>2. Area Kasir yang Sulit Diakses</h3>

<p><strong>Masalah:</strong> Antrian panjang dan customer frustasi</p>
<p><strong>Solusi:</strong> Posisikan kasir di area yang mudah ditemukan dengan akses langsung</p>

<h3>3. Produk High-Value di Area Tersembunyi</h3>

<p><strong>Masalah:</strong> Produk dengan margin tinggi tidak terlihat customer</p>
<p><strong>Solusi:</strong> Tempatkan produk premium di eye-level dan area dengan traffic tinggi</p>

<h3>4. Tidak Ada Clear Sight Line</h3>

<p><strong>Masalah:</strong> Staff tidak bisa memantau seluruh area toko</p>
<p><strong>Solusi:</strong> Design layout yang memungkinkan visibility dari kasir ke seluruh area</p>

<h3>5. Mengabaikan Customer Journey</h3>

<p><strong>Masalah:</strong> Customer bingung mencari produk dan meninggalkan toko</p>
<p><strong>Solusi:</strong> Buat flow yang natural dari entrance → produk daily needs → impulse buy → kasir</p>

<h2>Tips Layout Optimal</h2>

<ul>
<li><strong>80-20 Rule:</strong> 80% area untuk display, 20% untuk sirkulasi</li>
<li><strong>Eye Level = Buy Level:</strong> Produk terlaris di ketinggian mata</li>
<li><strong>Power Wall:</strong> Dinding kanan entrance untuk first impression</li>
<li><strong>Decompression Zone:</strong> Area entrance yang memberikan waktu customer beradaptasi</li>
</ul>

<h2>Konsultasi Layout Gratis</h2>

<p>Dewa Rackindo menyediakan layanan konsultasi layout gratis termasuk gambar 3D layout toko Anda. Tim expert kami akan membantu mengoptimalkan setiap meter persegi toko untuk maksimalisasi penjualan.</p>',
                'category_id' => 5, // Tips Bisnis Retail
                'tags' => ['layout toko', 'tips bisnis', 'retail strategy', 'customer experience'],
                'meta_title' => '5 Kesalahan Layout Toko yang Mengurangi Penjualan',
                'meta_description' => 'Hindari 5 kesalahan fatal layout toko yang dapat mengurangi penjualan hingga 30%. Tips dari expert retail Dewa Rackindo.',
                'meta_keywords' => ['layout toko', 'kesalahan retail', 'tips bisnis', 'optimasi toko'],
                'is_published' => true,
                'is_featured' => true,
                'published_at' => '2024-09-10 14:30:00',
                'reading_time' => 7,
            ],
            [
                'title' => 'Studi Kasus: Transformasi Minimarket Berkah Jaya',
                'slug' => 'studi-kasus-transformasi-minimarket-berkah-jaya',
                'excerpt' => 'Bagaimana Minimarket Berkah Jaya meningkatkan omzet 45% setelah renovasi dengan rak gondola Dewa Rackindo. Studi kasus lengkap dengan data sebelum dan sesudah.',
                'content' => '<h2>Background Project</h2>

<p><strong>Klien:</strong> Minimarket Berkah Jaya, Surabaya<br>
<strong>Luas Toko:</strong> 60m²<br>
<strong>Problem:</strong> Omzet stagnan, layout tidak optimal, customer complaint</p>

<h3>Kondisi Sebelum Renovasi</h3>

<ul>
<li>Omzet bulanan: Rp 45 juta</li>
<li>Traffic harian: 150 customer</li>
<li>Average transaction: Rp 10.000</li>
<li>Customer satisfaction: 3.2/5</li>
</ul>

<h3>Masalah yang Diidentifikasi</h3>

<ol>
<li><strong>Layout tidak efisien</strong> - Banyak dead space</li>
<li><strong>Rak lama berkarat</strong> - Kesan kotor dan tidak higienis</li>
<li><strong>Display produk tidak optimal</strong> - Produk premium tersembunyi</li>
<li><strong>Lorong terlalu sempit</strong> - Customer merasa sesak</li>
</ol>

<h3>Solusi yang Diterapkan</h3>

<h4>1. Layout Redesign</h4>
<ul>
<li>Ganti 18 unit rak lama dengan 22 unit rak gondola baru</li>
<li>Pelebaran lorong utama menjadi 130cm</li>
<li>Relokasi area kasir ke posisi strategis</li>
</ul>

<h4>2. Product Placement Strategy</h4>
<ul>
<li>Produk daily needs di eye-level</li>
<li>Impulse buy items dekat kasir</li>
<li>Premium products di area high-traffic</li>
</ul>

<h4>3. Visual Merchandising</h4>
<ul>
<li>Konsisten brand color dengan rak silver</li>
<li>Proper lighting di setiap section</li>
<li>Clear product category signage</li>
</ul>

<h3>Hasil Setelah 3 Bulan</h3>

<ul>
<li><strong>Omzet bulanan:</strong> Rp 65 juta (+45%)</li>
<li><strong>Traffic harian:</strong> 200 customer (+33%)</li>
<li><strong>Average transaction:</strong> Rp 13.000 (+30%)</li>
<li><strong>Customer satisfaction:</strong> 4.6/5 (+44%)</li>
</ul>

<h3>Key Success Factors</h3>

<ol>
<li><strong>Professional consultation</strong> - Tim Dewa Rackindo memberikan analisis mendalam</li>
<li><strong>Quality products</strong> - Rak gondola dengan material premium</li>
<li><strong>Proper installation</strong> - Instalasi rapi tanpa mengganggu operasional</li>
<li><strong>Ongoing support</strong> - Follow up dan maintenance guidance</li>
</ol>

<h2>Testimoni Owner</h2>

<blockquote>
<p>"Saya awalnya ragu untuk renovasi karena takut modal besar. Tapi setelah konsultasi dengan Dewa Rackindo dan melihat hasil proyeksi, saya yakin. Hasilnya luar biasa! Omzet naik 45% dalam 3 bulan. Customer juga lebih nyaman berbelanja. Investasi rak gondola Dewa Rackindo sudah balik modal dalam 8 bulan."</p>
<cite>- Pak Budi, Owner Minimarket Berkah Jaya</cite>
</blockquote>

<h2>Kesimpulan</h2>

<p>Investasi yang tepat dalam layout dan equipment toko dapat memberikan ROI yang signifikan. Kunci sukses adalah:</p>
<ul>
<li>Analisis yang mendalam terhadap kondisi existing</li>
<li>Design layout yang customer-centric</li>
<li>Pemilihan equipment berkualitas</li>
<li>Implementasi yang profesional</li>
</ul>',
                'category_id' => 7, // Studi Kasus
                'tags' => ['studi kasus', 'transformasi toko', 'ROI', 'success story'],
                'meta_title' => 'Studi Kasus: Minimarket Berkah Jaya Omzet Naik 45%',
                'meta_description' => 'Studi kasus transformasi Minimarket Berkah Jaya dengan rak gondola Dewa Rackindo. Omzet naik 45% dalam 3 bulan.',
                'meta_keywords' => ['studi kasus', 'minimarket sukses', 'rak gondola', 'transformasi toko'],
                'is_published' => true,
                'is_featured' => true,
                'published_at' => '2024-09-05 09:15:00',
                'reading_time' => 8,
            ],
            [
                'title' => 'Tren Retail Indonesia 2024: Apa yang Perlu Dipersiapkan?',
                'slug' => 'tren-retail-indonesia-2024-apa-yang-perlu-dipersiapkan',
                'excerpt' => 'Analisis tren retail Indonesia 2024 dan persiapan yang diperlukan para pelaku usaha retail untuk tetap kompetitif di era digital.',
                'content' => '<h2>Landscape Retail Indonesia 2024</h2>

<p>Industri retail Indonesia mengalami transformasi besar di tahun 2024. Berikut tren utama yang perlu diperhatikan:</p>

<h3>1. Hybrid Shopping Experience</h3>

<p>Customer kini mengharapkan seamless experience antara online dan offline:</p>
<ul>
<li><strong>Click & Collect:</strong> Pesan online, ambil di toko</li>
<li><strong>In-store pickup:</strong> Integrasi inventory online-offline</li>
<li><strong>Virtual showroom:</strong> AR/VR untuk preview produk</li>
</ul>

<h3>2. Sustainability Focus</h3>

<p>Konsumen semakin peduli lingkungan:</p>
<ul>
<li>Preferensi produk ramah lingkungan</li>
<li>Packaging yang biodegradable</li>
<li>Energy-efficient store operations</li>
</ul>

<h3>3. Local Products Boom</h3>

<p>Tren "local pride" semakin menguat:</p>
<ul>
<li>UMKM products mendapat tempat premium</li>
<li>Local sourcing menjadi selling point</li>
<li>Community-based marketing</li>
</ul>

<h3>4. Technology Integration</h3>

<p>Teknologi menjadi kebutuhan, bukan lagi opsi:</p>
<ul>
<li><strong>Smart POS systems</strong> - Real-time inventory tracking</li>
<li><strong>Digital payment</strong> - Cashless transaction preference</li>
<li><strong>Data analytics</strong> - Customer behavior insights</li>
<li><strong>IoT sensors</strong> - Temperature monitoring, security</li>
</ul>

<h2>Persiapan yang Diperlukan</h2>

<h3>1. Infrastructure Upgrade</h3>

<p>Pastikan toko siap mengadopsi teknologi:</p>
<ul>
<li>Reliable internet connection</li>
<li>Modern POS systems</li>
<li>Digital payment terminals</li>
<li>Security systems yang up-to-date</li>
</ul>

<h3>2. Store Layout Optimization</h3>

<p>Layout harus mendukung new retail behaviors:</p>
<ul>
<li><strong>Flexible display areas</strong> - Mudah di-reconfigure</li>
<li><strong>Self-service zones</strong> - Untuk grab-and-go products</li>
<li><strong>Experience areas</strong> - Product testing/demo space</li>
<li><strong>Pickup zones</strong> - Untuk online orders</li>
</ul>

<h3>3. Staff Training</h3>

<p>Human capital tetap penting di era digital:</p>
<ul>
<li>Product knowledge yang mendalam</li>
<li>Customer service excellence</li>
<li>Technology literacy</li>
<li>Problem-solving skills</li>
</ul>

<h3>4. Inventory Management</h3>

<p>Stock management yang lebih sophisticated:</p>
<ul>
<li>Real-time inventory tracking</li>
<li>Demand forecasting</li>
<li>Automated reordering</li>
<li>Multi-channel inventory visibility</li>
</ul>

<h2>Peran Equipment dalam Transformasi</h2>

<p>Rak dan equipment toko juga harus evolusi:</p>

<h3>Smart Shelving</h3>
<ul>
<li>Weight sensors untuk auto-stock monitoring</li>
<li>LED strips untuk product highlighting</li>
<li>Digital price tags</li>
</ul>

<h3>Modular Design</h3>
<ul>
<li>Easy reconfiguration untuk seasonal changes</li>
<li>Scalable untuk business growth</li>
<li>Compatible dengan technology add-ons</li>
</ul>

<h2>Rekomendasi Dewa Rackindo</h2>

<p>Sebagai pioneer dalam industri rak retail Indonesia selama 30 tahun, Dewa Rackindo terus berinovasi untuk mendukung transformasi retail:</p>

<ul>
<li><strong>Future-ready designs</strong> - Rak yang compatible dengan teknologi masa depan</li>
<li><strong>Modular systems</strong> - Mudah upgrade tanpa renovasi total</li>
<li><strong>Sustainability focus</strong> - Material eco-friendly dengan durability tinggi</li>
<li><strong>Consultation services</strong> - Membantu planning transformasi retail</li>
</ul>

<h2>Action Plan untuk 2024</h2>

<ol>
<li><strong>Q1:</strong> Assessment current infrastructure dan gaps analysis</li>
<li><strong>Q2:</strong> Planning & budgeting untuk upgrade</li>
<li><strong>Q3:</strong> Implementation fase 1 (critical systems)</li>
<li><strong>Q4:</strong> Implementation fase 2 & optimization</li>
</ol>

<p>Jangan tunggu kompetitor lebih dulu bergerak. Mulai persiapan transformasi retail Anda sekarang!</p>',
                'category_id' => 8, // Industry News
                'tags' => ['tren retail', 'retail 2024', 'digital transformation', 'industry insight'],
                'meta_title' => 'Tren Retail Indonesia 2024: Persiapan Era Digital',
                'meta_description' => 'Analisis tren retail Indonesia 2024 dan persiapan yang diperlukan untuk tetap kompetitif di era digital transformation.',
                'meta_keywords' => ['tren retail 2024', 'retail indonesia', 'digital transformation', 'future retail'],
                'is_published' => true,
                'is_featured' => false,
                'published_at' => '2024-09-01 11:45:00',
                'reading_time' => 10,
            ],
        ];

        foreach ($blogPosts as $post) {
            BlogPost::create($post);
        }
    }
}
