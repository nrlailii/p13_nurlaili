@extends('layouts.app')

@section('content')
<div class="grid" style="grid-template-columns: 1fr 320px; gap: 24px;">
    <div>
        <div class="card">
            <h2>{{ $product->name }}</h2>
            <p style="color:#4b5563; margin-top:8px;">Kategori: <strong>{{ $product->category->name }}</strong></p>
            <p style="margin:16px 0; color:#374151;">{{ $product->description ?: 'Deskripsi produk belum tersedia.' }}</p>
            <div style="display:flex; gap:16px; flex-wrap:wrap; align-items:center; margin:16px 0;">
                <span class="badge">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                <span class="badge" style="background:#fde68a; color:#92400e;">Stok: {{ $product->stock }}</span>
                <span class="badge">{{ $product->is_active ? 'Aktif' : 'Tidak Aktif' }}</span>
            </div>
            <div style="display:flex; gap:10px; flex-wrap:wrap;">@foreach($product->tags as $tag)
                <span class="badge">{{ $tag->name }}</span>
            @endforeach</div>
        </div>
    </div>

    <aside>
        <div class="card">
            <h3>Detail Cepat</h3>
            <table>
                <tr><th>Nama</th><td>{{ $product->name }}</td></tr>
                <tr><th>Kategori</th><td>{{ $product->category->name }}</td></tr>
                <tr><th>Harga</th><td>Rp {{ number_format($product->price, 0, ',', '.') }}</td></tr>
                <tr><th>Stok</th><td>{{ $product->stock }}</td></tr>
                <tr><th>Status</th><td>{{ $product->is_active ? 'Aktif' : 'Tidak Aktif' }}</td></tr>
            </table>
            <a class="btn btn-secondary" href="{{ route('products.index') }}" style="margin-top:16px;">Kembali ke daftar</a>
        </div>
    </aside>
</div>
@endsection
