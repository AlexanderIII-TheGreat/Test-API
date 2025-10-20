<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Butik SoloNet - Menjadi Pilihan Terbaik Untuk Kebutuhan Anda</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Custom Tailwind Config -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#8B4513',
                        secondary: '#D4AF37',
                        'primary-50': '#FEF7E6',
                        'primary-100': '#FEF0CC',
                    },
                    fontFamily: {
                        'display': ['Playfair Display', 'serif'],
                        'body': ['Inter', 'sans-serif'],
                    },
                    animation: {
                        'marquee': 'marquee 25s linear infinite',
                        'marquee-reverse': 'marquee-reverse 25s linear infinite',
                    },
                    keyframes: {
                        marquee: {
                            '0%': { transform: 'translateX(0%)' },
                            '100%': { transform: 'translateX(-100%)' },
                        },
                        'marquee-reverse': {
                            '0%': { transform: 'translateX(-100%)' },
                            '100%': { transform: 'translateX(0%)' },
                        }
                    }
                }
            }
        }
    </script>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        .nav-item.active {
            background-color: #FEF7E6;
            color: #8B4513;
            border-left: 4px solid #D4AF37;
        }
        
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        
        /* MARQUEE FIXED STYLES */
        .marquee-container {
            overflow: hidden;
            position: relative;
            width: 100%;
        }
        
        .marquee-content {
            display: flex;
            animation: marquee 25s linear infinite;
            width: max-content;
        }
        
        .marquee-container:hover .marquee-content {
            animation-play-state: paused;
        }
        
        /* Fallback untuk browser yang tidak support animation */
        @media (prefers-reduced-motion: reduce) {
            .marquee-content {
                animation: none;
                overflow-x: auto;
            }
        }
    </style>
</head>
<body class="font-body bg-gray-50">
    <!-- Sidebar Navigation -->
    @include('layouts.sidebar')
    
    <!-- Main Content -->
    <main class="ml-0 lg:ml-80 min-h-screen transition-all duration-300">
        <!-- Header -->
        @include('partials.header')
        
        <!-- Page Content -->
        @yield('content')
        
        <!-- Footer -->
        @include('partials.footer')
    </main>
    
    <!-- Scripts -->
    @include('partials.scripts')
</body>
</html>