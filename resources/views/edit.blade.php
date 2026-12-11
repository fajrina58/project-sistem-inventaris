@extends('layouts.app')

@section('title', 'Edit Buku - Kala & Kata')

@section('styles')
    .form-card {
        background: var(--card-bg);
        padding: 40px;
        border-radius: 16px;
        border: 1px solid var(--border-color);
        width: 100%;
        max-width: 550px;
        margin: auto;
        box-shadow: 0 6px 20px rgba(45, 59, 50, 0.04);
    }
    h2 { font-family: 'Playfair Display', serif; color: var(--primary); font-size: 28px; margin-top: 0; margin-bottom: 25px; }
    .form-group { margin-bottom: 20px; }
    label { display: block; font-weight: 600; font-size: 12px; text-transform: uppercase; letter-spacing: 1px; color: var(--primary); margin-bottom: 8px; }
    input, select { width: 100%; padding: 12px 16px; border-radius: 10px; border: 1px solid var(--border-color); font-size: 14px; background: #faf8f5; font-family: inherit; }
    input:focus, select:focus { outline: none; border-color: var(--primary); background: #ffffff; }
    .btn-submit { background-color: var(--primary); color: white; border: none; padding: 14px; border-radius: 10px; font-weight: 600; font-size: 14px; cursor: pointer; width: 100%; margin-top: 10px; transition: 0.2s; }
    .btn-submit:hover { background-color: var(--primary-hover); }
    .btn-back { display: block; text-align: center; margin-top: 20px; color: var(--accent); text-decoration: none; font-weight: 600; font-size: 13px; }
@endsection

@section('content')
    <div class="form-card">
        <h2>Edit Data Buku</h2>
        <form action="{{ route('buku.update', $book->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Judul Buku</label>
                <input type="text" name="judul" value="{{ old('judul', $book->judul) }}">
                @error('judul') <div class="error-text">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Penulis</label>
                <input type="text" name="penulis" value="{{ old('penulis', $book->penulis) }}">
                @error('penulis') <div class="error-text">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Penerbit</label>
                <input type="text" name="penerbit" value="{{ old('penerbit', $book->penerbit) }}">
                @error('penerbit') <div class="error-text">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Kategori</label>
                <select name="category_id">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $book->category_id) == $cat->id ? 'selected' : '' }}>
                            {{ $cat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
                @error('category_id') <div class="error-text">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Harga (Rp)</label>
                <input type="number" name="harga" min="0" value="{{ old('harga', $book->harga) }}">
                @error('harga') <div class="error-text">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Stok Tersedia</label>
                <input type="number" name="stok" min="0" value="{{ old('stok', $book->stok) }}">
                @error('stok') <div class="error-text">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn-submit">Simpan Perubahan</button>
        </form>
        <a href="{{ route('books.index') }}" class="btn-back">← Batal dan Kembali</a>
    </div>
@endsection
