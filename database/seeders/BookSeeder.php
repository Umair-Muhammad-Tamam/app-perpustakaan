<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $target = 20;
        $current = Book::count();
        $remaining = max(0, $target - $current);

        if ($remaining > 0) {
            Book::factory()->count($remaining)->create();
        }
    }
}
