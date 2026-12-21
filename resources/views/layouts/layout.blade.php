<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', config('app.name', 'Учебная платформа'))</title>

    <meta name="description" content="@yield('description', 'Образовательная платформа для подготовки к ОГЭ и ЕГЭ.')">

    {{-- Подключение шрифта Inter --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
    rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Дополнительные стили отдельной страницы, если понадобятся --}}
    @stack('styles')
</head>

<body class="flex min-h-screen flex-col bg-stone-50 text-stone-900 antialiased">

    @include('layouts.nav')

    <main id="main-content" class="flex-1">

        @yield('content')

    </main>

    @include('layouts.footer')

    {{-- Дополнительные скрипты отдельной страницы, если понадобятся --}}
    @stack('scripts')
</body>

</html>
