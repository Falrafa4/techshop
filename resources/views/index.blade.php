@extends('layouts.app')

@section('content')
<h2 class="mb-3">Selamat Datang di <span class="text-primary font-bold">TechShop</span></h2>
<p class="mb-5">Temukan berbagai produk teknologi terbaru dan terbaik di sini.</p>

@include('layouts.alert')

{{-- Search Form --}}
<form action="{{ route('home') }}" method="GET" class="mb-6">
    <input type="text" name="search" placeholder="Cari produk..." value="{{ request('search') }}"
        class="border border-gray-300 rounded-l px-4 py-2 w-64 focus:outline-none focus:ring-2 focus:ring-primary">
    <button type="submit"
        class="bg-primary text-white px-4 py-2 rounded-r hover:bg-hover cursor-pointer">
        Cari
    </button>
</form>

@if (request('search'))
    <h3 class="mb-4">Hasil pencarian untuk: <span class="font-semibold">{{ request('search') }}</span></h3>
@endif

{{-- Products List --}}
<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
    @foreach ($products as $product)
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            @if ($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-48 object-cover">
            @else
                <img src="{{ asset('img/placeholder.jpg') }}" alt="No Image" class="w-full h-48 object-cover">
            @endif
            <div class="card-description p-4 flex flex-col justify-between h-45">
                <div class="card-header">
                    <h4 class="text-lg font-semibold mb-2">{{ $product->name }}</h4>
                    <p class="text-gray-600 mb-4">{{ Str::limit($product->description, 60) }}</p>
                </div>
                <div class="card-price flex justify-between items-center">
                    <span class="text-primary font-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                    <a href="{{ route('products.showPublic', $product->id) }}"
                        class="btn btn-primary px-3 py-1 text-sm">
                        Lihat Detail
                    </a>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection