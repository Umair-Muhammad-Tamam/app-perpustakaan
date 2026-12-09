<?php

namespace Database\Seeders;

use App\Models\Member;
use Illuminate\Database\Seeder;

class MemberSeeder extends Seeder
{
    public function run(): void
    {
        $target = 15;
        $current = Member::count();
        $remaining = max(0, $target - $current);

        if ($remaining > 0) {
            Member::factory()->count($remaining)->create();
        }
    }
}
