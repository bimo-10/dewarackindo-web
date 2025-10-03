<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Testimonial;

class TestimonialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $testimonials = [
            [
                'client_name' => 'Budi Santoso',
                'client_position' => 'Owner',
                'client_company' => 'Minimarket Berkah Jaya',
                'location' => 'Surabaya, Jawa Timur',
                'content' => 'Dewa Rackindo sangat profesional dalam handling project minimarket kami. Rak gondola yang dipasang sangat kokoh dan berkualitas. Omzet toko naik 45% setelah renovasi dengan layout yang mereka berikan. Tim instalasi juga sangat rapi dan tidak mengganggu operasional toko. Highly recommended!',
                'rating' => 5,
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'client_name' => 'Sarah Rahman',
                'client_position' => 'Store Manager',
                'client_company' => 'Supermarket Segar Prima',
                'location' => 'Bandung, Jawa Barat',
                'content' => 'Renovasi supermarket kami berjalan sangat lancar. Dewa Rackindo berhasil upgrade semua rak ke heavy duty tanpa mengganggu operasional. Kualitas rak sangat baik, sudah 2 tahun tidak ada masalah sama sekali. Customer juga suka dengan layout baru yang lebih rapi.',
                'rating' => 5,
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'client_name' => 'Ahmad Firdaus',
                'client_position' => 'Warehouse Manager',
                'client_company' => 'PT. Distribusi Nusantara',
                'location' => 'Jakarta Utara',
                'content' => 'Pallet rack yang dipasang Dewa Rackindo sangat kokoh untuk warehouse kami. Mampu menahan beban berat dan instalasi sangat presisi. Tim mereka berpengalaman dan paham betul dengan kebutuhan warehouse. Sangat puas dengan hasilnya.',
                'rating' => 5,
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'client_name' => 'Rini Handayani',
                'client_position' => 'Area Manager',
                'client_company' => 'Alfamart Regional Jateng',
                'location' => 'Semarang, Jawa Tengah',
                'content' => 'Project 50 cabang Alfamart berjalan sesuai timeline. Dewa Rackindo mampu maintain consistency kualitas di semua cabang. Standardisasi layout sangat baik dan seragam. Tim project management mereka sangat organized dan komunikatif.',
                'rating' => 5,
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'client_name' => 'Hendro Wijaya',
                'client_position' => 'Managing Director',
                'client_company' => 'CV. Sukses Mandiri',
                'location' => 'Medan, Sumatera Utara',
                'content' => 'Setup toko retail kami dengan Dewa Rackindo sangat memuaskan. Dari konsultasi layout sampai instalasi semuanya profesional. Rak yang dipasang sangat sesuai dengan kebutuhan dan budget. Hasilnya melebihi ekspektasi kami.',
                'rating' => 5,
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 5,
            ],
            [
                'client_name' => 'Lisa Permata',
                'client_position' => 'Operations Manager',
                'client_company' => 'Hypermart Makassar',
                'location' => 'Makassar, Sulawesi Selatan',
                'content' => 'Renovasi supermarket dengan Dewa Rackindo berjalan smooth tanpa gangguan operasional. Kualitas rak heavy duty sangat bagus dan load capacity sesuai spesifikasi. Team instalasi sangat berpengalaman dan safety oriented.',
                'rating' => 4,
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 6,
            ],
            [
                'client_name' => 'Yoga Pratama',
                'client_position' => 'Store Owner',
                'client_company' => 'Toko Elektronik Mandiri',
                'location' => 'Yogyakarta, DIY',
                'content' => 'Layout toko elektronik kami jadi lebih organized setelah pakai rak dari Dewa Rackindo. Display produk jadi lebih menarik dan mudah dicari customer. Kualitas rak sangat baik dan harga kompetitif. Recommended untuk toko retail.',
                'rating' => 4,
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 7,
            ],
            [
                'client_name' => 'Maria Gonzales',
                'client_position' => 'Branch Manager',
                'client_company' => 'Indomaret Bali',
                'location' => 'Denpasar, Bali',
                'content' => 'Setup minimarket baru dengan konsep modern sangat sesuai dengan ekspektasi. Dewa Rackindo memberikan solusi layout yang optimal untuk space terbatas. Instalasi cepat dan hasil akhir sangat rapi dan fungsional.',
                'rating' => 5,
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 8,
            ],
            [
                'client_name' => 'Teguh Suryanto',
                'client_position' => 'Facility Manager',
                'client_company' => 'PT. Gudang Garam Tbk',
                'location' => 'Kediri, Jawa Timur',
                'content' => 'Warehouse setup untuk distribusi center kami sangat profesional. Pallet rack dengan tinggi 4 meter dipasang dengan presisi tinggi. Safety procedure yang ketat dan hasil akhir sesuai standard perusahaan multinasional.',
                'rating' => 5,
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 9,
            ],
            [
                'client_name' => 'Dewi Kartika',
                'client_position' => 'Project Coordinator',
                'client_company' => 'Pemkot Malang',
                'location' => 'Malang, Jawa Timur',
                'content' => 'Modernisasi pasar tradisional berjalan sesuai rencana. Dewa Rackindo memberikan solusi rak yang tahan cuaca dan mudah maintenance. Pedagang juga senang dengan sistem baru yang lebih higienis dan organized.',
                'rating' => 4,
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 10,
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::create($testimonial);
        }
    }
}
