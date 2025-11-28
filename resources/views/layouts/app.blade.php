<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', "C0D3_GARAGE // MOTORSPORTS")</title>

    <!-- Google Fonts (Inter + JetBrains Mono for the coding/retro vibe) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Tailwind Config -->
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        retro: {
                            black: '#050505',
                            dark: '#0a0a0a',
                            pink: '#ec4899', /* Pink-500 */
                            cyan: '#22d3ee', /* Cyan-400 */
                            purple: '#6366f1'
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        mono: ['JetBrains Mono', 'monospace'], /* Crucial for the retro feel */
                    },
                    animation: {
                        'pulse-fast': 'pulse 1.5s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                    }
                }
            }
        }
    </script>

    <style>
        body { 
            background-color: #050505; 
            color: #e5e7eb; 
            font-family: 'Inter', sans-serif;
        }
        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #000; }
        ::-webkit-scrollbar-thumb { background: #333; border-radius: 0; }
        ::-webkit-scrollbar-thumb:hover { background: #ec4899; }
        
        /* Selection Color */
        ::selection { background: #ec4899; color: #fff; }
    </style>
</head>

<body class="antialiased min-h-screen flex flex-col relative overflow-x-hidden">

    <!-- ========================================== -->
    <!-- GLOBAL BACKGROUND EFFECTS (Applied to all pages) -->
    <!-- ========================================== -->
    
    <!-- 1. CRT Scanlines -->
    <div aria-hidden="true" class="fixed inset-0 pointer-events-none z-0 opacity-20 mix-blend-overlay">
        <svg class="w-full h-full" preserveAspectRatio="none" viewBox="0 0 100 100">
            <defs>
                <pattern id="scanlines" width="1" height="0.005" patternUnits="objectBoundingBox">
                    <rect width="1" height="0.002" fill="rgba(255,255,255,0.3)"></rect>
                </pattern>
            </defs>
            <rect width="100%" height="100%" fill="url(#scanlines)"></rect>
        </svg>
    </div>

    <!-- 2. Film Grain -->
    <div aria-hidden="true" class="fixed inset-0 pointer-events-none z-0 opacity-10 mix-blend-screen">
         <svg class="w-full h-full" preserveAspectRatio="none" viewBox="0 0 100 100">
            <filter id="noise">
                <feTurbulence type="fractalNoise" baseFrequency="0.80" numOctaves="4" stitchTiles="stitch"/>
            </filter>
            <rect width="100%" height="100%" filter="url(#noise)"></rect>
        </svg>
    </div>

    <!-- ========================================== -->
    <!-- NAVIGATION BAR -->
    <!-- ========================================== -->
    <nav x-data="{ mobileOpen: false, userOpen: false, scrolled: false }" 
         @scroll.window="scrolled = (window.pageYOffset > 20)"
         :class="{ 'bg-black/90 border-b border-gray-800 shadow-[0_4px_20px_rgba(0,0,0,0.8)]': scrolled, 'bg-transparent border-b border-transparent': !scrolled }"
         class="fixed w-full top-0 z-50 transition-all duration-300 backdrop-blur-sm">
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">

                <!-- LOGO: C0D3 GARAGE -->
                <div class="flex-shrink-0 flex items-center z-50">
                    <a href="{{ route('home') }}" class="group flex items-center gap-3">
                        <div class="relative w-10 h-10 flex items-center justify-center bg-gray-900 border border-gray-700 group-hover:border-retro-pink transition-colors transform group-hover:-skew-x-12">
                            <span class="font-mono font-bold text-retro-pink text-lg group-hover:animate-pulse">&lt;/&gt;</span>
                        </div>
                        <div class="flex flex-col">
                            <span class="font-black text-xl tracking-tighter text-white uppercase group-hover:text-transparent group-hover:bg-clip-text group-hover:bg-gradient-to-r group-hover:from-retro-pink group-hover:to-retro-purple transition-all">
                                C0D3<span class="text-retro-cyan">_</span>GARAGE
                            </span>
                            <span class="text-[0.6rem] font-mono text-gray-500 tracking-[0.2em] group-hover:text-retro-cyan">MOTORSPORTS & MERCH</span>
                        </div>
                    </a>
                </div>

                <!-- DESKTOP MENU -->
                <div class="hidden md:flex items-center space-x-8 font-mono text-xs font-bold tracking-widest">
                    <a href="{{ route('home') }}" class="text-gray-400 hover:text-white transition hover:scale-105">HOME</a>
                    <a href="{{ route('blog.index') }}" class="text-gray-400 hover:text-retro-cyan transition hover:scale-105">LOGS</a>
                    <a href="{{ route('about') }}" class="text-gray-400 hover:text-retro-pink transition hover:scale-105">ABOUT</a>
                    <a href="{{ route('contact') }}" class="text-gray-400 hover:text-white transition hover:scale-105">JOIN_US</a>

                    @guest
                        <div class="flex items-center gap-4 pl-6 border-l border-gray-800">
                            <a href="{{ route('login') }}" class="text-gray-300 hover:text-retro-pink transition">LOGIN</a>
                            <a href="{{ route('register') }}" class="bg-retro-pink hover:bg-pink-600 text-white px-5 py-2 clip-path-slant hover:shadow-[0_0_15px_rgba(236,72,153,0.5)] transition transform active:scale-95">
                                REGISTER
                            </a>
                        </div>
                    @else
                        <!-- USER HUD DROPDOWN -->
                        <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                            <button @click="open = !open" class="flex items-center gap-3 text-gray-200 hover:text-white transition group">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=000&color=ec4899&bold=true" 
                                     alt="{{ auth()->user()->name }}"
                                     class="w-9 h-9 border border-gray-600 group-hover:border-retro-cyan transition">
                                <span class="font-mono text-xs">{{ auth()->user()->name }}</span>
                                <span class="text-retro-pink text-xs group-hover:rotate-180 transition">▼</span>
                            </button>

                            <!-- Dropdown Content -->
                            <div x-show="open" x-transition:enter="transition ease-out duration-100"
                                 x-transition:enter-start="transform opacity-0 scale-95"
                                 x-transition:enter-end="transform opacity-100 scale-100"
                                 x-transition:leave="transition ease-in duration-75"
                                 x-transition:leave-start="transform opacity-100 scale-100"
                                 x-transition:leave-end="transform opacity-0 scale-95"
                                 class="absolute right-0 mt-3 w-56 bg-black border border-gray-700 shadow-[0_0_20px_rgba(0,0,0,0.8)] z-50"
                                 style="display: none;">
                                
                                <div class="px-4 py-3 border-b border-gray-800 bg-gray-900/50">
                                    <p class="text-[10px] text-gray-500 uppercase font-mono">Current User</p>
                                    <p class="font-bold text-white text-xs truncate font-mono">{{ auth()->user()->email }}</p>
                                </div>

                                <div class="py-1 font-mono text-xs">
                                    @if(auth()->user()->role === 'admin')
                                        <a href="{{ route('admin.dashboard') }}" class="block px-4 py-3 text-gray-300 hover:bg-gray-800 hover:text-retro-pink border-l-2 border-transparent hover:border-retro-pink transition">
                                            > ADMIN_PANEL
                                        </a>
                                        <a href="{{ route('admin.bikes.index') }}" class="block px-4 py-3 text-gray-300 hover:bg-gray-800 hover:text-retro-cyan border-l-2 border-transparent hover:border-retro-cyan transition">
                                            > MANAGE_BIKES
                                        </a>
                                    @else
                                        <a href="{{ route('dashboard') }}" class="block px-4 py-3 text-gray-300 hover:bg-gray-800 hover:text-retro-pink border-l-2 border-transparent hover:border-retro-pink transition">
                                            > DASHBOARD
                                        </a>
                                        <a href="{{ route('profile.edit') }}" class="block px-4 py-3 text-gray-300 hover:bg-gray-800 hover:text-white border-l-2 border-transparent hover:border-white transition">
                                            > SETTINGS
                                        </a>
                                    @endif
                                </div>

                                <div class="border-t border-gray-800 py-1">
                                    <form method="POST" action="{{ route('logout') }}" class="block">
                                        @csrf
                                        <button type="submit" class="w-full text-left px-4 py-3 text-red-500 hover:bg-red-900/20 font-mono text-xs uppercase transition">
                                            [ LOG_OUT ]
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endguest
                </div>

                <!-- MOBILE MENU TOGGLE -->
                <div class="md:hidden flex items-center">
                    <button @click="mobileOpen = !mobileOpen" class="text-gray-300 hover:text-retro-cyan p-2">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path :class="{'hidden': mobileOpen}" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            <path :class="{'hidden': !mobileOpen}" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- MOBILE MENU -->
        <div x-show="mobileOpen" x-transition 
             class="md:hidden bg-black/95 backdrop-blur-xl border-b border-gray-800 absolute w-full left-0 font-mono" 
             style="display: none;">
            <div class="px-4 pt-4 pb-6 space-y-2">
                <a href="{{ route('home') }}" class="block px-3 py-2 text-white bg-gray-900 border-l-4 border-retro-pink">HOME</a>
                <a href="{{ route('blog.index') }}" class="block px-3 py-2 text-gray-400 hover:text-white hover:bg-gray-900">LOGS</a>
                <a href="{{ route('about') }}" class="block px-3 py-2 text-gray-400 hover:text-white hover:bg-gray-900">ABOUT</a>
                <a href="{{ route('contact') }}" class="block px-3 py-2 text-gray-400 hover:text-white hover:bg-gray-900">JOIN</a>

                @guest
                    <div class="pt-6 space-y-3 px-3">
                        <a href="{{ route('login') }}" class="block text-center border border-gray-700 text-gray-300 py-2 hover:border-white">LOGIN</a>
                        <a href="{{ route('register') }}" class="block text-center bg-retro-pink text-white py-2 font-bold">REGISTER</a>
                    </div>
                @else
                    <div class="pt-6 border-t border-gray-800 mt-4">
                        <div class="flex items-center gap-4 mb-4 px-3">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=000&color=ec4899" class="w-10 h-10 border border-gray-600">
                            <div>
                                <p class="font-bold text-white text-sm">{{ auth()->user()->name }}</p>
                                <p class="text-[10px] text-gray-500 uppercase">{{ auth()->user()->role === 'admin' ? 'Administrator' : 'Member' }}</p>
                            </div>
                        </div>

                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 text-retro-cyan hover:bg-gray-900">> Admin Dashboard</a>
                        @else
                            <a href="{{ route('dashboard') }}" class="block px-3 py-2 text-retro-pink hover:bg-gray-900">> My Dashboard</a>
                            <a href="{{ route('profile.edit') }}" class="block px-3 py-2 text-gray-400 hover:bg-gray-900">> Settings</a>
                        @endif

                        <form method="POST" action="{{ route('logout') }}" class="mt-4 px-3">
                            @csrf
                            <button type="submit" class="w-full text-left py-2 text-red-500 font-bold text-xs uppercase">
                                [ Terminate Session ]
                            </button>
                        </form>
                    </div>
                @endguest
            </div>
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <!-- Added pt-20 to account for fixed header, and z-10 to ensure content sits above background effects -->
    <main class="flex-1 pt-20 relative z-10">
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="bg-black border-t border-gray-800 relative z-10">
        <div class="max-w-7xl mx-auto px-6 py-12 flex flex-col md:flex-row justify-between items-center gap-6">
            <div class="text-center md:text-left">
                <p class="text-2xl font-black italic text-white tracking-tighter">
                    C0D3<span class="text-retro-pink">_</span>GARAGE
                </p>
                <p class="text-gray-600 font-mono text-xs mt-1">EST. 2024 // TOKYO • NAIROBI • LA</p>
            </div>
            
            <div class="flex gap-6 font-mono text-xs text-gray-500">
                <a href="#" class="hover:text-retro-cyan transition">PRIVACY</a>
                <a href="#" class="hover:text-retro-cyan transition">TERMS</a>
                <a href="#" class="hover:text-retro-cyan transition">CONTACT</a>
            </div>

            <p class="text-gray-600 text-xs font-mono">&copy; {{ date('Y') }} C0D3 GARAGE. SYSTEM ONLINE.</p>
        </div>
    </footer>

    <!-- Custom slant clip-path for buttons -->
    <style>
        .clip-path-slant {
            clip-path: polygon(10% 0, 100% 0, 100% 100%, 0% 100%);
        }
    </style>
</body>
</html>