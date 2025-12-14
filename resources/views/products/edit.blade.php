@extends('layouts.admin')

@section('content')
    <h1 class="mb-3">Edit Produk</h1>
    <hr class="w-15 my-5">
    <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data"
        class="bg-white p-6 rounded-lg shadow-md">
        @csrf
        @method('PUT')

        <div class="form-group mb-4">
            <label for="category_id" class="label-input">Kategori</label>
            <select class="input-box" name="category_id" id="category_id">
                <option value="">-- Pilih Kategori --</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
                @error('category_id')
                    <div class="error-message block mt-2">
                        {{ $message }}
                    </div>
                @enderror
            </select>
        </div>

        <div class="form-group mb-4">
            <label for="name" class="label-input">Nama</label>
            <input type="text" name="name" id="name" class="input-box" value="{{ old('name', $product->name) }}"
                required>
            @error('name')
                <div class="error-message block mt-2">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="form-group mb-4">
            <label for="description" class="label-input">Deskripsi</label>
            <textarea name="description" id="description" rows="4" class="input-box" required>{{ old('description', $product->description) }}</textarea>
            @error('description')
                <div class="error-message block mt-2">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="form-group mb-4">
            <label for="price" class="label-input">Harga</label>
            <input type="number" name="price" id="price" min="1000" class="input-box"
                value="{{ old('price', $product->price) }}" required></input>
            @error('price')
                <div class="error-message block mt-2">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="form-group mb-4">
            <label for="stock" class="label-input">Stok</label>
            <input type="number" name="stock" id="stock" min="0" class="input-box"
                value="{{ old('stock', $product->stock) }}" required></input>
            @error('stock')
                <div class="error-message block mt-2">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="form-group mb-4">
            <label for="image" class="label-input">Gambar</label>
            <input type="file" accept="image/*" name="image" id="image" class="input-box"
                value="{{ old('image', $product->image) }}"></input>
            <p class="my-2 text-sm text-slate-500">Gambar Sebelumnya</p>
            @if ($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                    class="max-h-32 object-cover mb-4">
            @else
                <p class="text-sm text-red-500 italic">Tidak ada gambar</p>
            @endif
            @error('image')
                <div class="error-message block mt-2">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="btn-group">
            <a href="{{ route('products.index') }}" class="btn btn-primary-outline mr-2">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
    </form>
@endsection
