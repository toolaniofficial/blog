@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto py-12 px-4">
    <h1 class="text-3xl font-bold mb-6">Search Results for "{{ $query }}"</h1>

    {{-- Projects --}}
    @if($projects->count())
        <h2 class="text-2xl font-semibold mb-4">Projects</h2>
        <ul class="mb-8">
            @foreach($projects as $project)
                <li class="mb-2">
                    <a href="{{ route('projects.show', $project->slug) }}" class="text-indigo-600 hover:underline">
                        {{ $project->title }}
                    </a>
                </li>
            @endforeach
        </ul>
    @endif

    {{-- Blog Posts --}}
    @if($posts->count())
        <h2 class="text-2xl font-semibold mb-4">Blog Posts</h2>
        <ul class="mb-8">
            @foreach($posts as $post)
                <li class="mb-2">
                    <a href="{{ route('blog.show', $post->slug) }}" class="text-indigo-600 hover:underline">
                        {{ $post->title }}
                    </a>
                </li>
            @endforeach
        </ul>
    @endif

    @if(!$projects->count() && !$posts->count())
        <p>No results found.</p>
    @endif
</div>
@endsection
