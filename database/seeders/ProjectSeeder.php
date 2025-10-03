<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Project;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $projects = [
            [
                'title' => 'Setup Minimarket Modern Indomaret Partner',
                'slug' => 'setup-minimarket-modern-indomaret-partner',
                'description' => 'Proyek setup lengkap minimarket modern untuk Indomaret Partner di Jakarta. Meliputi instalasi rak gondola, meja kasir, dan layout optimization untuk memaksimalkan ruang display produk. Total 150 unit rak dengan sistem knockdown untuk kemudahan instalasi.',
                'short_description' => 'Setup minimarket modern dengan 150 unit rak gondola untuk Indomaret Partner Jakarta',
                'client_name' => 'Indomaret Partner Jakarta',
                'location' => 'Jakarta, Indonesia',
                'completion_date' => '2024-08-15',
                'meta_title' => 'Setup Minimarket Modern Indomaret Partner - Dewa Rackindo',
                'meta_description' => 'Proyek setup minimarket modern Indomaret Partner dengan rak gondola dan layout optimization. Peningkatan kapasitas display 35%.',
                'meta_keywords' => 'setup minimarket, rak gondola, layout toko, indomaret partner',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Renovasi Supermarket Hypermart Surabaya',
                'slug' => 'renovasi-supermarket-hypermart-surabaya',
                'description' => 'Renovasi total supermarket Hypermart Surabaya dengan upgrade sistem rak menjadi heavy duty. Proyek meliputi penggantian 500 unit rak lama dengan rak supermarket heavy duty yang mampu menahan beban hingga 100kg per shelf.',
                'short_description' => 'Renovasi 500 unit rak supermarket heavy duty di Hypermart Surabaya',
                'client_name' => 'Hypermart Surabaya',
                'location' => 'Surabaya, Indonesia',
                'completion_date' => '2024-06-30',
                'meta_title' => 'Renovasi Supermarket Hypermart Surabaya - Heavy Duty Rack',
                'meta_description' => 'Renovasi supermarket Hypermart dengan 500 unit rak heavy duty. Zero downtime, peningkatan kapasitas 50%.',
                'meta_keywords' => 'renovasi supermarket, heavy duty rack, hypermart, rak supermarket',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'Warehouse Setup PT. Indofood Distribusi',
                'slug' => 'warehouse-setup-pt-indofood-distribusi',
                'description' => 'Setup warehouse lengkap PT. Indofood Distribusi dengan sistem pallet rack 4 meter. Proyek meliputi instalasi 200 unit pallet rack dengan kapasitas total 2000 ton untuk distribusi produk Indofood ke seluruh Jawa Timur.',
                'short_description' => 'Setup warehouse dengan 200 unit pallet rack 4 meter untuk PT. Indofood',
                'client_name' => 'PT. Indofood Distribusi',
                'location' => 'Gresik, Indonesia',
                'completion_date' => '2024-05-30',
                'meta_title' => 'Warehouse Setup PT. Indofood - Pallet Rack System',
                'meta_description' => 'Setup warehouse PT. Indofood dengan 200 unit pallet rack 4 meter. Kapasitas storage meningkat 300%.',
                'meta_keywords' => 'warehouse setup, pallet rack, indofood, storage system',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'title' => 'Franchise Setup Alfamart 50 Cabang',
                'slug' => 'franchise-setup-alfamart-50-cabang',
                'description' => 'Proyek besar setup 50 cabang Alfamart baru di Jawa Tengah. Standardisasi layout dan equipment untuk memastikan konsistensi brand experience di semua outlet. Total 2500 unit rak gondola dan 50 set meja kasir.',
                'short_description' => 'Setup 50 cabang Alfamart dengan 2500 unit rak gondola di Jawa Tengah',
                'client_name' => 'PT. Sumber Alfaria Trijaya',
                'location' => 'Jawa Tengah, Indonesia',
                'completion_date' => '2024-03-31',
                'meta_title' => 'Franchise Setup Alfamart 50 Cabang - Mass Installation',
                'meta_description' => 'Setup 50 cabang Alfamart dengan 2500 unit rak gondola. Timeline 8 bulan, consistency 100%.',
                'meta_keywords' => 'franchise setup, alfamart, mass installation, brand standardization',
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'title' => 'Modernisasi Pasar Tradisional Malang',
                'slug' => 'modernisasi-pasar-tradisional-malang',
                'description' => 'Proyek modernisasi Pasar Tradisional Malang menjadi pasar modern dengan konsep semi-tradisional. Instalasi rak display yang mudah dibersihkan dan tahan cuaca untuk area semi-outdoor.',
                'short_description' => 'Modernisasi pasar tradisional dengan rak weather resistant di Malang',
                'client_name' => 'Pemkot Malang',
                'location' => 'Malang, Indonesia',
                'completion_date' => '2024-07-15',
                'meta_title' => 'Modernisasi Pasar Tradisional Malang - Market Modernization',
                'meta_description' => 'Modernisasi Pasar Tradisional Malang dengan rak weather resistant. Visitor traffic meningkat 60%.',
                'meta_keywords' => 'modernisasi pasar, pasar tradisional, weather resistant rack, malang',
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 5,
            ],
        ];

        foreach ($projects as $project) {
            Project::create($project);
        }
    }
}
