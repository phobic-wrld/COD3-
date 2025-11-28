@extends('layouts.app')

@section('title', 'DATABASE // USER_MANAGEMENT')

@section('content')
<div class="relative min-h-screen py-12 px-4 sm:px-6 lg:px-8">
    
    <!-- Background Decor -->
    <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-indigo-600/10 rounded-full blur-[120px] pointer-events-none"></div>

    <div class="max-w-7xl mx-auto relative z-10">
        
        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-end mb-10 border-b border-gray-800 pb-6">
            <div>
                <div class="flex items-center gap-2 mb-2">
                    <span class="w-3 h-3 bg-pink-500 rounded-sm animate-pulse"></span>
                    <span class="text-pink-500 font-mono text-xs tracking-[0.2em] uppercase">Admin_Console // Level 5</span>
                </div>
                <h1 class="text-4xl md:text-5xl font-black text-white italic tracking-tighter">
                    DRIVER <span class="text-transparent bg-clip-text bg-gradient-to-r from-pink-500 to-cyan-400">REGISTRY</span>
                </h1>
            </div>
            <div class="mt-4 md:mt-0 text-right">
                <p class="text-gray-500 font-mono text-xs">TOTAL_ENTRIES</p>
                <p class="text-3xl font-bold text-white font-mono">{{ $users->count() }}</p>
            </div>
        </div>

        <!-- Terminal Table Container -->
        <div class="bg-black/80 backdrop-blur-xl border border-gray-800 rounded-xl overflow-hidden shadow-[0_0_40px_rgba(0,0,0,0.5)]">
            
            <!-- Terminal Header Bar -->
            <div class="bg-gray-900/80 px-4 py-2 border-b border-gray-800 flex items-center justify-between">
                <div class="flex gap-2">
                    <div class="w-3 h-3 rounded-full bg-red-500/50"></div>
                    <div class="w-3 h-3 rounded-full bg-yellow-500/50"></div>
                    <div class="w-3 h-3 rounded-full bg-green-500/50"></div>
                </div>
                <div class="text-[10px] text-gray-500 font-mono">/var/www/garage/users.db</div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-900/30 text-[10px] uppercase tracking-widest font-mono text-gray-400 border-b border-gray-800">
                            <th class="px-6 py-4">Identity</th>
                            <th class="px-6 py-4">Comms_Channel (Email)</th>
                            <th class="px-6 py-4">Clearance_Level</th>
                            <th class="px-6 py-4">Reg_Date</th>
                            <th class="px-6 py-4 text-right">Protocols</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-800 font-mono text-sm">
                        @foreach($users as $user)
                        <tr class="group hover:bg-gray-900/50 transition-colors duration-200">
                            
                            <!-- Name & Avatar -->
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="h-10 w-10 flex-shrink-0">
                                        <img class="h-10 w-10 rounded border border-gray-600 group-hover:border-pink-500 transition-colors" 
                                             src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=000&color={{ $user->role === 'admin' ? 'ec4899' : '22d3ee' }}" 
                                             alt="">
                                    </div>
                                    <div class="ml-4">
                                        <div class="font-bold text-white group-hover:text-pink-400 transition-colors">{{ $user->name }}</div>
                                        <div class="text-[10px] text-gray-600">ID: #{{ str_pad($user->id, 4, '0', STR_PAD_LEFT) }}</div>
                                    </div>
                                </div>
                            </td>

                            <!-- Email -->
                            <td class="px-6 py-4">
                                <span class="text-gray-400">{{ $user->email }}</span>
                            </td>

                            <!-- Role / Clearance -->
                            <td class="px-6 py-4">
                                <form method="POST" action="{{ route('admin.users.update', $user->id) }}">
                                    @csrf
                                    @method('PATCH')
                                    <!-- Use standard Laravel Resource route 'update' -->
                                    <div class="relative w-32">
                                        <select name="role" 
                                                onchange="this.form.submit()" 
                                                class="w-full appearance-none bg-black border {{ $user->role === 'admin' ? 'border-pink-500 text-pink-500' : 'border-cyan-600 text-cyan-500' }} text-xs font-bold rounded px-3 py-1 focus:outline-none focus:ring-1 focus:ring-white cursor-pointer hover:bg-gray-900 transition-colors">
                                            <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>USER</option>
                                            <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>ADMIN</option>
                                        </select>
                                        <!-- Custom Arrow -->
                                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-500">
                                            <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                                        </div>
                                    </div>
                                </form>
                            </td>

                            <!-- Date -->
                            <td class="px-6 py-4 text-gray-500 text-xs">
                                {{ $user->created_at->format('Y-m-d') }}
                                <span class="block text-[10px] opacity-50">{{ $user->created_at->format('H:i:s') }}</span>
                            </td>

                            <!-- Actions -->
                            <td class="px-6 py-4 text-right">
                                <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}" onsubmit="return confirm('WARNING: IRREVERSIBLE ACTION.\nConfirm termination of user database entry?');">
                                    @csrf
                                    @method('DELETE')
                                    <!-- Use standard Laravel Resource route 'destroy' -->
                                    <button type="submit" class="group/btn relative inline-flex items-center justify-center px-4 py-1.5 overflow-hidden font-mono font-medium tracking-tighter text-white bg-gray-800 rounded-sm hover:bg-red-600 transition-colors duration-300">
                                        <span class="absolute w-0 h-0 transition-all duration-500 ease-out bg-red-500 rounded-full group-hover/btn:w-56 group-hover/btn:h-56 opacity-10"></span>
                                        <span class="relative flex items-center gap-2 text-xs">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            TERMINATE
                                        </span>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Terminal Footer -->
            @if(method_exists($users, 'links'))
            <div class="border-t border-gray-800 px-6 py-4 bg-gray-900/30">
                {{ $users->links() }}