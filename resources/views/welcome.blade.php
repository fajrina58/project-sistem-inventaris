@extends('layouts.app')

@section('title', 'Kala & Kata — Manajemen Inventaris')

@section('styles')
    .header-wrap { display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 28px; border-bottom: 2px solid var(--border-color); padding-bottom: 18px; }
    .brand-title h1 { font-family: 'Playfair Display', serif; color: var(--primary); font-size: 36px; margin: 0 0 6px 0; }
    .brand-title p { margin: 0; color: var(--accent); font-weight: 600; font-size: 13px; letter-spacing: 1.5px; text-transform: uppercase; }
    .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 18px; margin-bottom: 30px; }
    .stat-card { background: var(--card-bg); padding: 22px; border-radius: 16px; border: 1px solid var(--border-color); position: relative; }
    .stat-card::after { content: ''; position: absolute; top: 0; left: 0; width: 4px; height: 100%; background-color: var(--accent); border-radius: 16px 0 0 16px; }
    .stat-card span { font-size: 11px; font-weight: 700; text-transform: uppercase; color: var(--text-muted); }
    .stat-card h2 { font-size: 30px; font-weight: 700; color: var(--primary); margin: 10px 0 0 0; font-family: 'Playfair Display', serif; }
    .main-panel { background: var(--card-bg); border-radius: 16px; border: 1px solid var(--border-color); overflow: hidden; }
    .toolbar { padding: 20px 26px; display: flex; flex-wrap: wrap; gap: 12px; justify-content: space-between; align-items: center; background: #faf8f5; border-bottom: 1px solid var(--border-color); }
    .filter-form { display: flex; flex-wrap: wrap; gap: 10px; align-items: center; }
    .filter-input, .filter-select { padding: 10px 14px; border-radius: 10px; border: 1px solid var(--border-color); font-family: inherit; font-size: 13px; background: white; color: var(--text-main); }
    .filter-input { min-width: 200px; }
    .btn-primary { background-color: var(--primary); color: white; padding: 11px 20px; border-radius: 10px; text-decoration: none; font-weight: 600; font-size: 13px; border: none; cursor: pointer; display: inline-block; }
    .btn-primary:hover { background-color: var(--primary-hover); }
    .btn-reset { background-color: #f4f1ea; color: var(--primary); padding: 10px 14px; border-radius: 10px; text-decoration: none; font-weight: 600; font-size: 13px; }
    table { width: 100%; border-collapse: collapse; text-align: left; }
    th { background-color: #f3efe6; color: var(--primary); font-size: 11px; font-weight: 700; text-transform: uppercase; padding: 16px 24px; border-bottom: 1px solid var(--border-color); }
    td { padding: 16px 24px; border-bottom: 1px solid var(--border-color); font-size: 14px; }
    .badge-category { background-color: var(--accent-light); color: var(--accent); padding: 6px 14px; border-radius: 30px; font-size: 12px; font-weight: 600; }
    .badge-low { color: var(--danger); font-weight: 700; }
    .btn-edit { background-color: #f4f1ea; color: var(--primary); padding: 6px 14px; border-radius: 6px; font-size: 13px; font-weight: 600; text-decoration: none; margin-right: 8px; }
    .btn-delete { background-color: #fdf2f2; color: var(--danger); border: none; padding: 6px 14px; border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer; }
    .pagination-wrap { padding: 18px 24px; display: flex; justify-content: space-between; align-items: center; background: #faf8f5; font-size: 13px; color: var(--text-muted); }
    .pagination-links { display: flex; gap: 6px; align-items: center; }
    .page-btn { padding: 7px 12px; border-radius: 8px; border: 1px solid var(--border-color); background: white; color: var(--primary); text-decoration: none; font-weight: 600; font-size: 13px; }
    .page-btn.active { background: var(--primary); color: white; border-color: var(--primary); }
    .page-btn.disabled { opacity: 0.45; pointer-events: none; }
    .modal-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(45, 59, 50, 0.7); backdrop-filter: blur(5px); align-items: center; justify-content: center; z-index: 1000; }
    .modal-box { background: var(--card-bg); padding: 35px; border-radius: 20px; max-width: 380px; width: 90%; text-align: center; box-shadow: 0 10px 40px rgba(0,0,0,0.2); }
    .modal-icon { font-size: 48px; margin-bottom: 15px; }
    .modal-box h3 { font-family: 'Playfair Display', serif; color: var(--primary); font-size: 26px; margin: 0 0 10px 0; }
    .modal-box p { color: var(--text-muted); font-size: 14px; margin-bottom: 25px; line-height: 1.6; }
    .modal-actions { display: flex; gap: 12px; justify-content: center; }
    .btn-cancel { background: #f4f1ea; color: var(--primary); border: none; padding: 12px 24px; border-radius: 10px; font-weight: 600; cursor: pointer; }
    .btn-confirm { background: var(--danger); color: white; border: none; padding: 12px 24px; border-radius: 10px; font-weight: 600; cursor: pointer; }
    .btn-confirm:hover { background: var(--danger-hover); }
@endsection

@section('content')
    <div class="header-wrap">
        <div class="brand-title">
            <h1>Kala & Kata</h1>
            <p>Sistem Inventaris Koleksi Buku</p>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card"><span>Total Koleksi 📚</span><h2>{{ $totalBuku }}</h2></div>
        <div class="stat-card"><span>Akumulasi Stok 📦</span><h2>{{ $totalStok }}</h2></div>
        <div class="stat-card"><span>Stok Menipis ⚠️</span><h2 style="color: {{ $stokMenipis > 0 ? 'var(--danger)' : 'var(--primary)' }}">{{ $stokMenipis }}</h2></div>
        <div class="stat-card"><span>Barang Masuk 📥</span><h2>{{ $totalMasuk }}</h2></div>
        <div class="stat-card"><span>Barang Keluar 📤</span><h2>{{ $totalKeluar }}</h2></div>
    </div>

    <div class="main-panel">
        <div class="toolbar">
            <form action="{{ route('books.index') }}" method="GET" class="filter-form">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul atau penulis..." class="filter-input">
                <select name="category_id" class="filter-select">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->nama_kategori }}
                        </option>
                    @endforeach
                </select>
                <select name="sort" class="filter-select">
                    <option value="terbaru" {{ request('sort', 'terbaru') === 'terbaru' ? 'selected' : '' }}>Urut: Terbaru</option>
                    <option value="judul_asc" {{ request('sort') === 'judul_asc' ? 'selected' : '' }}>Judul (A-Z)</option>
                    <option value="harga_asc" {{ request('sort') === 'harga_asc' ? 'selected' : '' }}>Harga Termurah</option>
                    <option value="harga_desc" {{ request('sort') === 'harga_desc' ? 'selected' : '' }}>Harga Termahal</option>
                    <option value="stok_asc" {{ request('sort') === 'stok_asc' ? 'selected' : '' }}>Stok Terdikit</option>
                </select>
                <button type="submit" class="btn-primary">Terapkan</button>
                @if(request()->hasAny(['search', 'category_id', 'sort']))
                    <a href="{{ route('books.index') }}" class="btn-reset">Reset</a>
                @endif
            </form>

            @if(auth()->user()->isAdmin())
                <a href="{{ route('buku.create') }}" class="btn-primary">+ Tambah Buku Baru</a>
            @else
                <a href="{{ route('stock.index') }}" class="btn-primary">📦 Catat Transaksi Stok</a>
            @endif
        </div>

        <table>
            <thead>
                <tr>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    @if(auth()->user()->isAdmin())
                        <th>Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse ($books as $book)
                <tr>
                    <td style="font-weight:600; color:var(--primary);">{{ $book->judul }}</td>
                    <td>{{ $book->penulis }}</td>
                    <td>
                        <span class="badge-category">{{ $book->category ? $book->category->nama_kategori : 'Belum Ada Kategori' }}</span>
                    </td>
                    <td>Rp {{ number_format($book->harga, 0, ',', '.') }}</td>
                    <td class="{{ $book->stok <= 5 ? 'badge-low' : '' }}">{{ $book->stok }} pcs</td>
                    @if(auth()->user()->isAdmin())
                    <td>
                        <a href="{{ route('buku.edit', $book->id) }}" class="btn-edit">Edit</a>
                        <button type="button" class="btn-delete" onclick="openModal({{ $book->id }})">Hapus</button>
                    </td>
                    @endif
                </tr>
                @empty
                <tr>
                    <td colspan="{{ auth()->user()->isAdmin() ? 6 : 5 }}" style="text-align: center; color: var(--text-muted); padding: 36px;">
                        Belum ada buku yang sesuai dengan pencarian atau filter.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        @if($books->hasPages())
        <div class="pagination-wrap">
            <span>Menampilkan {{ $books->firstItem() }}–{{ $books->lastItem() }} dari {{ $books->total() }} buku</span>
            <div class="pagination-links">
                <a href="{{ $books->previousPageUrl() ?? '#' }}" class="page-btn {{ $books->onFirstPage() ? 'disabled' : '' }}">← Sebelumnya</a>
                @foreach(range(1, $books->lastPage()) as $page)
                    <a href="{{ $books->url($page) }}" class="page-btn {{ $page == $books->currentPage() ? 'active' : '' }}">{{ $page }}</a>
                @endforeach
                <a href="{{ $books->nextPageUrl() ?? '#' }}" class="page-btn {{ !$books->hasMorePages() ? 'disabled' : '' }}">Berikutnya →</a>
            </div>
        </div>
        @endif
    </div>

    <div id="deleteModal" class="modal-overlay">
        <div class="modal-box">
            <div class="modal-icon">🥀</div>
            <h3>Hapus Buku?</h3>
            <p>Apakah kamu yakin ingin menghapus buku ini dari rak inventaris? Tindakan ini tidak dapat dibatalkan.</p>
            <div class="modal-actions">
                <button type="button" class="btn-cancel" onclick="closeModal()">Batal</button>
                <form id="deleteForm" method="POST" style="margin: 0;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-confirm">Ya, Hapus</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openModal(id) {
            document.getElementById('deleteModal').style.display = 'flex';
            document.getElementById('deleteForm').action = '/buku/' + id;
        }
        function closeModal() {
            document.getElementById('deleteModal').style.display = 'none';
        }
    </script>
@endsection
