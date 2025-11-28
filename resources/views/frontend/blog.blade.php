@extends('layouts.app')

@section('title', "C0d3 R3RTR0's Culture")

@section('content')
<div class="min-h-screen bg-gray-900 text-gray-200 py-12 px-4 sm:px-6 lg:px-8 relative overflow-hidden">
    
    <!-- Backgrounds -->
    <div class="absolute top-0 left-1/4 w-96 h-96 bg-indigo-500/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-pink-500/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-7xl mx-auto mb-16 space-y-8 relative z-10">
        <div class="text-center space-y-4">
            <h1 class="text-4xl md:text-6xl font-extrabold tracking-tight">
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-400 to-orange-500">
                 Insights
                </span>
            </h1>
            <p class="text-lg text-gray-400 max-w-2xl mx-auto">
                All insights on <span class="text-white">Builds</span>, <span class="text-white">Merch</span>, and <span class="text-white">R3TR0 World</span>.
            </p>
        </div>
    </div>

    <!-- Dynamic Grid -->
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-7xl mx-auto relative z-10">
        
        @forelse($blogs as $post)
            <article class="group bg-gray-800/80 backdrop-blur border border-gray-700 rounded-2xl overflow-hidden shadow-xl hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 flex flex-col h-full">
                
                <!-- Image -->
                <div class="relative h-56 overflow-hidden">
                    <img src="{{ $post->image_url }}" alt="{{ $post->title }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                    
                    <!-- Dynamic Badge Color -->
                    <div class="absolute top-4 left-4 text-white text-xs font-bold px-3 py-1 rounded-full shadow-lg backdrop-blur-sm
                        {{ match($post->category) {
                            'Merch' => 'bg-purple-500/90',
                            'Garage'  => 'bg-blue-500/90',
                            'Cars'  => 'bg-red-500/90',
                            default => 'bg-gray-600/90'
                        } }}">
                        {{ strtoupper($post->category) }}
                    </div>
                </div>

                <!-- Content -->
                <div class="p-6 flex-1 flex flex-col">
                    <div class="flex items-center text-xs text-gray-400 mb-3 space-x-2">
                        <span>{{ $post->created_at->format('M d, Y') }}</span>
                    </div>

                    <!-- Title with dynamic hover color -->
                    <h2 class="text-xl font-bold text-white mb-3 transition-colors
                        {{ match($post->category) {
                            'Merch' => 'group-hover:text-pink-400',
                            'Garage'  => 'group-hover:text-blue-400',
                            'Cars'  => 'group-hover:text-red-400',
                            default => 'group-hover:text-indigo-400'
                        } }}">
                        {{ $post->title }}
                    </h2>

                    <p class="text-gray-400 text-sm leading-relaxed mb-4 flex-grow line-clamp-3">
                        {{ Str::limit($post->content, 120) }}
                    </p>

                    <a href="{{ route('blog.show', $post->id) }}" class="inline-flex items-center text-sm font-semibold transition
                        {{ match($post->category) {
                            'Merch' => 'text-pink-400 hover:text-pink-300',
                            'Build'  => 'text-blue-400 hover:text-blue-300',
                            'Cars'  => 'text-red-400 hover:text-red-300',
                            default => 'text-indigo-400 hover:text-indigo-300'
                        } }}">
                        Read Article <span class="ml-2 group-hover:translate-x-1 transition-transform">→</span>
                    </a>
                </div>
            </article>
        @empty
            <div class="col-span-3 text-center py-20">
                <p class="text-gray-500 text-xl">No articles found yet.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-10">
        {{ $blogs->links() }}
    </div>
</div>
@endsection