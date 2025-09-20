@extends('layouts.app')

@section('content')
<div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8 gap-4">
    <h1 class="text-3xl font-bold text-indigo-600">Projects</h1>

    <!-- Search Component -->
    <x-search />
</div>

<div class="grid md:grid-cols-3 gap-8" id="projects-grid">
    @foreach($projects as $project)
        <div class="project-card bg-white rounded-lg shadow hover:shadow-lg transition">
            @if($project->image)
                <img src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->title }}" class="rounded-t-lg">
            @endif
            <div class="p-6">
                <h2 class="text-xl font-semibold text-gray-800 mb-2">{{ $project->title }}</h2>
                <p class="text-gray-600 text-sm mb-4">{{ Str::limit($project->description, 100) }}</p>
                <a href="{{ route('projects.show', $project) }}" class="text-indigo-600 font-medium hover:underline">Read more →</a>
            </div>
        </div>
    @endforeach
</div>
@endsection
