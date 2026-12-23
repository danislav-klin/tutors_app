<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', config('app.name', 'Учебная платформа'))</title>

    <meta
        name="description"
        content="@yield('description', 'Образовательная платформа для подготовки к ОГЭ и ЕГЭ.')"
    >

    {{-- Шрифт --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>

<body class="flex min-h-screen flex-col bg-stone-50 text-stone-900 antialiased">

    {{-- По умолчанию используется обычное меню.
         Отдельная страница может заменить эту секцию. --}}
    @section('navigation')
        @include('layouts.nav')
    @show

    <main id="main-content" class="flex-1">
        @yield('content')
    </main>

    {{-- По умолчанию отображается общий подвал. --}}
    @section('footer')
        @include('layouts.footer')
    @show

    @stack('scripts')
</body>

</html>