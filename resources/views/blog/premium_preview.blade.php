@extends('layouts.app')

@section('title', 'Unlock Premium Content - ' . $blog->title)

@section('content')
<div class="relative min-h-screen bg-[#0B0C10] text-white overflow-hidden font-sans selection:bg-yellow-500 selection:text-black">
    
    <!-- Background Elements -->
    <div class="absolute top-0 left-1/4 w-96 h-96 bg-purple-600/20 rounded-full blur-[120px] pointer-events-none"></div>
    <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-yellow-500/10 rounded-full blur-[120px] pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-20 relative z-10">
        
        <div class="grid lg:grid-cols-2 gap-12 lg:gap-20 items-center">
            
            <!-- LEFT COLUMN: Visual Preview -->
            <div class="relative group perspective-1000">
                <!-- Floating Badge -->
                <div class="absolute -top-6 -left-6 z-30 animate-bounce-slow">
                    <div class="bg-gradient-to-r from-yellow-400 to-orange-500 text-black font-black text-xs uppercase tracking-widest py-2 px-4 rounded-full shadow-lg shadow-yellow-500/20 flex items-center gap-2 border-2 border-black">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z"/></svg>
                        Ealy Merch Access
                    </div>
                </div>

                <!-- The Image Card -->
                <div class="relative rounded-3xl overflow-hidden shadow-2xl border border-gray-800 bg-gray-900 transform transition-all duration-500 group-hover:rotate-y-2 group-hover:scale-[1.02]">
                    <!-- Blur Overlay -->
                    <div class="absolute inset-0 backdrop-blur-[6px] bg-black/40 z-20 flex flex-col items-center justify-center text-center p-6">
                        <div class="bg-black/60 border border-gray-700 p-4 rounded-full mb-4 shadow-2xl">
                            <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        </div>
                        <p class="text-lg font-medium text-gray-200">This section is locked</p>
                        <p class="text-sm text-gray-500 mt-1">Purchase to reveal merch drop</p>
                    </div>

                    <img src="{{ $blog->image_url }}" alt="{{ $blog->title }}" class="w-full h-[500px] object-cover opacity-60 grayscale-[30%]">
                    
                    <!-- Bottom Gradient -->
                    <div class="absolute bottom-0 left-0 right-0 h-40 bg-gradient-to-t from-[#0B0C10] to-transparent z-10"></div>
                </div>
            </div>

            <!-- RIGHT COLUMN: Sales Copy & Payment -->
            <div class="space-y-8">
                
                <div class="space-y-4">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-lg bg-purple-500/10 border border-purple-500/20 text-purple-400 text-sm font-medium">
                        <span class="relative flex h-2 w-2">
                          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-purple-400 opacity-75"></span>
                          <span class="relative inline-flex rounded-full h-2 w-2 bg-purple-500"></span>
                        </span>
                        Exclusive Access
                    </div>
                    
                    <h1 class="text-4xl md:text-6xl font-black leading-tight text-transparent bg-clip-text bg-gradient-to-r from-white via-gray-200 to-gray-500">
                        {{ $blog->title }}
                    </h1>
                    
                    <p class="text-lg text-gray-400 leading-relaxed border-l-4 border-yellow-500 pl-6">
                        "{{ Str::limit(strip_tags($blog->content), 150) }}"
                    </p>
                </div>

                <!-- Features List -->
                <ul class="space-y-3 text-gray-300">
                    <li class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span>Full investigative report & data analysis</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span>High-resolution technical schematics</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span>First access to this Merch</span>
                    </li>
                </ul>

                <!-- Payment Section -->
                <div class="bg-gray-800/40 border border-gray-700 rounded-2xl p-6 backdrop-blur-sm shadow-xl">
                    <div class="flex flex-col sm:flex-row items-center justify-between gap-6 mb-6">
                        <div>
                            <p class="text-sm text-gray-400 uppercase tracking-wider font-semibold">One-time payment</p>
                            <div class="flex items-baseline gap-1">
                                <span class="text-4xl font-bold text-white">$10.99</span>
                                <span class="text-sm text-gray-500 line-through">$8.78</span>
                            </div>
                        </div>
                        <div class="text-right">
                             <!-- Stripe Badge -->
                             <div class="h-8 bg-[#635BFF] px-3 rounded flex items-center justify-center shadow-lg">
                                <span class="text-white font-bold tracking-tight italic">Stripe</span>
                             </div>
                        </div>
                    </div>

                    <!-- Alerts -->
                    @if(session('error'))
                        <div class="mb-4 p-4 bg-red-500/10 border border-red-500/50 rounded-xl flex items-center gap-3 text-red-400 text-sm">
                            {{ session('error') }}
                        </div>
                    @endif

                    <!-- STRIPE CHECKOUT FORM -->
                    <!-- Notice the route: stripe.checkout -->
                    <form action="{{ route('stripe.checkout', $blog->id) }}" method="POST">
                        @csrf
                        <button type="submit" 
                            class="relative w-full group overflow-hidden rounded-xl bg-gradient-to-r from-[#635BFF] to-[#8075FF] px-8 py-4 font-bold text-white shadow-lg transition-all duration-300 hover:scale-[1.02] hover:shadow-purple-500/30 active:scale-95">
                            
                            <!-- Shine Effect -->
                            <div class="absolute inset-0 -translate-x-full bg-gradient-to-r from-transparent via-white/20 to-transparent animate-[shine_2s_infinite]"></div>
                            
                            <span class="relative flex items-center justify-center gap-2 text-lg">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M13.976 9.15c-2.172-.806-3.356-1.426-3.356-2.915 0-1.17.891-1.89 2.326-1.89 1.404 0 2.397.966 2.397.966l1.292-2.178S14.885 2 12.934 2c-2.647 0-4.923 1.804-4.923 4.956 0 3.581 3.272 4.392 5.706 5.256 2.435.863 2.528 2.15 2.528 2.914 0 1.238-.912 2.211-2.697 2.211-1.71 0-2.856-1.145-2.856-1.145l-1.39 2.252s1.46 1.556 4.315 1.556c2.924 0 5.168-1.818 5.168-5.188 0-3.678-3.053-4.745-5.109-5.66z"/></svg>
                                Pay Securely with Card
                            </span>
                        </button>
                    </form>
                    
                    <div class="mt-4 flex items-center justify-center gap-2 text-xs text-gray-500">
                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 10.99h7c-.53 4.12-3.28 7.79-7 8.94V12H5V6.3l7-3.11v8.8z"/></svg>
                        Encrypted 256-bit SSL payment
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>

<style>
    @keyframes shine {
        0% { transform: translateX(-100%); }
        100% { transform: translateX(100%); }
    }
    .perspective-1000 {
        perspective: 1000px;
    }
    .rotate-y-2 {
        transform: rotateY(2deg);
    }
    .animate-bounce-slow {
        animation: bounce 3s infinite;
    }
</style>
@endsection