@extends('layouts.app')

@section('title', 'C0D3!- MoTORSP0RT5 & D1G1TAL GARD3N')

@section('content')
<!-- Custom Styles for Glitch & Cursor -->
<style>
    .cursor-blink { animation: blink 1s step-end infinite; }
    @keyframes blink { 0%, 100% { opacity: 1; } 50% { opacity: 0; } }
    
    /* Retro Glitch Effect for the main Title */
    .glitch-text { position: relative; }
    .glitch-text::before, .glitch-text::after {
        content: attr(data-text); position: absolute; top: 0; left: 0; width: 100%; height: 100%;
    }
    .glitch-text::before {
        left: 2px; text-shadow: -1px 0 #ff00c1; clip: rect(44px, 450px, 56px, 0);
        animation: glitch-anim 5s infinite linear alternate-reverse;
    }
    .glitch-text::after {
        left: -2px; text-shadow: -1px 0 #00fff9; clip: rect(44px, 450px, 56px, 0);
        animation: glitch-anim2 5s infinite linear alternate-reverse;
    }
    @keyframes glitch-anim {
        0% { clip: rect(30px, 9999px, 10px, 0); }
        20% { clip: rect(85px, 9999px, 90px, 0); }
        40% { clip: rect(10px, 9999px, 60px, 0); }
        60% { clip: rect(50px, 9999px, 20px, 0); }
        80% { clip: rect(20px, 9999px, 80px, 0); }
        100% { clip: rect(70px, 9999px, 30px, 0); }
    }
    @keyframes glitch-anim2 {
        0% { clip: rect(10px, 9999px, 80px, 0); }
        20% { clip: rect(80px, 9999px, 10px, 0); }
        40% { clip: rect(40px, 9999px, 50px, 0); }
        60% { clip: rect(90px, 9999px, 10px, 0); }
        80% { clip: rect(10px, 9999px, 40px, 0); }
        100% { clip: rect(60px, 9999px, 70px, 0); }
    }
</style>

