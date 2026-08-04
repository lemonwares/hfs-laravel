<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>HFS Consult — Investing with Clarity & Confidence</title>
    <meta name="description" content="HFS Consult Limited delivers disciplined, insight-driven investment strategies across multiple asset classes for retail investors, HNIs, and institutions.">
    <meta name="keywords" content="HFS Consult, investment advisory Lagos, wealth creation Nigeria, capital preservation, government securities, commercial papers, real estate investment">
    <link rel="icon" href="{{ asset('images/logo.png') }}">
    <!-- Open Graph -->
    <meta property="og:title" content="HFS Consult — Investing with Clarity & Confidence">
    <meta property="og:description" content="Tailored investment advisory services delivering capital preservation and optimized returns.">
    <meta property="og:url" content="https://hfsconsult.org">
    <meta property="og:image" content="{{ asset('images/logo.png') }}">
    <!-- Google Font: Nunito -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <!-- Tailwind CSS CDN (for preview — swap for compiled CSS in production) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Nunito', 'system-ui', 'sans-serif'] },
                    colors: {
                        'hfs-blue':     '#0D21A5',
                        'hfs-lavender': '#B9C7E8',
                        'hfs-gold':     '#D1D067',
                        'hfs-slate':    '#6D85B3',
                    }
                }
            }
        }
    </script>
    <style>
        :root { --background: #f7f9fd; --foreground: #090e29; }
        body { background: var(--background); color: var(--foreground); font-family: 'Nunito', system-ui, sans-serif; }
        .animate-fade-in { animation: fadeIn .2s ease-out; }
        @keyframes fadeIn { from { opacity: 0; transform: scale(.97); } to { opacity: 1; transform: scale(1); } }
    </style>
    <!-- Google reCAPTCHA v3 -->
    <script src="https://www.google.com/recaptcha/api.js?render={{ config('services.recaptcha.site_key') }}"></script>
</head>
<body class="min-h-full flex flex-col bg-[#f7f9fd] antialiased">
    @yield('content')
    @stack('scripts')
</body>
</html>
