@extends('layouts.app')

@section('content')
    <h1 class="mb-3">Detail Produk</h1>
    <hr class="w-15 my-5">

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
            <p class="bg-slate-100 text-sm px-2 py-1 rounded w-fit">{{ $product->category->name }}</p>
            <p class="card-text">{{ $product->description }}</p>
            <p>Stok : {{ $product->stock }}</p>
            <p class="text-primary font-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
        </div>
    </div>
    <a href="{{ route('home') }}" class="btn btn-primary-outline mr-2">Kembali</a>
@endsection
