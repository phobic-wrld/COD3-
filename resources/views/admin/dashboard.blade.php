@extends('layouts.app')

@section('title', 'COMMAND_CENTER // ADMIN')

@section('content')
<div class="relative min-h-screen py-12 px-4 sm:px-6 lg:px-8 overflow-hidden">

    <!-- HUD Background Lines -->
    <div class="absolute inset-0 z-0 pointer-events-none opacity-20" 
         style="background-image: linear-gradient(0deg, transparent 24%, rgba(236, 72, 153, .3) 25%, rgba(236, 72, 153, .3) 26%, transparent 27%, transparent 74%, rgba(236, 72, 153, .3) 75%, rgba(236, 72, 153, .3) 76%, transparent 77%, transparent), linear-gradient(90deg, transparent 24%, rgba(236, 72, 153, .3) 25%, rgba(236, 72, 153, .3) 26%, transparent 27%, transparent 74%, rgba(236, 72, 153, .3) 75%, rgba(236, 72, 153, .3) 76%, transparent 77%, transparent); background-size: 50px 50px;">
    </div>

    <div class="relative z-10 max-w-7xl mx-auto">
        
        <!-- Header -->
        <div class="flex items-center justify-between mb-12 border-b border-gray-800 pb-6">
            <div>
                <h2 class="text-pink-500 font-mono text-xs tracking-[0.3em] uppercase animate-pulse mb-1">
                    System_Level: Root_Access
                </h2>
                <h1 class="text-4xl md:text-5xl font-black text-white italic tracking-tighter">
                    COMMAND <span class="text-transparent bg-clip-text bg-gradient-to-r from-pink-500 to-purple-600">CENTER</span>
                </h1>
            </div>
            <div class="hidden md:block text-right font-mono text-xs text-gray-500">
                <p>SERVER_UPTIME: 99.9%</p>
                <p>SECURE_CONNECTION</p>
            </div>
        </div>

        <!-- Stats Grid (HUD Style) -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            
            <!-- Users Card -->
            <div class="relative group bg-gray-900 border border-gray-700 p-6 overflow-hidden hover:border-cyan-500 transition-colors duration-300">
                <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-30 transition">
                    <svg class="w-16 h-16 text-cyan-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path></svg>
                </div>
                <p class="text-cyan-500 font-mono text-xs uppercase tracking-widest mb-2">Total_Drivers</p>
                <div class="flex items-baseline gap-2">
                    <span class="text-4xl font-bold text-white font-mono">{{ $usersCount ?? 0 }}</span>
                    <span class="text-xs text-gray-500 font-mono">/ REGISTERED</span>
                </div>
                <!-- Decor Bar -->
                <div class="w-full h-1 bg-gray-800 mt-4 overflow-hidden">
                    <div class="h-full bg-cyan-500 w-3/4"></div>
                </div>
            </div>

            <!-- Bikes Card -->
            <div class="relative group bg-gray-900 border border-gray-700 p-6 overflow-hidden hover:border-pink-500 transition-colors duration-300">
                <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-30 transition">
                    <svg class="w-16 h-16 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>
                <p class="text-pink-500 font-mono text-xs uppercase tracking-widest mb-2">Garage_Inventory</p>
                <div class="flex items-baseline gap-2">
                    <span class="text-4xl font-bold text-white font-mono">{{ $bikesCount ?? 0 }}</span>
                    <span class="text-xs text-gray-500 font-mono">/ UNITS</span>
                </div>
                <div class="w-full h-1 bg-gray-800 mt-4 overflow-hidden">
                    <div class="h-full bg-pink-500 w-1/2"></div>
                </div>
            </div>

            <!-- System Status -->
            <div class="relative group bg-gray-900 border border-gray-700 p-6 overflow-hidden hover:border-green-500 transition-colors duration-300">
                <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-30 transition">
                    <svg class="w-16 h-16 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <p class="text-green-500 font-mono text-xs uppercase tracking-widest mb-2">System_Health</p>
                <div class="flex items-baseline gap-2">
                    <span class="text-4xl font-bold text-white font-mono">100%</span>
                    <span class="text-xs text-gray-500 font-mono">/ OPTIMAL</span>
                </div>
                <div class="w-full h-1 bg-gray-800 mt-4 overflow-hidden">
                    <div class="h-full bg-green-500 w-full animate-pulse"></div>
                </div>
            </div>

        </div>

        <!-- Main Interface Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Quick Actions Panel -->
            <div class="lg:col-span-1 bg-black/60 border border-gray-800 p-6 backdrop-blur-sm">
                <h3 class="text-white font-bold font-mono uppercase mb-6 border-l-4 border-pink-500 pl-3">
                    Tactical_Ops
                </h3>
                <div class="space-y-4">
                    <a href="{{ route('admin.bikes.create') }}" class="group block w-full relative overflow-hidden bg-gray-800 p-4 hover:bg-pink-900/20 border border-gray-700 hover:border-pink-500 transition-all clip-path-slant-sm">
                        <div class="flex justify-between items-center relative z-10">
                            <span class="font-mono text-sm text-gray-300 group-hover:text-white font-bold">+ ADD_NEW_BIKE</span>
                            <span class="text-pink-500 opacity-0 group-hover:opacity-100 transition">-></span>
                        </div>
                    </a>

                    <a href="{{ route('admin.users.index') }}" class="group block w-full relative overflow-hidden bg-gray-800 p-4 hover:bg-cyan-900/20 border border-gray-700 hover:border-cyan-500 transition-all clip-path-slant-sm">
                        <div class="flex justify-between items-center relative z-10">
                            <span class="font-mono text-sm text-gray-300 group-hover:text-white font-bold">MANAGE_DRIVERS</span>
                            <span class="text-cyan-500 opacity-0 group-hover:opacity-100 transition">-></span>
                        </div>
                    </a>

                    <a href="{{ route('home') }}" class="group block w-full relative overflow-hidden bg-gray-800 p-4 hover:bg-gray-700 border border-gray-700 hover:border-white transition-all clip-path-slant-sm">
                        <div class="flex justify-between items-center relative z-10">
                            <span class="font-mono text-sm text-gray-300 group-hover:text-white font-bold">VIEW_FRONTEND</span>
                            <span class="text-white opacity-0 group-hover:opacity-100 transition">-></span>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Recent Activity Feed (Using Recent Bikes) -->
            <div class="lg:col-span-2 bg-black/60 border border-gray-800 p-6 backdrop-blur-sm">
                <div class="flex justify-between items-center mb-6 border-l-4 border-cyan-500 pl-3">
                    <h3 class="text-white font-bold font-mono uppercase">Recent_Inventory_Logs</h3>
                    <a href="{{ route('admin.bikes.index') }}" class="text-[10px] text-cyan-500 font-mono hover:text-white transition">VIEW_ALL >></a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="text-[10px] text-gray-500 font-mono uppercase tracking-widest border-b border-gray-800">
                                <th class="pb-3 pl-2">Asset_Name</th>
                                <th class="pb-3">Brand</th>
                                <th class="pb-3">Value</th>
                                <th class="pb-3 text-right pr-2">Status</th>
                            </tr>
                        </thead>
                        <tbody class="font-mono text-xs">
                            @forelse($recentBikes ?? [] as $bike)
                            <tr class="border-b border-gray-800/50 hover:bg-white/5 transition">
                                <td class="py-3 pl-2 text-white font-bold">{{ $bike->name }}</td>
                                <td class="py-3 text-gray-400">{{ $bike->brand }}</td>
                                <td class="py-3 text-pink-500">${{ number_format($bike->price) }}</td>
                                <td class="py-3 text-right pr-2">
                                    <span class="inline-block px-2 py-0.5 bg-green-900/30 text-green-400 border border-green-800 rounded-sm">ACTIVE</span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="py-6 text-center text-gray-600 italic">No assets found in database.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

    </div>
</div>

<style>
    .clip-path-slant-sm {
        clip-path: polygon(0 0, 100% 0, 100% 85%, 95% 100%, 0 100%);
    }
</style>
@endsection