@extends('layouts.app')

@section('title', 'ESTABLISH_UPLINK // CONTACT')

@section('content')
<div class="relative min-h-screen flex items-center justify-center py-20 px-4 sm:px-6 lg:px-8 overflow-hidden">

    <!-- Background Grid / Decoration -->
    <div class="absolute inset-0 z-0 opacity-10" 
         style="background-image: radial-gradient(#333 1px, transparent 1px); background-size: 30px 30px;">
    </div>
    
    <!-- Floating Gradient Blobs -->
    <div class="absolute top-10 left-10 w-72 h-72 bg-purple-600/20 rounded-full blur-[80px] pointer-events-none"></div>
    <div class="absolute bottom-10 right-10 w-72 h-72 bg-pink-600/20 rounded-full blur-[80px] pointer-events-none"></div>

    <div class="relative z-10 w-full max-w-4xl">
        
        <!-- Header Text -->
        <div class="text-center mb-12">
            <h2 class="text-pink-500 font-mono text-sm tracking-[0.3em] uppercase mb-2 animate-pulse">
                // SECURE_CONNECTION_ESTABLISHED
            </h2>
            <h1 class="text-4xl md:text-5xl font-black text-white italic tracking-tighter mb-4">
                INITIATE <span class="text-transparent bg-clip-text bg-gradient-to-r from-pink-500 to-cyan-400">CONTACT</span>
            </h1>
            <p class="text-gray-400 font-mono text-sm max-w-lg mx-auto">
                Have a build to showcase? Found a bug in the matrix? 
                Send transmission below. Response time: &lt; 24HRS.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-5 gap-8 bg-black/80 backdrop-blur-xl border border-gray-800 rounded-xl overflow-hidden shadow-2xl">
            
            <!-- Left Column: Visual / Info -->
            <div class="lg:col-span-2 bg-gray-900/50 p-8 border-r border-gray-800 flex flex-col justify-between">
                <div>
                    <h3 class="text-white font-bold font-mono uppercase mb-6 border-b border-gray-700 pb-2">
                        System_Info
                    </h3>
                    
                    <div class="space-y-6 font-mono text-xs">
                        <div>
                            <p class="text-gray-500 mb-1">EMAIL_PROTOCOL</p>
                            <a href="mailto:Joy@c0d3garage.com" class="text-cyan-400 hover:text-white transition">Joy@c0d3garage.com</a>
                        </div>
                        <div>
                            <p class="text-gray-500 mb-1">HQ_COORDINATES</p>
                            <p class="text-white">35.6762° N, 139.6503° E</p>
                            <p class="text-gray-600">TOKYO, JP</p>
                        </div>
                        <div>
                            <p class="text-gray-500 mb-1">STATUS</p>
                            <span class="inline-flex items-center text-green-400">
                                <span class="w-2 h-2 bg-green-500 rounded-full mr-2 animate-pulse"></span>
                                ACCEPTING_TRAFFIC
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Decorative ASCII or Barcode -->
                <div class="mt-8 opacity-30">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/4/4e/QR_Code_Structure_Example_3.png" 
                         class="w-24 h-24 filter invert" alt="QR">
                </div>
            </div>

            <!-- Right Column: The Form -->
            <div class="lg:col-span-3 p-8 lg:p-10">
                
                <!-- Feedback Messages -->
                @if(session('success'))
                    <div class="mb-6 bg-green-900/20 border border-green-500/50 text-green-400 px-4 py-3 rounded font-mono text-xs flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        TRANSMISSION_SENT_SUCCESSFULLY
                    </div>
                @endif

                <form action="{{ route('contact.store') }}" method="POST" class="space-y-6">
                    @csrf
                    
                    <!-- Name Input -->
                    <div class="group">
                        <label class="block text-xs font-mono text-pink-500 mb-2 uppercase tracking-wide group-focus-within:text-white transition-colors">
                            User_Identity
                        </label>
                        <input type="text" 
                               name="name" 
                               required
                               placeholder="ENTER_NAME"
                               class="w-full bg-black border border-gray-700 text-white px-4 py-3 font-mono text-sm focus:outline-none focus:border-pink-500 focus:ring-1 focus:ring-pink-500 transition-all placeholder-gray-700">
                    </div>

                    <!-- Email Input -->
                    <div class="group">
                        <label class="block text-xs font-mono text-cyan-500 mb-2 uppercase tracking-wide group-focus-within:text-white transition-colors">
                            Return_Address (Email)
                        </label>
                        <input type="email" 
                               name="email" 
                               required
                               placeholder="user@example.com"
                               class="w-full bg-black border border-gray-700 text-white px-4 py-3 font-mono text-sm focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 transition-all placeholder-gray-700">
                    </div>

                    <!-- Message Input -->
                    <div class="group">
                        <label class="block text-xs font-mono text-purple-500 mb-2 uppercase tracking-wide group-focus-within:text-white transition-colors">
                            Data_Packet (Message)
                        </label>
                        <textarea name="message" 
                                  rows="4" 
                                  required
                                  placeholder="TYPE_MESSAGE_HERE..."
                                  class="w-full bg-black border border-gray-700 text-white px-4 py-3 font-mono text-sm focus:outline-none focus:border-purple-500 focus:ring-1 focus:ring-purple-500 transition-all placeholder-gray-700 resize-none"></textarea>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-2">
                        <button type="submit" class="w-full group relative inline-flex items-center justify-center px-8 py-4 font-bold text-white transition-all duration-200 bg-gray-800 font-mono uppercase hover:bg-pink-600 focus:outline-none clip-path-slant">
                            <span class="absolute inset-0 w-full h-full -mt-1 rounded-lg opacity-30 bg-gradient-to-b from-transparent via-transparent to-black"></span>
                            <span class="relative flex items-center gap-2">
                                SEND_TRANSMISSION 
                                <span class="group-hover:translate-x-1 transition-transform">_&gt;</span>
                            </span>
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

<style>
    .clip-path-slant {
        clip-path: polygon(2% 0, 100% 0, 98% 100%, 0% 100%);
    }
</style>
@endsection