@extends('layouts.app')

@section('content')
<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap;">
        <div>
            <h2>Admin Produk</h2>
            <p style="color:#4b5563; margin-top:8px;">Kelola produk untuk toko online Anda.</p>
        </div>
        <a class="btn btn-primary" href="{{ route('admin.products.create') }}">Tambah Produk</a>
    </div>
</div>

<div class="card" style="margin-top:24px;">
    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Status</th>
                <th style="width:230px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
                <tr>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->category->name }}</td>
                    <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                    <td>{{ $product->stock }}</td>
                    <td>{{ $product->is_active ? 'Aktif' : 'Tidak aktif' }}</td>
                    <td>
                        <a class="btn btn-secondary" href="{{ route('admin.products.edit', $product) }}">Edit</a>
                        <form method="POST" action="{{ route('admin.products.destroy', $product) }}" style="display:inline-block; margin-left:8px;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-secondary" style="background:#f87171; color:white;">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">Belum ada produk.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
