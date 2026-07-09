<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Article;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create a demo user
        $user = User::create([
            'name' => 'Budi Penulis',
            'email' => 'budi@example.com',
            'password' => Hash::make('password'),
        ]);

        // 2. Create categories
        $categoriesData = [
            [
                'name' => 'Teknologi',
                'slug' => 'teknologi',
                'description' => 'Membahas perkembangan teknologi terbaru, gadget, dan tips programming.'
            ],
            [
                'name' => 'Pendidikan',
                'slug' => 'pendidikan',
                'description' => 'Informasi penting seputar edukasi, beasiswa, dan metode belajar efektif.'
            ],
            [
                'name' => 'Gaya Hidup',
                'slug' => 'gaya-hidup',
                'description' => 'Gaya hidup sehat, tips pengembangan diri, dan manajemen waktu.'
            ],
            [
                'name' => 'Kuliner',
                'slug' => 'kuliner',
                'description' => 'Kumpulan resep makanan tradisional hingga modern dan review tempat makan.'
            ]
        ];

        $categories = [];
        foreach ($categoriesData as $data) {
            $categories[$data['slug']] = Category::create([
                'user_id' => $user->id,
                'name' => $data['name'],
                'slug' => $data['slug'],
                'description' => $data['description']
            ]);
        }

        // 3. Create articles (at least 5)
        $articles = [
            [
                'title' => 'Masa Depan AI di Indonesia',
                'slug' => 'masa-depan-ai-di-indonesia',
                'content' => '<h1>Masa Depan AI di Indonesia</h1><p>Teknologi Kecerdasan Buatan (AI) terus berkembang pesat secara global. Di Indonesia, penerapan AI mulai terlihat di berbagai sektor mulai dari layanan pelanggan menggunakan chatbot, optimasi logistik, hingga analisis medis di sektor kesehatan.</p><p>Pemerintah sendiri telah menyusun Strategi Nasional Kecerdasan Buatan (Stranas KA) untuk memandu arah pengembangan AI agar memberikan dampak ekonomi positif bagi bangsa.</p>',
                'category_slug' => 'teknologi',
                'status' => 'published',
                'thumbnail' => null
            ],
            [
                'title' => 'Tips Belajar Efektif di Rumah',
                'slug' => 'tips-belajar-efektif-di-rumah',
                'content' => '<h1>Tips Belajar Efektif di Rumah</h1><p>Belajar dari rumah membutuhkan disiplin yang tinggi. Tanpa adanya pengawasan langsung, terkadang konsentrasi kita mudah terpecah.</p><p>Berikut adalah tips praktis untuk belajar lebih produktif di rumah:</p><ul><li>Buat ruang belajar khusus yang nyaman dan minim gangguan.</li><li>Tentukan jadwal belajar yang teratur dan patuhi.</li><li>Jauhkan gadget atau media sosial selama sesi belajar berlangsung.</li><li>Luangkan waktu untuk istirahat singkat (metode Pomodoro).</li></ul>',
                'category_slug' => 'pendidikan',
                'status' => 'published',
                'thumbnail' => null
            ],
            [
                'title' => 'Cara Menjaga Kesehatan Mental saat Work from Home',
                'slug' => 'cara-menjaga-kesehatan-mental-saat-work-from-home',
                'content' => '<h1>Kesehatan Mental & WFH</h1><p>Bekerja dari rumah (WFH) menawarkan fleksibilitas yang tinggi, namun juga dapat mengaburkan batas antara kehidupan pribadi dan profesional. Banyak pekerja mengeluhkan kelelahan atau burn-out.</p><p>Penting untuk menetapkan jam kerja yang jelas, menyempatkan berolahraga ringan di sela kesibukan, serta tetap terhubung secara sosial dengan keluarga atau rekan kerja meskipun secara virtual.</p>',
                'category_slug' => 'gaya-hidup',
                'status' => 'published',
                'thumbnail' => null
            ],
            [
                'title' => 'Resep Nasi Goreng Spesial ala Rumahan',
                'slug' => 'resep-nasi-goreng-spesial-ala-rumahan',
                'content' => '<h1>Resep Nasi Goreng Spesial</h1><p>Nasi goreng adalah kuliner sejuta umat yang mudah disajikan kapan saja. Untuk membuat nasi goreng rumahan terasa spesial seperti di restoran bintang lima, berikut bahan dan langkahnya:</p><p><strong>Bahan-bahan:</strong> Nasi putih dingin, bawang putih, bawang merah, cabai rawit, kecap manis, garam, telur, suwiran ayam, dan margarin.</p><p><strong>Langkah:</strong> Tumis bumbu halus hingga harum, masukkan telur lalu buat orak-arik. Tambahkan suwiran ayam, masukkan nasi putih dingin. Beri kecap manis dan garam secukupnya, aduk hingga bumbu merata di atas api besar.</p>',
                'category_slug' => 'kuliner',
                'status' => 'published',
                'thumbnail' => null
            ],
            [
                'title' => 'Mengenal Framework Laravel untuk Pemula',
                'slug' => 'mengenal-framework-laravel-untuk-pemula',
                'content' => '<h1>Mengapa Memilih Laravel?</h1><p>Laravel merupakan salah satu framework PHP paling populer di dunia saat ini. Dengan sintaks yang elegan dan ekspresif, Laravel mempermudah proses pembuatan aplikasi web berskala kecil hingga enterprise.</p><p>Fitur bawaan seperti sistem routing, Eloquent ORM, migrasi database, dan Blade templating engine membuat produktivitas developer meningkat pesat.</p>',
                'category_slug' => 'teknologi',
                'status' => 'published',
                'thumbnail' => null
            ],
            [
                'title' => 'Ide Liburan Seru Akhir Pekan yang Hemat',
                'slug' => 'ide-liburan-seru-akhir-pekan-yang-hemat',
                'content' => '<h1>Ide Liburan Hemat</h1><p>Artikel ini masih berstatus draft dan belum dipublikasikan ke halaman utama publik.</p><p>Liburan akhir pekan tidak harus mahal. Beberapa ide aktivitas seru antara lain piknik di taman kota, bersepeda keliling lingkungan perumahan, atau mengunjungi museum lokal yang tiket masuknya murah.</p>',
                'category_slug' => 'gaya-hidup',
                'status' => 'draft',
                'thumbnail' => null
            ]
        ];

        foreach ($articles as $art) {
            Article::create([
                'user_id' => $user->id,
                'category_id' => $categories[$art['category_slug']]->id,
                'title' => $art['title'],
                'slug' => $art['slug'],
                'content' => $art['content'],
                'thumbnail' => $art['thumbnail'],
                'status' => $art['status']
            ]);
        }
    }
}
