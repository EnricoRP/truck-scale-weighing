<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title inertia>{{ config('app.name', 'Truck Scale') }} — PT CMWI</title>
    <link rel="icon" href="{{ asset('image/icon.png') }}">

    @routes
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @inertiaHead
</head>
<body class="bg-[#f5f7fb] text-[#495057] antialiased selection:bg-[#17a2b8] selection:text-white">
    @inertia
</body>
</html>
