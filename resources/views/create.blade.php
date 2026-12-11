@extends('layouts.app')

@section('title', 'Tambah Buku - Kala & Kata')

@section('styles')
    .form-card {
        max-width: 600px;
        margin: auto;
        background: #ffffff;
        padding: 40px;
        border-radius: 16px;
        box-shadow: 0 8px 30px rgba(74, 93, 78, 0.04);
        border: 1px solid var(--border-color);
    }
    h2 {
        font-family: 'Playfair Display', serif;
        color: var(--primary);
        font-size: 28px;
        margin-top: 0;
        margin-bottom: 30px;
    }
    .form-group { margin-bottom: 20px; }
    label {
        display: block;
        font-weight: 600;
        font-size: 12px;
        color: var(--text-muted);
        margin-bottom: 8px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    input, select {
        width: 100%;
        padding: 13px 16px;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        font-family: inherit;
        font-size: 14px;
        background-color: #faf8f5;
    }
    input:focus, select:focus {
        outline: none;
        border-color: var(--primary);
        background-color: #ffffff;
    }
    .btn-submit {
        background-color: var(--primary);
        color: #ffffff;
        padding: 15px 24px;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        width: 100%;
        cursor: pointer;
        font-size: 15px;
        margin-top: 10px;
    }
    .btn-submit:hover { background-color: var(--primary-hover); }
    .btn-back {
        display: block;
        text-align: center;
        margin-top: 24px;
        color: var(--accent);
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
    }
    .row { display: flex; gap: 15px; }
    .row .form-group { flex: 1; }
@endsection

@section('content')
    <div class="form-card">
        <h2>✨ Tambah Arsip Buku</h2>

        <form action="{{ route('buku.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Judul Buku</label>
                <input type="text" name="judul" value="{{ old('judul') }}" placeholder="Contoh: Laut Bercerita">
                @error('judul') <div class="error-text">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Penulis</label>
                <input type="text" name="penulis" value="{{ old('penulis') }}" placeholder="Contoh: Leila S. Chudori">
                @error('penulis') <div class="error-text">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Penerbit</label>
                <input type="text" name="penerbit" value="{{ old('penerbit') }}" placeholder="Contoh: Kepustakaan Populer Gramedia">
                @error('penerbit') <div class="error-text">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Kategori</label>
                <select name="category_id">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->nama_kategori }}
                        </option>
                    @endforeach
                </select>
                @error('category_id') <div class="error-text">{{ $message }}</div> @enderror
            </div>

            <div class="row">
                <div class="form-group">
                    <label>Harga (Rp)</label>
                    <input type="number" name="harga" min="0" value="{{ old('harga') }}" placeholder="Contoh: 115000">
                    @error('harga') <div class="error-text">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label>Stok</label>
                    <input type="number" name="stok" min="0" value="{{ old('stok') }}" placeholder="Contoh: 10">
                    @error('stok') <div class="error-text">{{ $message }}</div> @enderror
                </div>
            </div>

            <button type="submit" class="btn-submit">Simpan ke Rak Buku</button>
        </form>

        <a href="{{ route('books.index') }}" class="btn-back">← Kembali ke Halaman Utama</a>
    </div>
@endsection