<div class="min-h-screen bg-gradient-to-b from-gray-900 via-black to-gray-800 text-gray-100 overflow-x-hidden relative">

    <!-- GLOBAL SCANLINES (Background Texture) -->
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 mix-blend-overlay opacity-20 z-0">
        <svg class="w-full h-full" preserveAspectRatio="none" viewBox="0 0 100 100">
            <defs>
                <pattern id="scanlines" width="1" height="0.005" patternUnits="objectBoundingBox">
                    <rect width="1" height="0.002" fill="rgba(255,255,255,0.3)"></rect>
                </pattern>
            </defs>
            <rect width="100%" height="100%" fill="url(#scanlines)"></rect>
        </svg>
    </div>

    <!-- ========================================== -->
    <!-- HERO SECTION -->
    <!-- ========================================== -->
    <div class="relative w-full z-10">
        <!-- Ambient Blobs -->
        <div class="absolute -right-24 -top-24 w-96 h-96 rounded-full bg-pink-600/20 blur-[100px] pointer-events-none"></div>
        <div class="absolute -left-24 top-48 w-80 h-80 rounded-full bg-indigo-600/20 blur-[100px] pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 pb-16 lg:pt-24 lg:pb-32">
            <div class="flex flex-col-reverse lg:grid lg:grid-cols-2 gap-12 lg:gap-20 items-center">

                <!-- 1. TYPING ANIMATION TEXT -->
                <div class="relative z-10 space-y-6 text-center lg:text-left"
                     x-data="{ 
                        text: '', 
                        textArray: ' — Motorsports & Merch'.split(''), 
                        charIndex: 0,
                        type() {
                            if (this.charIndex < this.textArray.length) {
                                this.text += this.textArray[this.charIndex];
                                this.charIndex++;
                                setTimeout(() => this.type(), 75 + Math.random() * 50); // Random typing speed
                            }
                        }
                     }" 
                     x-init="setTimeout(() => type(), 1000)">
                    
                    <div class="inline-flex items-center px-3 py-1 rounded-full border border-pink-500/30 bg-pink-900/10 text-pink-400 text-xs md:text-sm font-mono tracking-widest shadow-[0_0_10px_rgba(236,72,153,0.3)]">
                        <span class="w-2 h-2 bg-pink-500 rounded-full mr-2 animate-pulse"></span>
                        SYSTEM_ONLINE // V.2.0
                    </div>

                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tighter leading-tight">
                         <!-- Static Glitch Part -->
                         <span class="glitch-text text-transparent bg-clip-text bg-gradient-to-r from-pink-500 via-purple-500 to-indigo-500" data-text="GARAGE">GARAGE</span>
                         <!-- Typing Part -->
                         <span class="text-white block mt-2 min-h-[1.2em]">
                            <span x-text="text"></span><span class="cursor-blink text-pink-500">_</span>
                         </span>
                    </h1>

                    <p class="text-lg sm:text-xl text-gray-400 leading-relaxed max-w-lg mx-auto lg:mx-0 font-mono">
                        <span class="text-pink-500">></span> A digital garage documenting street builds, retro aesthetics, and track culture.
                    </p>

                    <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start pt-6">
                        <a href="#latest-posts" class="group relative px-8 py-3.5 bg-gray-100 text-black font-bold text-sm sm:text-base hover:bg-white transition duration-300 clip-path-slant">
                            <span class="relative z-10 group-hover:tracking-wider transition-all">BROWSE_LOGS</span>
                            <div class="absolute inset-0 bg-pink-500 transform scale-x-0 group-hover:scale-x-100 transition-transform origin-left mix-blend-exclusion"></div>
                        </a>
                        <a href="#contact" class="px-8 py-3.5 border border-gray-600 text-gray-300 font-mono text-sm sm:text-base hover:border-pink-500 hover:text-pink-400 hover:shadow-[0_0_15px_rgba(236,72,153,0.4)] transition duration-300">
                            JOIN_GARAGE
                        </a>
                    </div>
                </div>

                <!-- 2. RETRO "CRT" SLIDESHOW -->
                <div class="relative w-full h-80 sm:h-96 lg:h-[550px] perspective-1000"
                     x-data="{ 
                        active: 0,
                        glitch: false,
                        images: [
                            'https://images.unsplash.com/photo-1525609004556-c46c7d6cf023?q=80&w=1500&auto=format&fit=crop', 
                            'https://images.unsplash.com/photo-1568605117036-5fe5e7bab0b7?q=80&w=1500&auto=format&fit=crop',
                            'https://images.unsplash.com/photo-1558981403-c5f9899a28bc?q=80&w=1500&auto=format&fit=crop',
                            'https://images.unsplash.com/photo-1626847037657-fd3622613ce3?q=80&w=1500&auto=format&fit=crop'
                        ],
                        meta: [
                            { title: 'LAMBORGHINI', spec: 'V10 // NEON_DRIFT', iso: 'ISO 800' },
                            { title: 'NISSAN GTR', spec: 'V8 HEMI // NIGHT_RUN', iso: 'ISO 1600' },
                            { title: 'DUCATI_V4', spec: 'CORSE // TRACK_SPEC', iso: 'ISO 400' },
                            { title: 'RX-7_FC', spec: 'ROTARY // TOUGE_RUN', iso: 'ISO 3200' }
                        ],
                        timer: null,
                        changeSlide(index) {
                            this.glitch = true;
                            setTimeout(() => {
                                this.active = index;
                                this.glitch = false;
                            }, 200); // Wait for glitch to cover screen before swapping
                        },
                        next() {
                            let nextIndex = (this.active + 1) % this.images.length;
                            this.changeSlide(nextIndex);
                        },
                        prev() {
                            let prevIndex = (this.active - 1 + this.images.length) % this.images.length;
                            this.changeSlide(prevIndex);
                        },
                        init() {
                            this.timer = setInterval(() => this.next(), 5000);
                        }
                     }"
                     x-init="init()"
                     @mouseenter="clearInterval(timer)" 
                     @mouseleave="init()">

                    <!-- Main Frame (CRT Monitor Look) -->
                    <div class="relative w-full h-full bg-black rounded-xl border-4 border-gray-800 overflow-hidden shadow-2xl ring-1 ring-white/10">
                        
                        <!-- CRT Screen Curve & Shine -->
                        <div class="absolute inset-0 z-40 pointer-events-none bg-gradient-to-br from-white/5 to-transparent rounded-xl shadow-[inset_0_0_50px_rgba(0,0,0,0.8)]"></div>
                        
                        <!-- Scanline Overlay -->
                        <div class="absolute inset-0 z-30 pointer-events-none bg-[url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI0IiBoZWlnaHQ9IjQiPgo8cmVjdCB3aWR0aD0iNCIgaGVpZ2h0PSIxIiBmaWxsPSJyZ2JhKDAsIDAsIDAsIDAuMik1Ii8+Cjwvc3ZnPg==')] opacity-40"></div>

                        <!-- Image Container -->
                        <div class="relative w-full h-full">
                            <template x-for="(img, index) in images" :key="index">
                                <img :src="img" 
                                     x-show="active === index"
                                     class="absolute inset-0 w-full h-full object-cover filter contrast-125 saturate-120"
                                     :class="glitch ? 'opacity-0' : 'opacity-100 transition-opacity duration-1000'">
                            </template>
                        </div>

                        <!-- Glitch Noise Layer (Flashes on transition) -->
                        <div x-show="glitch" 
                             class="absolute inset-0 z-50 bg-black flex items-center justify-center opacity-90"
                             style="background-image: url('https://media.giphy.com/media/oEI9uBYSzLpBK/giphy.gif'); background-size: cover; mix-blend-mode: screen;">
                        </div>

                        <!-- TELEMETRY HUD UI -->
                        <div class="absolute inset-0 z-40 p-6 flex flex-col justify-between pointer-events-none">
                            
                            <!-- Top Bar -->
                            <div class="flex justify-between items-start text-[10px] text-pink-500 font-mono tracking-widest">
                                <div class="bg-black/60 px-2 py-1 border border-pink-500/30 backdrop-blur-md">
                                    REC ● <span x-text="meta[active].iso"></span>
                                </div>
                                <div class="flex flex-col items-end">
                                    <span>BATTERY: 98%</span>
                                    <span class="animate-pulse">SIGNAL: STRONG</span>
                                </div>
                            </div>

                            <!-- Crosshair -->
                            <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-12 h-12 border border-white/20 opacity-50">
                                <div class="absolute top-1/2 left-0 w-full h-[1px] bg-pink-500/50"></div>
                                <div class="absolute top-0 left-1/2 w-[1px] h-full bg-pink-500/50"></div>
                            </div>

                            <!-- Bottom Info Bar -->
                            <div class="flex justify-between items-end">
                                <div>
                                    <h3 class="text-3xl font-black italic text-white drop-shadow-[2px_2px_0_rgba(255,0,100,0.8)]" 
                                        x-text="meta[active].title"></h3>
                                    <p class="text-sm text-cyan-400 font-mono bg-black/70 inline-block px-2 mt-1" 
                                       x-text="meta[active].spec"></p>
                                </div>

                                <!-- Physical-style Controls (pointer-events-auto needed) -->
                                <div class="flex space-x-1 pointer-events-auto bg-black/50 p-1 rounded border border-gray-700 backdrop-blur">
                                    <button @click="prev()" class="w-10 h-8 flex items-center justify-center hover:bg-white/20 text-white transition border-r border-gray-600">
                                        &lt;
                                    </button>
                                    <button @click="next()" class="w-10 h-8 flex items-center justify-center hover:bg-white/20 text-white transition">
                                        &gt;
                                    </button>
                                </div>
                            </div>
                            
                            <!-- Progress Bar -->
                            <div class="absolute bottom-0 left-0 h-1 bg-pink-600 transition-all duration-300"
                                 :style="'width: ' + ((active + 1) / images.length * 100) + '%'"></div>
                        </div>

                    </div>
                    
                    <!-- Decor: Under-screen glow -->
                    <div class="absolute -bottom-10 left-1/2 transform -translate-x-1/2 w-[90%] h-20 bg-pink-600/20 blur-3xl -z-10"></div>
                </div>

            </div>
        </div>
    </div>

    <!-- ========================================== -->
    <!-- LATEST BUILDS / MERCH CARDS (Updated Images) -->
    <!-- ========================================== -->
    <div id="latest-posts" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-20 relative z-10">
        <div class="flex flex-col sm:flex-row items-center justify-between mb-10 gap-4 border-b border-gray-800 pb-4">
            <h2 class="text-2xl sm:text-3xl font-bold text-white flex items-center">
                <span class="w-3 h-8 bg-pink-500 mr-3 skew-x-[-12deg]"></span>
                LATEST_DROPS
            </h2>
            <a href="{{ route('blog.index') }}" class="group flex items-center text-sm font-mono text-cyan-400 hover:text-cyan-300 transition">
                [VIEW_ALL_LOGS]
                <span class="ml-2 group-hover:translate-x-2 transition-transform">>>></span>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
            @forelse($latestPosts as $post)
                {{-- 
                    UPDATE: Logic to force Retro/Motorsport images 
                    This ignores the DB image and picks a cool car/cyberpunk image based on loop index 
                --}}
                @php
                    $retroImages = [
                        'https://images.unsplash.com/photo-1599540092289-53531b40d64e?q=80&w=800&auto=format&fit=crop', // Dark Porsche Silhouette
                        'https://images.unsplash.com/photo-1600712242805-5f78671b24da?q=80&w=800&auto=format&fit=crop', // Bugatti
                        'https://images.unsplash.com/photo-1611637775583-b9308a902b8d?q=80&w=800&auto=format&fit=crop', // Cyberpunk Street
                        'https://images.unsplash.com/photo-1532588213355-52317771cce2?q=80&w=800&auto=format&fit=crop', // Vintage Dashboard
                        'https://images.unsplash.com/photo-1494976388531-d1058494cdd8?q=80&w=800&auto=format&fit=crop', // Muscle Car
                        'https://images.unsplash.com/photo-1566008885218-90abf9200ddb?q=80&w=800&auto=format&fit=crop', // Neon Garage
                    ];
                    // Pick image based on index (cycles if more posts than images)
                    $displayImage = $retroImages[$loop->index % count($retroImages)];
                @endphp

                <a href="{{ route('blog.show', $post->id) }}" class="group relative flex flex-col h-full bg-gray-900 rounded-none overflow-hidden hover:-translate-y-2 transition-all duration-300 border border-gray-800 hover:border-pink-500/50">
                    
                    <!-- Image -->
                    <div class="relative h-48 sm:h-56 overflow-hidden">
                        <img src="{{ $displayImage }}" 
                             alt="{{ $post->title }}" 
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-700 grayscale group-hover:grayscale-0">
                        
                        <!-- Diagonal Stripe Overlay -->
                        <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent opacity-80"></div>
                        
                        <div class="absolute top-0 left-0 bg-pink-600 text-white text-[10px] font-bold px-3 py-1 uppercase tracking-widest skew-x-[-12deg] transform -translate-x-2">
                            {{ $post->category ? 'LOG_' . strtoupper($post->category) : 'LOG_GARAGE' }}
                        </div>
                    </div>

                    <!-- Content -->
                    <div class="flex-1 p-6 flex flex-col relative">
                        <!-- Tech Lines -->
                        <div class="absolute top-0 right-0 w-8 h-8 border-t border-r border-gray-600 opacity-50"></div>
                        <div class="absolute bottom-0 left-0 w-8 h-8 border-b border-l border-gray-600 opacity-50"></div>

                        <h3 class="text-xl font-bold text-gray-100 mb-2 group-hover:text-pink-400 transition-colors font-sans">
                            {{ $post->title }}
                        </h3>
                        <p class="text-gray-400 text-sm leading-relaxed mb-4 flex-grow line-clamp-3 font-mono">
                            {{ \Illuminate\Support\Str::limit($post->content, 110) }}
                        </p>

                        <div class="flex items-center text-xs font-bold text-gray-500 mt-auto uppercase tracking-wide group-hover:text-cyan-400 transition-colors">
                            <span>Read_Log</span>
                            <span class="ml-2">_></span>
                        </div>
                    </div>
                </a>
            @empty
                <div class="col-span-full text-center py-12 border border-dashed border-gray-700 rounded-lg">
                    <p class="text-gray-500 font-mono">NO_DATA_FOUND // CHECK_BACK_LATER</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- ========================================== -->
    <!-- NEWSLETTER / FOOTER SECTION -->
    <!-- ========================================== -->
    <div id="contact" class="bg-black border-t border-gray-800 relative z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24">
            <div class="grid md:grid-cols-2 gap-12 lg:gap-24 items-center">

                <!-- Text Area -->
                <div class="order-2 md:order-1">
                    <h2 class="text-3xl font-bold mb-4 text-white font-mono tracking-tighter">
                        <span class="text-pink-500">#</span> JOIN_THE_CREW
                    </h2>
                    <p class="text-gray-400 mb-8 font-mono text-sm leading-relaxed">
                        :: RECEIVE WEEKLY BUILD LOGS<br>
                        :: EXCLUSIVE MERCH DROPS<br>
                        :: DIGITAL GARAGE ASSETS
                    </p>

                    @if(session('success'))
                        <div class="mb-6 p-4 bg-green-900/20 border-l-4 border-green-500 text-green-400 font-mono text-xs">
                            SUCCESS: {{ session('success') }}
                        </div>
                    @endif

                    @error('email')
                        <div class="mb-4 text-red-500 font-mono text-xs">
                            ERROR: {{ $message }}
                        </div>
                    @enderror

                    <form action="{{ route('contact.store') }}" method="POST" class="flex flex-col sm:flex-row gap-0 max-w-md border border-gray-700 p-1 bg-gray-900/50">
                        @csrf
                        <input type="email"
                               name="email"
                               placeholder="ENTER_EMAIL_ADDRESS"
                               required
                               class="w-full bg-transparent border-none text-white focus:ring-0 placeholder-gray-600 font-mono text-sm px-4 py-3">
                        <button type="submit" class="px-6 py-3 bg-pink-600 hover:bg-pink-700 text-white font-bold uppercase text-xs tracking-wider transition">
                            Subscrib3
                        </button>
                    </form>
                </div>

                <!-- Profile Card (Updated Visuals) -->
                <div class="order-1 md:order-2 flex justify-center md:justify-end">
                    <div class="relative group w-full max-w-sm">
                        <!-- Card Glow -->
                        <div class="absolute -inset-0.5 bg-gradient-to-r from-pink-600 to-purple-600 rounded-lg blur opacity-50 group-hover:opacity-100 transition duration-1000"></div>
                        
                        <div class="relative bg-gray-900 p-6 rounded-lg border border-gray-700 shadow-2xl">
                            <div class="flex items-center space-x-4 mb-4 border-b border-gray-800 pb-4">
                                <img src="https://ui-avatars.com/api/?name=C0D3+RERT0&background=db2777&color=fff&size=128" 
                                     alt="Author" class="w-14 h-14 rounded-none ring-2 ring-white/20">
                                <div>
                                    <p class="font-bold text-lg text-white font-mono">C0d3_R3RTR0</p>
                                    <p class="text-xs text-pink-500 font-bold uppercase tracking-wide">Lead Mechanic</p>
                                </div>
                            </div>
                            <p class="text-gray-400 text-sm font-mono mb-4">"Code is just a modern wrench. Tune everything."</p>

                            <div class="flex gap-2 text-xs font-mono">
                                <span class="px-2 py-1 bg-gray-800 text-cyan-400 rounded">PHP</span>
                                <span class="px-2 py-1 bg-gray-800 text-purple-400 rounded">LARAVEL</span>
                                <span class="px-2 py-1 bg-gray-800 text-yellow-400 rounded">JDM</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection