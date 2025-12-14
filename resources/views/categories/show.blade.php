@extends('layouts.admin')

@section('content')
    <h1 class="mb-3">Detail Kategori</h1>
    <hr class="w-15 my-5">

    @include('layouts.alert')

    <div class="card mb-3 max-w-150 border px-10 py-7 border-slate-200 shadow-sm">
        <div class="card-body flex flex-col gap-3">
            <h3 class="card-title">{{ $category->name }}</h3>
            <p class="card-text">{{ $category->description }}</p>
            <p class="text-sm text-slate-500">
                Dibuat pada: 
                {{ $category->created_at->format('d F Y') }}

                &lpar;{{ $category->created_at->diffForHumans() }}&rpar;
            </p>

            <div class="action flex gap-2">
                <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-edit px-4!">Edit</a>
                <form onsubmit="return confirm('Apakah anda yakin ingin menghapus data kategori ini?');"
                    action="{{ route('categories.destroy', $category->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-delete px-4!">Delete</button>
                </form>
            </div>
        </div>
    </div>
    <a href="{{ route('categories.index') }}" class="btn btn-primary-outline mr-2">Batal</a>
@endsection
