@extends('layouts.app')

@section('title', 'Blog Posts')

@section('content')
<div class="min-h-screen bg-gray-900 py-12 px-4 sm:px-6 lg:px-8">
    
    <!-- Header -->
    <div class="text-center mb-10">
        <h1 class="text-4xl md:text-5xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-yellow-400 to-yellow-600 mb-4">
            
        </h1>
        <p class="text-gray-400 text-lg">
            Trending Insights for Motorsports and  Insane Builds .
        </p>

        <!-- Category Filter Buttons -->
        <div class="flex flex-wrap justify-center gap-4 mt-8">
            <a href="{{ route('blog.index') }}" class="px-4 py-2 rounded-full text-sm font-bold {{ request('category') ? 'bg-gray-800 text-gray-300' : 'bg-yellow-500 text-gray-900' }}">All</a>
            <a href="{{ route('blog.index', ['category' => 'Merch']) }}" class="px-4 py-2 rounded-full text-sm font-bold {{ request('category') == 'Merch' ? 'bg-pink-500 text-white' : 'bg-gray-800 text-gray-300 hover:bg-gray-700' }}">Merch</a>
            <a href="{{ route('blog.index', ['category' => 'Garage']) }}" class="px-4 py-2 rounded-full text-sm font-bold {{ request('category') == 'Garage' ? 'bg-blue-500 text-white' : 'bg-gray-800 text-gray-300 hover:bg-gray-700' }}">Garage</a>
            <a href="{{ route('blog.index', ['category' => 'Cars']) }}" class="px-4 py-2 rounded-full text-sm font-bold {{ request('category') == 'Cars' ? 'bg-red-500 text-white' : 'bg-gray-800 text-gray-300 hover:bg-gray-700' }}">Cars</a>
        </div>
    </div>

    <!-- Blog Grid -->
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-7xl mx-auto">
        @forelse($blogs as $blog)
            <div class="bg-gray-800 rounded-2xl overflow-hidden shadow-lg hover:scale-[1.02] transition-transform duration-300 border border-gray-700 flex flex-col h-full">
                
                <!-- Image -->
                <div class="relative h-48 overflow-hidden">
                    <img src="{{ $blog->image_url }}" alt="{{ $blog->title }}" class="w-full h-full object-cover">
                    
                    <!-- Category Badge -->
                    <div class="absolute top-4 left-4 px-3 py-1 rounded-full text-xs font-bold text-white uppercase shadow-md
                        {{ match($blog->category) {
                            'Merch' => 'bg-pink-500',
                            'Garage'  => 'bg-blue-500',
                            'Cars'  => 'bg-red-500',
                            default => 'bg-gray-600'
                        } }}">
                        {{ $blog->category }}
                    </div>

                    @if($blog->premium)
                        <div class="absolute top-4 right-4 bg-yellow-500 text-black px-2 py-1 rounded text-xs font-bold uppercase">
                            Premium
                        </div>
                    @endif
                </div>

                <!-- Content -->
                <div class="p-6 flex-1 flex flex-col">
                    <h2 class="text-xl font-bold mb-3 text-white">{{ $blog->title }}</h2>
                    <p class="text-gray-400 text-sm mb-4 line-clamp-3 flex-grow">
                        {{ \Illuminate\Support\Str::limit($blog->content, 100) }}
                    </p>

                    <a href="{{ route('blog.show', $blog->id) }}" class="inline-flex items-center text-yellow-400 hover:text-yellow-300 font-semibold mt-auto">
                        Read Article →
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-20">
                <p class="text-gray-500 text-xl">No blogs found.</p>
                <a href="{{ route('blog.index') }}" class="text-indigo-400 hover:underline mt-2 inline-block">Clear Filters</a>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-12">
        {{ $blogs->appends(request()->query())->links() }}
    </div>
</div>
@endsection