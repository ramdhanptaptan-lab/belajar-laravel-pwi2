@extends('layouts.master')

@section('content')
<h1>Edit Produk</h1>
<hr>

<form action="/product/{{ $product->id_product }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Nama Produk</label>
        <input type="text" name="name_product" class="form-control"
               value="{{ old('name_product', $product->name_product) }}">
        @error('name_product') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Stok</label>
        <input type="number" name="stock_product" class="form-control"
               value="{{ old('stock_product', $product->stock_product) }}">
        @error('stock_product') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Harga</label>
        <input type="number" name="price_product" class="form-control"
               value="{{ old('price_product', $product->price_product) }}">
        @error('price_product') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Deskripsi</label>
        <textarea name="desc_product" class="form-control">{{ old('desc_product', $product->desc_product) }}</textarea>
        @error('desc_product') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Kategori</label>
        <select name="id_category" class="form-select">
            <option value="1" @selected(old('id_category', $product->id_category) == 1)>Makanan US</option>
            <option value="2" @selected(old('id_category', $product->id_category) == 2)>Makanan Asia</option>
            <option value="3" @selected(old('id_category', $product->id_category) == 3)>Makanan Ringan</option>
        </select>
    </div>

    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="/product" class="btn btn-secondary">Batal</a>
</form>
@endsection