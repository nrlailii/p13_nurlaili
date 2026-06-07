@extends('layouts.app')

@section('content')
<div class="card">
    <h2>Kategori: {{ $category->name }}</h2>
    <p style="color:#4b5563;">{{ $category->description ?: 'Tidak ada deskripsi kategori.' }}</p>
</div>

<div class="card" style="margin-top:24px;">
    <h3>Produk di kategori ini</h3>
    <div class="grid grid-3" style="margin-top:16px;">
        @forelse($category->products as $product)
            <article class="card" style="padding: 18px;">
                <div style="display:flex; justify-content:space-between; gap:12px; align-items:flex-start;">
                    <div>
                        <h3 style="margin:.75rem 0 0; font-size:1.1rem;">{{ $product->name }}</h3>
                    </div>
                    <span style="font-weight:700; color:#15803d;">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                </div>
                <p style="color:#4b5563; margin:14px 0;">{{ \Illuminate\\Support\\Str::limit($product->description, 120, '...') }}</p>
                <p style="margin:0 0 12px; color:#6b7280;">Stok: {{ $product->stock }}</p>
                <a class="btn btn-primary" href="{{ route('products.show', $product) }}">Lihat detail</a>
            </article>
        @empty
            <p>Tidak ada produk di kategori ini.</p>
        @endforelse
    </div>
</div>
@endsection
