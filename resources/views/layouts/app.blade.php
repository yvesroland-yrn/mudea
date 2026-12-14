{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'MUDEA – Mutuelle pour le Développement d\'Andé')</title>

    {{-- Favicon --}}
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo.png') }}">
    <link rel="shortcut icon" href="{{ asset('images/logo.png') }}">

    {{-- CSS/JS compilés --}}
    <link rel="stylesheet" href="{{ asset('css/mudea-header-footer.css') }}">

    {{-- Styles supplémentaires par page --}}
    @stack('styles')
</head>
<body>

    {{-- HEADER --}}
    @include('layouts.header')

    {{-- CONTENU PRINCIPAL --}}
    <main id="main-content">
        @yield('content')

     {{-- Chatbot --}}
     @include('layouts.chatbot')

    </main>

    {{-- FOOTER --}}
    @include('layouts.footer')

    {{-- JS principal --}}
    <script src="{{ asset('js/mudea-header.js') }}"></script>

    {{-- Scripts supplémentaires par page --}}
    @stack('scripts')
</body>
</html>
