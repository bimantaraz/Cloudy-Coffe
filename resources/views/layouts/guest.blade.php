<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=playfair-display:400,700|inter:300,400,500,600,700" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .font-display {
            font-family: 'Playfair Display', serif;
        }

        .font-body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="font-body text-[#6B5437] antialiased bg-[#FFF8F0]">
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
        <div class="mb-6">
            <a href="/" class="flex flex-col items-center group">
                <x-application-logo
                    class="w-20 h-20 fill-current text-[#8B6F47] group-hover:scale-110 transition duration-300" />
                <h1 class="mt-4 text-3xl font-display font-bold text-[#8B6F47]">CLOUDY</h1>
                <p class="text-xs text-[#A0826D]">Premium Coffee</p>
            </a>
        </div>

        <div
            class="w-full sm:max-w-md mt-6 px-8 py-10 bg-white shadow-xl overflow-hidden sm:rounded-3xl border border-[#E8DCC8]">
            {{ $slot }}
        </div>

        <div class="mt-8 text-center text-sm text-[#A0826D]">
            &copy; {{ date('Y') }} Cloudy Coffee. All rights reserved.
        </div>
    </div>
</body>

</html>
