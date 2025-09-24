<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
        integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    @vite(['resources/scss/bootstrap.scss'])
    <link rel="stylesheet" href="{{ asset('css/products.css') }}">
    @stack('styles')
</head>

<body>
    <header>
        <x-top-menu />
        <h3 class="text-center text-2xl font-bold mt-4">
            {{ config('app.name', 'Laravel') }}
        </h3>
    </header>

    <div class="container mt-5">
    
                @if (session('status'))
                    <div class="alert alert-success">
                        {{ session('status') }}
                    </div>
                @endif

                @yield('content')
        
    </div>


    @vite(['resources/js/app.js'])
    @stack('scripts')

</body>

</html>