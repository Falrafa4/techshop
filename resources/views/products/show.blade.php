@extends('layouts.admin')

@section('content')
    <h1 class="mb-3">Detail Produk</h1>
    <hr class="w-15 my-5">

    @include('layouts.alert')

    <div class="card flex gap-8 mb-3 max-w-200 border px-10 py-7 border-slate-200 rounded shadow-sm">
        <div class="image shrink-0 flex items-center">
            @if ($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="h-48 object-cover mb-4">
            @else
                <img src="{{ asset('img/placeholder.jpg') }}" alt="No Image" class="h-32 object-cover mb-4">
            @endif
        </div>
        <div class="card-body flex flex-col gap-3">
            <h3 class="card-title">{{ $product->name }}</h3>
            <p class="card-text">{{ $product->description }}</p>
            <p class="text-sm text-slate-500">
                Dibuat pada: 
                {{ $product->created_at->format('d F Y') }}

                &lpar;{{ $product->created_at->diffForHumans() }}&rpar;
            </p>

            <div class="action flex gap-2">
                <a href="{{ route('products.edit', $product->id) }}" class="btn btn-edit px-4!">Edit</a>
                <form onsubmit="return confirm('Apakah anda yakin ingin menghapus data produk ini?');"
                    action="{{ route('products.destroy', $product->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-delete px-4!">Delete</button>
                </form>
            </div>
        </div>
    </div>
    <a href="{{ route('products.index') }}" class="btn btn-primary-outline mr-2">Kembali</a>
@endsection
