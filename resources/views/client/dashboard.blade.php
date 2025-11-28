@extends('layouts.app')

@section('title', 'COCKPIT // DRIVER_DASHBOARD')

@section('content')
<div class="relative min-h-screen py-12 px-4 sm:px-6 lg:px-8 overflow-hidden">

    <!-- Background Grid Texture -->
    <div class="absolute inset-0 z-0 pointer-events-none opacity-20" 
         style="background-image: linear-gradient(rgba(34, 211, 238, 0.1) 1px, transparent 1px), linear-gradient(90deg, rgba(34, 211, 238, 0.1) 1px, transparent 1px); background-size: 40px 40px;">
    </div>

    <!-- Floating Blobs -->
    <div class="absolute top-0 right-0 w-96 h-96 bg-pink-900/20 rounded-full blur-[100px] pointer-events-none"></div>
    <div class="absolute bottom-0 left-0 w-96 h-96 bg-cyan-900/20 rounded-full blur-[100px] pointer-events-none"></div>

    <div class="relative z-10 max-w-7xl mx-auto">

        <!-- Header Section -->
        <div class="flex flex-col md:flex-row justify-between items-end mb-16 border-b border-gray-800 pb-6">
            <div>
                <div class="flex items-center gap-2 mb-2">
                    <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                    <span class="text-gray-500 font-mono text-xs tracking-[0.2em] uppercase">Connection: Secure</span>
                </div>
                <h1 class="text-5xl md:text-6xl font-black italic tracking-tighter text-white">
                    DRIVER <span class="text-transparent bg-clip-text bg-gradient-to-r from-pink-500 to-purple-600">COCKPIT</span>
                </h1>
                <p class="text-cyan-500 font-mono text-sm mt-2">
                    WELCOME BACK, {{ strtoupper($user->name) }}
                </p>
            </div>
            
            <div class="mt-6 md:mt-0 text-right">
                <div class="inline-block bg-black border border-gray-700 p-2 px-4 skew-x-[-12deg]">
                    <p class="text-[10px] text-gray-500 font-mono uppercase skew-x-[12deg]">MEMBER_SINCE</p>
                    <p class="text-xl font-bold text-white font-mono skew-x-[12deg]">{{ $memberSince ?? 'N/A' }}</p>
                </div>
            </div>
        </div>

        <!-- Dashboard Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

            <!-- 1. DRIVER LICENSE (Profile) -->
            <div class="group relative bg-black/60 border border-gray-700 p-1 hover:border-pink-500 transition-colors duration-300">
                <!-- ID Badge Visuals -->
                <div class="absolute top-4 right-4">
                    <svg class="w-8 h-8 text-gray-700 group-hover:text-pink-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path></svg>
                </div>
                
                <div class="bg-gray-900/80 p-6 h-full flex flex-col relative overflow-hidden">
                    <div class="absolute -right-10 -top-10 w-32 h-32 bg-pink-500/10 rounded-full blur-2xl group-hover:bg-pink-500/20 transition"></div>
                    
                    <h2 class="text-pink-500 font-mono text-xs uppercase tracking-widest mb-4 border-b border-gray-800 pb-2">
                        Driver_License_ID
                    </h2>
                    
                    <div class="flex items-center gap-4 mb-6">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=000&color=ec4899" 
                             class="w-16 h-16 border-2 border-gray-700 group-hover:border-pink-500 transition-colors">
                        <div>
                            <p class="text-white font-bold text-lg leading-none">{{ $user->name }}</p>
                            <p class="text-gray-500 text-xs font-mono mt-1">{{ $user->email }}</p>
                            <p class="text-[10px] text-pink-500 font-mono mt-1">ID: #{{ str_pad($user->id, 4, '0', STR_PAD_LEFT) }}</p>
                        </div>
                    </div>

                    <a href="{{ route('profile.edit') }}" class="mt-auto w-full block text-center bg-gray-800 hover:bg-pink-600 border border-gray-700 hover:border-pink-500 text-white font-mono text-xs uppercase py-3 transition-all clip-path-slant-btn">
                        Update_Credentials
                    </a>
                </div>
            </div>

            <!-- 2. TECH MANUALS (Content Library) -->
            <div class="group relative bg-black/60 border border-gray-700 p-1 hover:border-cyan-500 transition-colors duration-300">
                <div class="absolute top-4 right-4">
                    <svg class="w-8 h-8 text-gray-700 group-hover:text-cyan-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                </div>

                <div class="bg-gray-900/80 p-6 h-full flex flex-col relative overflow-hidden">
                    <div class="absolute -right-10 -top-10 w-32 h-32 bg-cyan-500/10 rounded-full blur-2xl group-hover:bg-cyan-500/20 transition"></div>

                    <h2 class="text-cyan-500 font-mono text-xs uppercase tracking-widest mb-4 border-b border-gray-800 pb-2">
                        Build_Logs_Archive
                    </h2>

                    <div class="mb-6">
                        <div class="flex items-baseline gap-2">
                            <span class="text-4xl font-black text-white italic">{{ $totalBlogs ?? 0 }}</span>
                            <span class="text-xs text-gray-500 font-mono uppercase">Available_Files</span>
                        </div>
                        
                        @if(isset($latestBlog))
                            <div class="mt-4 p-3 bg-black/50 border-l-2 border-cyan-500">
                                <p class="text-[10px] text-gray-400 font-mono uppercase mb-1">Latest_Upload:</p>
                                <p class="text-white text-sm font-bold truncate">{{ $latestBlog->title }}</p>
                            </div>
                        @endif
                    </div>

                    <a href="{{ route('blog.index') }}" class="mt-auto w-full block text-center bg-gray-800 hover:bg-cyan-600 border border-gray-700 hover:border-cyan-500 text-white font-mono text-xs uppercase py-3 transition-all clip-path-slant-btn">
                        Access_Database
                    </a>
                </div>
            </div>

            <!-- 3. TEAM STATUS (Subscription) -->
            @php
                $isActive = ($subscription->status ?? 'inactive') === 'active';
                $statusColor = $isActive ? 'green' : 'yellow';
            @endphp

            <div class="group relative bg-black/60 border border-gray-700 p-1 hover:border-{{ $statusColor }}-500 transition-colors duration-300">
                <div class="absolute top-4 right-4">
                    <svg class="w-8 h-8 text-gray-700 group-hover:text-{{ $statusColor }}-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>

                <div class="bg-gray-900/80 p-6 h-full flex flex-col relative overflow-hidden">
                    <div class="absolute -right-10 -top-10 w-32 h-32 bg-{{ $statusColor }}-500/10 rounded-full blur-2xl group-hover:bg-{{ $statusColor }}-500/20 transition"></div>

                    <h2 class="text-{{ $statusColor }}-500 font-mono text-xs uppercase tracking-widest mb-4 border-b border-gray-800 pb-2">
                        Team_Sponsorship
                    </h2>

                    <div class="mb-6">
                        <div class="flex items-center gap-2 mb-2">
                            <div class="w-2 h-2 rounded-full bg-{{ $statusColor }}-500 {{ $isActive ? 'animate-pulse' : '' }}"></div>
                            <span class="text-xl font-bold text-white uppercase">{{ $subscription->status ?? 'ROOKIE' }}</span>
                        </div>

                        @if($isActive)
                            <p class="text-sm text-gray-400 font-mono">
                                [ ACCESS: UNLIMITED ]<br>
                                Factory Driver status confirmed. All telemetry data available.
                            </p>
                        @else
                            <p class="text-sm text-gray-400 font-mono">
                                [ ACCESS: RESTRICTED ]<br>
                                Running on Free Tier. Upgrade to unlock Premium Build Logs.
                            </p>
                        @endif
                    </div>

                    <a href="{{ route('blog.index') }}" class="mt-auto w-full block text-center bg-gray-800 hover:bg-{{ $statusColor }}-600 border border-gray-700 hover:border-{{ $statusColor }}-500 text-white font-mono text-xs uppercase py-3 transition-all clip-path-slant-btn">
                        {{ $isActive ? 'Enter_Paddock' : 'Upgrade_Status' }}
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>

<style>
    .clip-path-slant-btn {
        clip-path: polygon(5% 0, 100% 0, 95% 100%, 0% 100%);
    }
</style>
@endsection