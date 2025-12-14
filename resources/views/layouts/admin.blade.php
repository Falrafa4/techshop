<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>TechShop</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
    @vite('resources/css/app.css')
</head>

<body>
    {{-- sidebar --}}
    <div class="flex">
        <div class="sidebar w-64 h-screen bg-primary text-white sticky top-0">
            <div class="mt-5 p-8 text-3xl font-bold border-b border-hover">
                <a href="{{ route('home') }}">
                    TechShop
                </a>
            </div>
            <nav class="mt-4">
                <a href="{{ route('categories.index') }}" class="relative block px-8 py-3 hover:bg-hover">
                    @if (request()->routeIs('categories.*'))
                        <span class="absolute left-0 top-0 h-full w-1 bg-white"></span>
                    @endif
                    Kategori
                </a>
                <a href="{{ route('products.index') }}"
                    class="relative block px-8 py-3 hover:bg-hover">
                    @if (request()->routeIs('products.*'))
                        <span class="absolute left-0 top-0 h-full w-1 bg-white"></span>
                    @endif
                    Produk
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-8 py-3 cursor-pointer hover:bg-hover">
                        Logout
                    </button>
                </form>
            </nav>
        </div>
        <div class="flex-1 p-13 bg-slate-50">
            @yield('content')

            <footer class="mt-8 text-center text-gray-500">
                &copy; 2025 TechShop. All rights reserved.
            </footer>
        </div>
    </div>
</body>

</html>
