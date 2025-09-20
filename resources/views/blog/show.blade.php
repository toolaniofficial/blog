@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    {{-- Post Header --}}
    <header class="mb-8">
        <h1 class="text-3xl sm:text-4xl font-bold text-indigo-600 mb-2">{{ $post->title }}</h1>
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between text-gray-500 text-sm sm:text-base mb-4">
            <div class="flex items-center gap-2">
                <span>{{ $post->published_at ? $post->published_at->format('M d, Y') : 'Unpublished' }}</span>
                <span>•</span>
                <span>By <strong>{{ $post->user->name }}</strong></span>
            </div>
            <div class="flex items-center gap-4 mt-2 sm:mt-0">
                {{-- <span>{{ $post->comments_count ?? 0 }} Comments</span>
                <span>{{ $post->shares_count ?? 0 }} Shares</span> --}}

            </div>
        </div>
    </header>

    {{-- Featured Image --}}
    @if($post->image)
        <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" class="w-full rounded-lg shadow mb-8">
    @endif

    {{-- Categories & Tags --}}
    <div class="flex flex-wrap gap-2 mb-4">
        @foreach($post->categories as $category)
            <span class="text-xs sm:text-sm bg-indigo-100 text-indigo-700 px-4 py-2 rounded-full">{{ $category->name }}</span>
        @endforeach
        @foreach($post->tags as $tag)
            <span class="text-xs sm:text-sm bg-green-100 text-gray-700 px-4 py-2 rounded-full">#{{ $tag->name }}</span>
        @endforeach
    </div>

    {{-- Post Body --}}
    <article class="prose prose-indigo max-w-none mb-12">
        {!! $post->body !!}
    </article>

    {{-- Similar Posts --}}
    <x-similarPosts :similar-posts="$similarPosts" />

    {{-- Comments Section --}}
    <x-comments :post="$post" />


</div>
@endsection
