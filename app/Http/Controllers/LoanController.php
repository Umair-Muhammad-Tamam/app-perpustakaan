<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use App\Models\Loan;
use App\Models\Member;
use App\Models\Book;

class LoanController extends Controller
{
    public function index()
    {
        $loans = Loan::with([
            'member',
            'user',
            'loanItems.book'
        ])->paginate(10);

        return view('loans.index', compact('loans'));
    }

    public function create()
    {
        $members = Member::where('status', 'aktif')->get();
        $books = Book::where('stok', '>', 0)->get();

        return view('loans.create', compact(
            'members',
            'books'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
            'book_ids' => 'required|array|min:1',
            'book_ids.*' => 'required|distinct|exists:books,id',
        ]);

        DB::transaction(function () use ($validated) {
            $loan = Loan::create([
                'member_id' => $validated['member_id'],
                'user_id' => auth()->id(),
                'tanggal_pinjam' => $validated['tanggal_pinjam'],
                'tanggal_kembali' => $validated['tanggal_kembali'],
                'status' => 'dipinjam',
            ]);

            foreach ($validated['book_ids'] as $bookId) {
                $loan->loanItems()->create([
                    'book_id' => $bookId,
                ]);
            }
        });

        return redirect()->route('loans.index')
            ->with('success', 'Peminjaman berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $loan = Loan::with([
            'member',
            'user',
            'loanItems.book'
        ])->findOrFail($id);

        return view('loans.show', compact('loan'));
    }

    public function edit(string $id)
    {
        $loan = Loan::findOrFail($id);

        return view('loans.edit', compact('loan'));
    }

    public function update(Request $request, string $id)
    {
        $loan = Loan::findOrFail($id);

        $validated = $request->validate([
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
            'status' => 'required|in:dipinjam,dikembalikan,terlambat',
        ]);

        $loan->update([
            'tanggal_kembali' => $validated['tanggal_kembali'],
            'status' => $validated['status'],
        ]);

        return redirect()->route('loans.index')
            ->with('success', 'Data peminjaman berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $loan = Loan::findOrFail($id);

        DB::transaction(function () use ($loan) {
            $loan->loanItems()->delete();
            $loan->delete();
        });

        return redirect()->route('loans.index')
            ->with('success', 'Data peminjaman berhasil dihapus.');
    }

    public function kembalikan(string $id)
    {
        $loan = Loan::findOrFail($id);

        $loan->update([
            'status' => 'dikembalikan',
            'tanggal_dikembalikan' => now()->toDateString(),
        ]);

        return redirect()->route('loans.index')
            ->with('success', 'Buku berhasil dikembalikan.');
    }


    public function report(Request $request)
    {
        $body = [
            'data' => [],
            'meta' => null,
        ];

        try {
            $response = Http::get(
                config('services.internal_api.base_url') . '/api/loans',
                [
                    'page' => $request->query('page', 1),
                ]
            );

            if ($response->successful()) {
                $body = $response->json();
            }
        } catch (ConnectionException $e) {
            // Gunakan data kosong jika API tidak dapat dihubungi.
        }

        return view('loans.report', [
            'loans' => $body['data'] ?? [],
            'meta' => $body['meta'] ?? null,
        ]);
    }

}
