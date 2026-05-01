<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        
        <!-- SEO Meta Tags -->
        <meta name="description" content="Coingrow is a behavioral fintech OS designed to help you save smarter. Automate your savings with goal intelligence and smart splits.">
        <meta name="keywords" content="fintech, savings, digital wallet, money management, smart savings, wealth growth">
        <meta name="author" content="Coingrow Team">

        <!-- Open Graph / Facebook -->
        <meta property="og:type" content="website">
        <meta property="og:url" content="{{ config('app.url') }}">
        <meta property="og:title" content="Coingrow - Behavioral Fintech OS">
        <meta property="og:description" content="Automate your savings with goal intelligence and smart splits. Grow your wealth automatically.">
        <meta property="og:image" content="{{ asset('og-image.png') }}">

        <!-- Twitter -->
        <meta property="twitter:card" content="summary_large_image">
        <meta property="twitter:url" content="{{ config('app.url') }}">
        <meta property="twitter:title" content="Coingrow - Behavioral Fintech OS">
        <meta property="twitter:description" content="Automate your savings with goal intelligence and smart splits. Grow your wealth automatically.">
        <meta property="twitter:image" content="{{ asset('og-image.png') }}">

        <title inertia>{{ config('app.name', 'Coingrow') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

        <!-- Paystack -->
        <script src="https://js.paystack.co/v1/inline.js"></script>

        <!-- Scripts -->
        @routes
        @vite(['resources/js/app.js', "resources/js/Pages/{$page['component']}.vue"])
        @inertiaHead
    </head>
    <body class="font-sans antialiased">
        @inertia
    </body>
</html>
