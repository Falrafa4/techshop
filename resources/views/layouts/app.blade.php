<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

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
    <nav class="navbar fixed w-full flex justify-between items-center bg-primary text-white px-20 py-6">
        <a href="#" class="text-2xl font-bold">
            TechShop
        </a>
        <ul class="flex gap-10">
            <li>
                <a href="{{ route('home') }}"
                    class="relative block py-1
                            after:content-['']
                            after:absolute after:left-0 after:bottom-0
                            after:h-0.5 after:w-0
                            after:bg-white
                            after:transition-all after:duration-300
                            hover:after:w-full">
                    Home
                </a>
            </li>
            @auth
                <li>
                    <a href="{{ route('products.index') }}"
                        class="relative block py-1
                                after:content-['']
                                after:absolute after:left-0 after:bottom-0
                                after:h-0.5 after:w-0
                                after:bg-white
                                after:transition-all after:duration-300
                                hover:after:w-full">
                        Products
                    </a>
                </li>
                <li>
                    <a href="{{ route('categories.index') }}"
                        class="relative block py-1
                                after:content-['']
                                after:absolute after:left-0 after:bottom-0
                                after:h-0.5 after:w-0
                                after:bg-white
                                after:transition-all after:duration-300
                                hover:after:w-full">
                        Category
                    </a>
                </li>
            @else
                <li><a href="{{ route('login') }}"
                        class="relative block py-1
                                after:content-['']
                                after:absolute after:left-0 after:bottom-0
                                after:h-0.5 after:w-0
                                after:bg-white
                                after:transition-all after:duration-300
                                hover:after:w-full">
                        Login
                    </a>
                </li>
            @endauth
        </ul>
    </nav>

    <main class="container mx-auto px-20 pt-28 pb-10">
        @yield('content')
    </main>

    <footer class="my-8 text-center text-gray-500">
        &copy; 2025 TechShop. All rights reserved.
    </footer>
</body>

</html>
