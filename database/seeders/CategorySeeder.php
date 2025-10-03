<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            // Product Categories - sesuai dengan produk Dewa Rackindo
            [
                'name' => 'Rak Minimarket',
                'slug' => 'rak-minimarket',
                'description' => 'Berbagai jenis rak untuk minimarket dan toko retail modern. Rak gondola single side dan double side dengan kualitas terbaik.',
                'meta_title' => 'Rak Minimarket - Jual Rak Gondola Minimarket Berkualitas',
                'meta_description' => 'Jual rak minimarket, rak gondola berkualitas tinggi untuk toko retail. Harga terjangkau, pengiriman seluruh Indonesia.',
                'meta_keywords' => 'rak minimarket, rak gondola, jual rak minimarket, harga rak minimarket',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Rak Supermarket',
                'slug' => 'rak-supermarket',
                'description' => 'Rak supermarket dan swalayan dengan kapasitas besar untuk berbagai jenis produk retail.',
                'meta_title' => 'Rak Supermarket - Jual Rak Swalayan Berkualitas Tinggi',
                'meta_description' => 'Rak supermarket dan swalayan berkualitas tinggi. Kokoh, tahan lama, harga pabrik.',
                'meta_keywords' => 'rak supermarket, rak swalayan, jual rak supermarket, rak display',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Rak Gudang',
                'slug' => 'rak-gudang',
                'description' => 'Sistem rak penyimpanan untuk gudang dan warehouse dengan daya tahan tinggi.',
                'meta_title' => 'Rak Gudang - Sistem Penyimpanan Gudang Berkualitas',
                'meta_description' => 'Rak gudang dan warehouse storage system. Kokoh, efisien, kapasitas besar.',
                'meta_keywords' => 'rak gudang, rak warehouse, sistem penyimpanan gudang, heavy duty rack',
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Perlengkapan Toko',
                'slug' => 'perlengkapan-toko',
                'description' => 'Perlengkapan dan aksesoris pendukung untuk toko retail seperti meja kasir, rak rokok, dan display.',
                'meta_title' => 'Perlengkapan Toko - Perlengkapan Toko Retail Lengkap',
                'meta_description' => 'Perlengkapan toko retail lengkap: meja kasir, rak display, aksesoris toko.',
                'meta_keywords' => 'perlengkapan toko, meja kasir, aksesoris toko retail',
                'is_active' => true,
                'sort_order' => 4,
            ],

            // Blog Categories - sesuai dengan expertise Dewa Rackindo
            [
                'name' => 'Tips Bisnis Retail',
                'slug' => 'tips-bisnis-retail',
                'description' => 'Tips dan strategi untuk mengembangkan bisnis retail dan toko modern',
                'meta_title' => 'Tips Bisnis Retail - Strategi Sukses Bisnis Toko',
                'meta_description' => 'Tips dan strategi untuk mengembangkan bisnis retail dan toko modern dari expert Dewa Rackindo.',
                'meta_keywords' => 'tips bisnis retail, strategi toko, bisnis minimarket',
                'is_active' => true,
                'sort_order' => 5,
            ],
            [
                'name' => 'Panduan Produk',
                'slug' => 'panduan-produk',
                'description' => 'Panduan lengkap tentang produk rak dan perlengkapan toko',
                'meta_title' => 'Panduan Produk - Panduan Rak dan Perlengkapan Toko',
                'meta_description' => 'Panduan lengkap tentang produk rak dan perlengkapan toko dari Dewa Rackindo.',
                'meta_keywords' => 'panduan rak, cara memilih rak, tips rak toko',
                'is_active' => true,
                'sort_order' => 6,
            ],
            [
                'name' => 'Studi Kasus',
                'slug' => 'studi-kasus',
                'description' => 'Studi kasus implementasi rak dan layout toko dari berbagai klien',
                'meta_title' => 'Studi Kasus - Success Story Klien Dewa Rackindo',
                'meta_description' => 'Studi kasus implementasi rak dan layout toko dari berbagai klien Dewa Rackindo.',
                'meta_keywords' => 'studi kasus, success story, project dewa rackindo',
                'is_active' => true,
                'sort_order' => 7,
            ],
            [
                'name' => 'Industry News',
                'slug' => 'industry-news',
                'description' => 'Berita dan update terbaru dari industri retail dan teknologi toko',
                'meta_title' => 'Industry News - Berita Industri Retail Terbaru',
                'meta_description' => 'Berita dan update terbaru dari industri retail dan teknologi toko.',
                'meta_keywords' => 'berita retail, industry news, tren retail',
                'is_active' => true,
                'sort_order' => 8,
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
