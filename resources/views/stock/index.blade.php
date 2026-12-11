@extends('layouts.app')

@section('title', 'Transaksi Stok — Kala & Kata')

@section('styles')
    .grid-2 { display: grid; grid-template-columns: 360px 1fr; gap: 24px; align-items: start; }
    @media (max-width: 860px) { .grid-2 { grid-template-columns: 1fr; } }
    .panel { background: var(--card-bg); border-radius: 16px; border: 1px solid var(--border-color); padding: 26px; }
    .panel h2 { font-family: 'Playfair Display', serif; color: var(--primary); font-size: 24px; margin: 0 0 20px; }
    .form-group { margin-bottom: 16px; }
    label { display: block; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; color: var(--text-muted); margin-bottom: 7px; }
    input, select { width: 100%; padding: 11px 14px; border-radius: 8px; border: 1px solid var(--border-color); background: #faf8f5; font-family: inherit; font-size: 13px; }
    .btn-submit { width: 100%; background: var(--primary); color: white; border: none; padding: 13px; border-radius: 10px; font-weight: 600; font-size: 14px; cursor: pointer; margin-top: 6px; }
    .btn-submit:hover { background: var(--primary-hover); }
    .summary-row { display: flex; gap: 14px; margin-bottom: 20px; }
    .summary-pill { flex: 1; background: #faf8f5; border: 1px solid var(--border-color); border-radius: 12px; padding: 14px 18px; }
    .summary-pill span { font-size: 11px; font-weight: 700; text-transform: uppercase; color: var(--text-muted); }
    .summary-pill strong { display: block; font-size: 24px; color: var(--primary); margin-top: 4px; font-family: 'Playfair Display', serif; }
    table { width: 100%; border-collapse: collapse; text-align: left; }
    th { background: #f3efe6; color: var(--primary); font-size: 11px; font-weight: 700; text-transform: uppercase; padding: 14px 16px; border-bottom: 1px solid var(--border-color); }
    td { padding: 14px 16px; border-bottom: 1px solid var(--border-color); font-size: 13px; }
    .badge-in { background: #edf7f1; color: #1f5c3a; padding: 4px 10px; border-radius: 20px; font-weight: 700; font-size: 11px; }
    .badge-out { background: #fdf2f2; color: var(--danger); padding: 4px 10px; border-radius: 20px; font-weight: 700; font-size: 11px; }
@endsection

@section('content')
    <div class="grid-2">
        <div class="panel">
            <h2>Catat Pergerakan Stok</h2>
            <form action="{{ route('stock.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label>Pilih Buku</label>
                    <select name="book_id">
                        <option value="">-- Pilih Buku --</option>
                        @foreach($books as $book)
                            <option value="{{ $book->id }}" {{ old('book_id') == $book->id ? 'selected' : '' }}>
                                {{ $book->judul }} (Stok: {{ $book->stok }})
                            </option>
                        @endforeach
                    </select>
                    @error('book_id') <div class="error-text">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label>Jenis Transaksi</label>
                    <select name="type">
                        <option value="IN" {{ old('type') === 'IN' ? 'selected' : '' }}>📥 Barang Masuk (IN)</option>
                        <option value="OUT" {{ old('type') === 'OUT' ? 'selected' : '' }}>📤 Barang Keluar (OUT)</option>
                    </select>
                    @error('type') <div class="error-text">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label>Jumlah</label>
                    <input type="number" name="quantity" min="1" value="{{ old('quantity', 1) }}">
                    @error('quantity') <div class="error-text">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label>Catatan (Opsional)</label>
                    <input type="text" name="notes" value="{{ old('notes') }}" placeholder="Contoh: Restock supplier / Terjual">
                    @error('notes') <div class="error-text">{{ $message }}</div> @enderror
                </div>

                <button type="submit" class="btn-submit">Simpan Transaksi</button>
            </form>
        </div>

        <div class="panel">
            <h2>Riwayat Transaksi Stok</h2>

            <div class="summary-row">
                <div class="summary-pill">
                    <span>Total Barang Masuk</span>
                    <strong>{{ $totalMasuk }} pcs</strong>
                </div>
                <div class="summary-pill">
                    <span>Total Barang Keluar</span>
                    <strong>{{ $totalKeluar }} pcs</strong>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Buku</th>
                        <th>Jenis</th>
                        <th>Jumlah</th>
                        <th>Catatan</th>
                        <th>Petugas</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($movements as $movement)
                    <tr>
                        <td>{{ $movement->created_at->format('d/m/Y H:i') }}</td>
                        <td style="font-weight: 600;">{{ $movement->book?->judul ?? '-' }}</td>
                        <td>
                            <span class="{{ $movement->type === 'IN' ? 'badge-in' : 'badge-out' }}">
                                {{ $movement->type === 'IN' ? 'MASUK' : 'KELUAR' }}
                            </span>
                        </td>
                        <td>{{ $movement->quantity }} pcs</td>
                        <td>{{ $movement->notes ?? '-' }}</td>
                        <td>{{ $movement->user?->name ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align: center; color: var(--text-muted); padding: 28px;">
                            Belum ada histori transaksi barang masuk atau keluar.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
