@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto">
    @if($project->image)
        <img src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->title }}" class="rounded-lg shadow mb-6">
    @endif
    <h1 class="text-4xl font-bold text-indigo-600 mb-4">{{ $project->title }}</h1>
    <p class="text-gray-700 leading-relaxed mb-6">{{ $project->description }}</p>

    @if($project->technologies)
        <p class="mb-4"><span class="font-semibold">Technologies:</span> {{ $project->technologies }}</p>
    @endif

    @if($project->url)
        <a href="{{ $project->url }}" target="_blank" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700">View Project</a>
    @endif
</div>
@endsection
