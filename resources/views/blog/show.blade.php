@extends('layouts.app')

@section('title', $blog->title)

@section('content')
<div class="min-h-screen bg-gray-900 text-gray-100 font-sans selection:bg-indigo-500 selection:text-white pb-20">

    <!-- 1. Hero Header -->
    <div class="relative h-[50vh] w-full overflow-hidden">
        <img src="{{ $blog->image_url }}" alt="{{ $blog->title }}" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-gray-900/60 to-transparent"></div>
        
        <div class="absolute bottom-0 left-0 w-full p-6 md:p-12 max-w-5xl mx-auto">
            <!-- Category Badge -->
            <span class="px-3 py-1 bg-indigo-600 text-white text-xs font-bold uppercase tracking-wider rounded-full mb-4 inline-block">
                {{ $blog->category }}
            </span>

            <!-- Title -->
            <h1 class="text-4xl md:text-6xl font-black text-white leading-tight mb-4 shadow-sm">
                {{ $blog->title }}
            </h1>

            <!-- Metadata -->
            <div class="flex items-center gap-4 text-gray-300 text-sm">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-full bg-gray-700 flex items-center justify-center font-bold text-xs">
                        {{ substr($blog->author->name ?? 'A', 0, 1) }}
                    </div>
                    <span>{{ $blog->author->name ?? 'Admin' }}</span>
                </div>
                <span>•</span>
                <span>{{ $blog->created_at->format('M d, Y') }}</span>
                
                @if($blog->premium)
                    <span class="flex items-center gap-1 text-green-400 bg-green-500/10 px-2 py-0.5 rounded border border-green-500/30">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Purchased
                    </span>
                @endif
            </div>
        </div>
    </div>

    <!-- 2. Main Content Area -->
    <div class="max-w-4xl mx-auto px-6 mt-12">
        
        @if(session('success'))
            <div class="mb-8 p-4 bg-green-500/10 border border-green-500 text-green-400 rounded-xl flex items-center gap-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                {{ session('success') }}
            </div>
        @endif

        <!-- Article Body -->
        <article class="prose prose-lg prose-invert max-w-none">
            {{-- Assuming content allows HTML, use {!! !!}. If plain text, use {{ }} --}}
            <div class="text-gray-300 leading-relaxed space-y-6 text-lg">
                {!! nl2br(e($blog->content)) !!} 
            </div>
        </article>

        <!-- Author Bio / Footer -->
        <div class="mt-16 pt-8 border-t border-gray-800 flex items-center justify-between">
            <a href="{{ route('blog.index') }}" class="text-gray-400 hover:text-white flex items-center gap-2 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Back to Blog
            </a>
            <div class="flex gap-4">
                <!-- Social Share buttons placeholder -->
                <button class="w-10 h-10 rounded-full bg-gray-800 hover:bg-indigo-600 flex items-center justify-center transition text-white">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg>
                </button>
            </div>
        </div>

    </div>
</div>
@endsection