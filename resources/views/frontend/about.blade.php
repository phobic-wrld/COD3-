@extends('layouts.app')

@section('title', 'MISSION_LOG // ABOUT C0D3_GARAGE')

@section('content')
<div class="relative min-h-screen flex items-center justify-center overflow-hidden">
    
    <!-- Background Decor (Glowing Orbs) -->
    <div class="absolute top-20 left-0 w-96 h-96 bg-pink-600/20 rounded-full blur-[100px] pointer-events-none mix-blend-screen"></div>
    <div class="absolute bottom-20 right-0 w-96 h-96 bg-cyan-600/10 rounded-full blur-[100px] pointer-events-none mix-blend-screen"></div>

    <div class="container mx-auto px-6 py-20 relative z-10">
        
        <!-- Header Section -->
        <div class="text-center mb-20">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full border border-gray-700 bg-black/50 backdrop-blur-md mb-6">
                <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                <span class="text-[10px] font-mono text-gray-400 tracking-widest uppercase">System Status: Online</span>
            </div>
            
            <h1 class="text-5xl md:text-7xl font-black italic tracking-tighter text-white mb-4">
                THE_C0D3 <span class="text-transparent bg-clip-text bg-gradient-to-r from-pink-500 to-purple-600">GARAGE</span>
            </h1>
            <p class="text-cyan-400 font-mono text-sm md:text-base tracking-[0.3em] uppercase">
                Where Horsepower Meets Source Code
            </p>
        </div>

        <!-- Main Content Grid -->
        <div class="grid md:grid-cols-2 gap-12 lg:gap-20 items-center max-w-6xl mx-auto">
            
            <!-- Left Column: The Narrative -->
            <div class="space-y-8">
                <div class="border-l-4 border-pink-500 pl-6">
                    <h2 class="text-2xl font-bold text-white mb-2 font-mono uppercase">Origin_Story</h2>
                    <p class="text-gray-400 leading-relaxed text-lg">
                        Welcome to <span class="text-white font-bold">C0D3 GARAGE</span>. We aren't just a blog; we are a digital workshop. Born from late nights in the pit lane and early mornings in the server room, we document the intersection of <span class="text-pink-400">JDM culture</span>, retro-tech aesthetics, and modern web development.
                    </p>
                </div>

                <div class="border-l-4 border-cyan-500 pl-6">
                    <h2 class="text-2xl font-bold text-white mb-2 font-mono uppercase">The_Mission</h2>
                    <p class="text-gray-400 leading-relaxed text-lg">
                        No corporate agendas. No filters. Just raw build logs, track day telemetry, and limited-edition digital drops. We celebrate the imperfections of analog machines in a digital world.
                    </p>
                </div>

                <!-- Stats Grid -->
                <div class="grid grid-cols-3 gap-4 border-t border-gray-800 pt-8 font-mono">
                    <div>
                        <p class="text-xs text-gray-500 mb-1">ESTABLISHED</p>
                        <p class="text-xl font-bold text-white">2024</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 mb-1">LOCATIONS</p>
                        <p class="text-xl font-bold text-white">GLOBAL</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 mb-1">BUILDS</p>
                        <p class="text-xl font-bold text-pink-500">100+</p>
                    </div>
                </div>
            </div>

            <!-- Right Column: Visual / Driver Card -->
            <div class="relative group">
                <!-- Glitch Border Effect -->
                <div class="absolute -inset-2 bg-gradient-to-r from-pink-600 to-cyan-600 rounded-lg blur opacity-40 group-hover:opacity-75 transition duration-500"></div>
                
                <div class="relative bg-black border border-gray-700 p-2 rounded-lg shadow-2xl">
                    <!-- Image -->
                    <div class="relative h-64 md:h-80 w-full overflow-hidden rounded bg-gray-900 mb-4">
                        <img src="https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?q=80&w=1000&auto=format&fit=crop" 
                             alt="Garage Interior" 
                             class="w-full h-full object-cover filter grayscale contrast-125 hover:grayscale-0 transition duration-700">
                        
                        <!-- Overlay Text -->
                        <div class="absolute top-4 left-4 bg-black/80 px-2 py-1 border border-pink-500">
                            <p class="text-[10px] text-pink-500 font-mono">IMG_REF: 00492</p>
                        </div>
                    </div>

                    <!-- Card Details -->
                    <div class="bg-gray-900 p-4 border-t border-gray-800">
                        <div class="flex justify-between items-end mb-2">
                            <h3 class="text-xl font-black italic text-white">HEAD_QUARTERS</h3>
                            <span class="text-xs font-mono text-cyan-400">SECTOR 7</span>
                        </div>
                        <div class="space-y-1 font-mono text-xs text-gray-500">
                            <div class="flex justify-between border-b border-gray-800 pb-1">
                                <span>SERVER_LOAD</span>
                                <span class="text-green-500">NORMAL</span>
                            </div>
                            <div class="flex justify-between border-b border-gray-800 pb-1 pt-1">
                                <span>GARAGE_TEMP</span>
                                <span>24°C</span>
                            </div>
                            <div class="flex justify-between pt-1">
                                <span>LATEST_DROP</span>
                                <span class="text-white">NEON_V1</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- Call to Action -->
        <div class="mt-20 text-center">
            <p class="text-gray-400 mb-6 font-mono text-sm">READY TO START YOUR ENGINE?</p>
            <a href="{{ route('contact') }}" class="relative inline-flex items-center justify-center px-8 py-4 font-bold text-white transition-all duration-200 bg-pink-600 font-mono uppercase hover:bg-pink-700 focus:outline-none ring-offset-2 focus:ring-2 ring-pink-400 clip-path-slant group">
                <span class="mr-2">Initiate_Contact</span>
                <span class="group-hover:translate-x-1 transition-transform">-></span>
            </a>
        </div>

    </div>
</div>

<style>
    .clip-path-slant {
        clip-path: polygon(10% 0, 100% 0, 100% 100%, 0% 100%);
    }
</style>
@endsection