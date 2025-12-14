@extends('layouts.admin')

@section('content')
    <h1 class="mb-3">Tambah Kategori</h1>
    <hr class="w-15 my-5">
    <form action="{{ route('categories.store') }}" method="POST" class="bg-white p-6 rounded-lg shadow-md">
        @csrf
        <div class="mb-4">
            <label for="name" class="label-input">Nama</label>
            <input type="text" name="name" id="name" class="input-box" required>
            @error('name')
                <div class="error-message block mt-2">
                    {{ $message }}
                </div>
            @enderror
        </div>
        <div class="mb-4">
            <label for="description" class="label-input">Deskripsi</label>
            <textarea name="description" id="description" rows="4" class="input-box" required></textarea>
            @error('description')
                <div class="error-message block mt-2">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="btn-group">
            <a href="{{ route('categories.index') }}" class="btn btn-primary-outline mr-2">Batal</a>
            <button type="submit" class="btn btn-primary">Tambahkan</button>
        </div>
    </form>
@endsection
