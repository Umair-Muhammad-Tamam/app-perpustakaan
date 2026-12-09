<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'nama_kategori' => 'Novel',
                'deskripsi' => 'Buku fiksi dan karya sastra.',
            ],
            [
                'nama_kategori' => 'Komik',
                'deskripsi' => 'Buku cerita bergambar dan komik.',
            ],
            [
                'nama_kategori' => 'Sains',
                'deskripsi' => 'Buku ilmu pengetahuan dan penelitian.',
            ],
            [
                'nama_kategori' => 'Teknologi',
                'deskripsi' => 'Buku tentang teknologi dan pemrograman.',
            ],
            [
                'nama_kategori' => 'Sejarah',
                'deskripsi' => 'Buku sejarah Indonesia dan dunia.',
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['nama_kategori' => $category['nama_kategori']],
                $category
            );
        }
    }
}
