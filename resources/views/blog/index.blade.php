@extends('layouts.app')

@section('content')
<div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8 gap-4">
    <h1 class="text-3xl font-bold text-indigo-600">Blog</h1>

    <!-- Search Component -->
    <x-search />
</div>

{{-- blog filter component --}}
<x-blogFilter
    :categories="$categories"
    :tags="$tags"
    :authors="$authors"
/>

<div class="space-y-8">
    @foreach($posts as $post)
        <div class="bg-white rounded-lg shadow hover:shadow-lg transition overflow-hidden flex flex-col md:flex-row gap-6 p-6">
            <!-- Post Image -->
            @if($post->image)
                <div class="flex-shrink-0 md:w-1/3">
                    <img src="{{ asset('storage/' . $post->image) }}"
                         alt="{{ $post->title }}"
                         class="w-full h-48 md:h-full object-cover rounded-lg">
                </div>
            @endif

            <!-- Post Content -->
            <div class="flex-1 flex flex-col justify-between">
                <div>
                    <!-- Title (Clickable) -->
                    <h2 class="text-2xl font-semibold text-gray-800 mb-2 hover:text-indigo-600 transition">
                        <a href="{{ route('blog.show', $post) }}">
                            {{ $post->title }}
                        </a>
                    </h2>

                    <!-- Meta -->
                    <div class="flex flex-col sm:flex-row sm:items-center space-x-2 text-gray-500 text-sm mb-3">
                        <span class="mt-1 sm:mt-0">By <strong>{{ $post->user->name ?? 'Unknown' }}</strong></span>
                        <span>{{ $post->published_at->format('M d, Y') }}</span>
                    </div>

                    <!-- Categories & Tags -->
                    <div class="flex flex-wrap gap-2 mb-3">
                        @foreach($post->categories as $category)
                            <span class="text-xs bg-indigo-100 text-indigo-700 px-2 py-1 rounded-full">{{ $category->name }}</span>
                        @endforeach
                        @foreach($post->tags as $tag)
                            <span class="text-xs bg-gray-100 text-gray-700 px-2 py-1 rounded-full">#{{ $tag->name }}</span>
                        @endforeach
                    </div>

                    <!-- Excerpt -->
                    <p class="text-gray-600 mb-4 line-clamp-4">{{ $post->excerpt ?? Str::limit(strip_tags($post->body), 150) }}</p>
                </div>

                <!-- Read More -->
                <div>
                    <a href="{{ route('blog.show', $post) }}"
                       class="inline-block text-indigo-600 font-medium hover:underline">Read more →</a>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="mt-8">
    {{ $posts->links() }}
</div>
@endsection
