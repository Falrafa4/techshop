@extends('layouts.app')

@section('content')
<form method="POST" action="{{ route('login.submit') }}" class="mt-10 bg-white p-6 rounded-lg shadow-md max-w-md mx-auto">
    @csrf
    <h2 class="mb-6">Selamat Datang</h2>
    <div class="form-group mb-4">
        <label for="email" class="block mb-3">Email</label>
        <input type="email" id="email" name="email" class="input-box" required>
    </div>
    <div class="form-group mb-4">
        <label for="password" class="block mb-3">Password</label>
        <input type="password" id="password" name="password" class="input-box" required>
    </div>
    <div class="form-group mb-4">
        <label for="remember" class="mb-3 flex items-center gap-2">
            <input type="checkbox" id="remember" name="remember">
            <span>
                Remember Me
            </span>
        </label>
    </div>
    <button type="submit" class="btn btn-primary">Login</button>
</form>
@endsection