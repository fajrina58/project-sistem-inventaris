<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\StockMovement;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Menampilkan daftar buku dengan pencarian, filter kategori, sorting, pagination, dan statistik.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $categoryId = $request->input('category_id');
        $sort = $request->input('sort', 'terbaru');

        $sortMap = [
            'terbaru' => ['created_at', 'desc'],
            'judul_asc' => ['judul', 'asc'],
            'harga_asc' => ['harga', 'asc'],
            'harga_desc' => ['harga', 'desc'],
            'stok_asc' => ['stok', 'asc'],
        ];
        [$sortColumn, $sortDirection] = $sortMap[$sort] ?? $sortMap['terbaru'];

        $books = Book::with('category')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('judul', 'like', "%{$search}%")
                        ->orWhere('penulis', 'like', "%{$search}%");
                });
            })
            ->when($categoryId, function ($query, $categoryId) {
                $query->where('category_id', $categoryId);
            })
            ->orderBy($sortColumn, $sortDirection)
            ->paginate(5)
            ->withQueryString();

        $categories = Category::orderBy('nama_kategori')->get();
        $totalBuku = Book::count();
        $totalStok = Book::sum('stok');
        $stokMenipis = Book::where('stok', '<=', 5)->count();
        $totalMasuk = StockMovement::where('type', 'IN')->sum('quantity');
        $totalKeluar = StockMovement::where('type', 'OUT')->sum('quantity');

        return view('welcome', compact(
            'books',
            'categories',
            'totalBuku',
            'totalStok',
            'stokMenipis',
            'totalMasuk',
            'totalKeluar'
        ));
    }

    /**
     * Menampilkan formulir tambah buku.
     */
    public function create()
    {
        $categories = Category::orderBy('nama_kategori')->get();

        return view('create', compact('categories'));
    }

    /**
     * Menyimpan buku baru ke database.
     */
    public function store(Request $request)
    {
        $validated = $this->validateBook($request);
        Book::create($validated);

        return redirect()->route('books.index')
            ->with('success', 'Buku berhasil ditambahkan ke rak inventaris.');
    }

    /**
     * Menampilkan detail/edit buku.
     */
    public function show($id)
    {
        return redirect()->route('buku.edit', $id);
    }

    /**
     * Menampilkan halaman edit buku berdasarkan ID.
     */
    public function edit($id)
    {
        $book = Book::findOrFail($id);
        $categories = Category::orderBy('nama_kategori')->get();

        return view('edit', compact('book', 'categories'));
    }

    /**
     * Menyimpan perubahan data buku.
     */
    public function update(Request $request, $id)
    {
        $validated = $this->validateBook($request);
        $book = Book::findOrFail($id);
        $book->update($validated);

        return redirect()->route('books.index')
            ->with('success', 'Data buku berhasil diperbarui.');
    }

    /**
     * Menghapus data buku (ditolak jika sudah memiliki histori stok).
     */
    public function destroy($id)
    {
        $book = Book::findOrFail($id);

        if ($book->stockMovements()->exists()) {
            return redirect()->route('books.index')
                ->with('error', 'Buku tidak dapat dihapus karena sudah memiliki histori transaksi stok.');
        }

        $book->delete();

        return redirect()->route('books.index')
            ->with('success', 'Buku berhasil dihapus dari inventaris.');
    }

    /**
     * Validasi input data buku untuk store dan update.
     */
    private function validateBook(Request $request): array
    {
        return $request->validate([
            'judul'       => ['required', 'string', 'max:255'],
            'penulis'     => ['required', 'string', 'max:255'],
            'penerbit'    => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'harga'       => ['required', 'numeric', 'min:0'],
            'stok'        => ['required', 'integer', 'min:0'],
        ], [
            'required' => 'Kolom ini wajib diisi!',
            'exists'   => 'Kategori tidak valid!',
            'numeric'  => 'Harus berupa angka!',
            'integer'  => 'Harus berupa angka bulat!',
            'min'      => 'Nilai tidak boleh negatif!',
        ]);
    }
}
