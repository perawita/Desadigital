<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SID PLATFORM - Portal Super Admin')</title>

    <!-- Favicons & Web Manifest Metadata -->
    <link rel="icon" type="image/png" href="{{ asset('favicon-96x96.png') }}" sizes="96x96">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <meta name="apple-mobile-web-app-title" content="SID Platform">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    <meta name="theme-color" content="#07352D">

    <!-- Google Font: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Tailwind CSS CDN Configured with Forest & Lime Tokens -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        forest: {
                            DEFAULT: '#07352D',
                            dark: '#04221C',
                            light: '#0E483E',
                            surface: '#124138',
                        },
                        lime: {
                            DEFAULT: '#A5CE58',
                            hover: '#93B94C',
                            light: '#BDE077',
                            soft: '#E8F5D0',
                        },
                        bgMint: '#F0F8F5',
                        softGreen: '#DDEBDD',
                        textPrimary: '#183D35',
                        textMuted: '#52776D',
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'Inter', 'sans-serif'],
                    },
                    borderRadius: {
                        'card': '16px',
                        'box': '14px',
                    },
                    boxShadow: {
                        'soft': '0 4px 20px -2px rgba(7, 53, 45, 0.06), 0 2px 6px -1px rgba(7, 53, 45, 0.04)',
                        'card-hover': '0 20px 35px -5px rgba(7, 53, 45, 0.12), 0 8px 12px -3px rgba(7, 53, 45, 0.06)',
                        'glow-lime': '0 0 25px rgba(165, 206, 88, 0.35)',
                        'glow-forest': '0 10px 30px rgba(7, 53, 45, 0.25)',
                    },
                }
            }
        }
    </script>

    <style>
        [x-cloak] { display: none !important; }
        body {
            background-color: #F0F8F5;
            color: #183D35;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        /* Custom Scrollbar bernuansa Forest/Lime */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #F0F8F5;
        }
        ::-webkit-scrollbar-thumb {
            background: #A5CE58;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #93B94C;
        }
    </style>
    @stack('styles')
</head>
<body class="bg-bgMint text-textPrimary antialiased selection:bg-lime selection:text-forest">
    @yield('content')
    @stack('scripts')
</body>
</html>
