@extends('layouts.app')

@section('content')
<div class="card">
    <h2>Tambah Produk Baru</h2>
    <form method="POST" action="{{ route('admin.products.store') }}" style="margin-top:20px; display:grid; gap:16px;">
        @csrf
        <label class="label">Nama Produk</label>
        <input class="input" type="text" name="name" value="{{ old('name') }}" required>

        <label class="label">Kategori</label>
        <select class="select" name="category_id" required>
            <option value="">Pilih kategori</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>

        <label class="label">Deskripsi</label>
        <textarea class="textarea" rows="4" name="description">{{ old('description') }}</textarea>

        <label class="label">Harga</label>
        <input class="input" type="number" name="price" value="{{ old('price') }}" step="0.01" min="0" required>

        <label class="label">Stok</label>
        <input class="input" type="number" name="stock" value="{{ old('stock', 0) }}" min="0" required>

        <label class="label">Tag</label>
        <div style="display:grid; gap:10px;">
            @foreach($tags as $tag)
                <label style="display:flex; align-items:center; gap:8px;">
                    <input type="checkbox" name="tags[]" value="{{ $tag->id }}" @checked(in_array($tag->id, old('tags', [])))>
                    {{ $tag->name }}
                </label>
            @endforeach
        </div>

        <label style="display:flex; align-items:center; gap:10px;">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', true))>
            Produk aktif
        </label>

        <button class="btn btn-primary" type="submit">Simpan Produk</button>
    </form>
</div>
@endsection
