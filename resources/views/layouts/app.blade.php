<!DOCTYPE html>
<html class="bg-gray-100 " lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    {{-- jquery --}}
    <script src="{{ asset('/assets/jquery/jquery-3.3.1.min.js') }}"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">

    {{-- Flowbite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{--
    <link rel="stylesheet" href="{{ asset('/assets/flowbite/flowbite.css') }}"> --}}
    {{--
    <link rel="stylesheet" href="./node_modules/apexcharts/dist/apexcharts.css"> --}}
    @livewireScriptConfig
</head>

<body class="bg-gray-100 flex flex-col min-h-screen scroll-style">

    @include('layouts.nav')

    <!-- Page Content -->
    <!-- Alert Error -->
    <main id="main-content" class=" min-h-screen overflow-hidden sm:ml-56  ">
        @if ($errors->any())
            <div class="alert alert-danger bg-red-300 p-3 mx-5 mb-5 rounded">
                <p>Error List:</p>
                <ul class=" ms-5">
                    @foreach ($errors->all() as $error)
                        <li class="list-disc text-red-600 text-xs font-semibold">{{ $error }}<li>
                    @endforeach
                </ul>
            </div>
        @endif
        <div class="px-5">
            {{ $slot }}
        </div>
        @include('layouts.footer')
    </main>
    @include('sweetalert::alert')
    @stack('scripts')
</body>

</html>