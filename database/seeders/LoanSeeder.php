<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Loan;
use App\Models\LoanItem;
use App\Models\Member;
use App\Models\User;
use Illuminate\Database\Seeder;

class LoanSeeder extends Seeder
{
    public function run(): void
    {
        $target = 10;
        $current = Loan::count();
        $remaining = max(0, $target - $current);

        $memberIds = Member::pluck('id')->all();
        $userIds = User::pluck('id')->all();
        $bookIds = Book::pluck('id')->all();

        if (
            $remaining === 0 ||
            empty($memberIds) ||
            empty($userIds) ||
            empty($bookIds)
        ) {
            return;
        }

        for ($i = 0; $i < $remaining; $i++) {
            $tanggalPinjam = now()->subDays(
                fake()->numberBetween(1, 30)
            );

            $tanggalKembali = $tanggalPinjam->copy()->addDays(7);

            $status = fake()->randomElement([
                'dipinjam',
                'dikembalikan',
                'dikembalikan',
                'terlambat',
            ]);

            $tanggalDikembalikan = null;

            if ($status === 'dikembalikan') {
                $tanggalDikembalikan = $tanggalPinjam
                    ->copy()
                    ->addDays(fake()->numberBetween(1, 7));
            }

            $loan = Loan::create([
                'member_id' => fake()->randomElement($memberIds),
                'user_id' => fake()->randomElement($userIds),
                'tanggal_pinjam' => $tanggalPinjam,
                'tanggal_kembali' => $tanggalKembali,
                'tanggal_dikembalikan' => $tanggalDikembalikan,
                'status' => $status,
            ]);

            $jumlahBuku = fake()->numberBetween(
                1,
                min(3, count($bookIds))
            );

            $selectedBooks = collect($bookIds)
                ->shuffle()
                ->take($jumlahBuku);

            foreach ($selectedBooks as $bookId) {
                LoanItem::create([
                    'loan_id' => $loan->id,
                    'book_id' => $bookId,
                ]);
            }
        }
    }
}
