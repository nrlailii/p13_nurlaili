@extends('layouts.app')

@section('content')
<div class="card">
    <h2>Edit Produk</h2>
    <form method="POST" action="{{ route('admin.products.update', $product) }}" style="margin-top:20px; display:grid; gap:16px;">
        @csrf
        @method('PUT')

        <label class="label">Nama Produk</label>
        <input class="input" type="text" name="name" value="{{ old('name', $product->name) }}" required>

        <label class="label">Kategori</label>
        <select class="select" name="category_id" required>
            <option value="">Pilih kategori</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>

        <label class="label">Deskripsi</label>
        <textarea class="textarea" rows="4" name="description">{{ old('description', $product->description) }}</textarea>

        <label class="label">Harga</label>
        <input class="input" type="number" name="price" value="{{ old('price', $product->price) }}" step="0.01" min="0" required>

        <label class="label">Stok</label>
        <input class="input" type="number" name="stock" value="{{ old('stock', $product->stock) }}" min="0" required>

        <label class="label">Tag</label>
        <div style="display:grid; gap:10px;">
            @foreach($tags as $tag)
                <label style="display:flex; align-items:center; gap:8px;">
                    <input type="checkbox" name="tags[]" value="{{ $tag->id }}" @checked(in_array($tag->id, old('tags', $product->tags->pluck('id')->toArray())))>
                    {{ $tag->name }}
                </label>
            @endforeach
        </div>

        <label style="display:flex; align-items:center; gap:10px;">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active))>
            Produk aktif
        </label>

        <button class="btn btn-primary" type="submit">Perbarui Produk</button>
    </form>
</div>
@endsection
