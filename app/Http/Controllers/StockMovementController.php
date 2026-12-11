<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockMovementController extends Controller
{
    /**
     * Menampilkan halaman transaksi barang masuk/keluar dan riwayat pergerakan stok.
     */
    public function index()
    {
        $books = Book::orderBy('judul')->get();
        $movements = StockMovement::with(['book', 'user'])
            ->latest()
            ->paginate(10);

        $totalMasuk = StockMovement::where('type', 'IN')->sum('quantity');
        $totalKeluar = StockMovement::where('type', 'OUT')->sum('quantity');

        return view('stock.index', compact('books', 'movements', 'totalMasuk', 'totalKeluar'));
    }

    /**
     * Mencatat transaksi barang masuk (IN) atau barang keluar (OUT) dalam database transaction.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'book_id'  => ['required', 'exists:books,id'],
            'type'     => ['required', 'in:IN,OUT'],
            'quantity' => ['required', 'integer', 'min:1'],
            'notes'    => ['nullable', 'string', 'max:255'],
        ], [
            'book_id.required'  => 'Pilih buku terlebih dahulu!',
            'book_id.exists'    => 'Buku tidak ditemukan!',
            'type.required'     => 'Pilih jenis transaksi!',
            'type.in'           => 'Jenis transaksi harus Barang Masuk atau Barang Keluar!',
            'quantity.required' => 'Jumlah wajib diisi!',
            'quantity.integer'  => 'Jumlah harus berupa angka bulat!',
            'quantity.min'      => 'Jumlah minimal adalah 1!',
        ]);

        DB::transaction(function () use ($validated) {
            $book = Book::lockForUpdate()->findOrFail($validated['book_id']);

            if ($validated['type'] === 'OUT' && $validated['quantity'] > $book->stok) {
                throw ValidationException::withMessages([
                    'quantity' => "Stok tidak mencukupi! Stok '{$book->judul}' saat ini hanya {$book->stok} pcs.",
                ]);
            }

            if ($validated['type'] === 'IN') {
                $book->increment('stok', $validated['quantity']);
            } else {
                $book->decrement('stok', $validated['quantity']);
            }

            StockMovement::create([
                'book_id'  => $book->id,
                'user_id'  => Auth::id(),
                'type'     => $validated['type'],
                'quantity' => $validated['quantity'],
                'notes'    => $validated['notes'] ?? null,
            ]);
        });

        $label = $validated['type'] === 'IN' ? 'Barang masuk' : 'Barang keluar';

        return redirect()->route('stock.index')
            ->with('success', "{$label} berhasil dicatat dan stok diperbarui.");
    }
}
