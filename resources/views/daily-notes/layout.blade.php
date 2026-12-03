<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Pelita')</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/daily-notes.css') }}"> 
</head>
<body>
@include('daily-notes._icons')      
@include('components.navbar')
<main>
    @if (session('success'))
        <div class="alert ok" role="status">{{ session('success') }}</div>
    @endif
        @if (session('error'))
        <div class="alert err" role="alert">{{ session('error') }}</div>
    @endif
    @yield('content')
</main>
<script src="{{ asset('js/daily-notes.js') }}"></script>
<script src="{{ asset('js/note-lock.js') }}"></script>
</body>
</html>