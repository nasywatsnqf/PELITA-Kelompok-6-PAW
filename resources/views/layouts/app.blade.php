<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'PELITA')</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- CSS Whisper Wall -->
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">

    <!-- CSS Halaman -->
    @stack('styles')
</head>
<body>

    <!-- Navbar Bersama PELITA -->
    @include('components.navbar')

    <!-- Konten Halaman -->
    @yield('content')

    <!-- JavaScript Halaman -->
    @stack('scripts')

</body>
</html>