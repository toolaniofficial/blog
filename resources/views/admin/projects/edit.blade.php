@extends('layouts.admin')

@section('title', 'Edit Project')

@section('content')
<h1 class="text-2xl font-bold text-indigo-600 mb-6">Edit Project</h1>

{{-- Validation Errors --}}
@if($errors->any())
    <div class="bg-red-100 text-red-800 px-4 py-3 rounded-lg mb-6 text-sm">
        <ul class="list-disc pl-5 space-y-1">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('admin.projects.update', $project) }}"
      method="POST"
      enctype="multipart/form-data"
      class="space-y-6 bg-white p-4 sm:p-6 rounded-lg shadow-md">

    @csrf
    @method('PUT')

    {{-- Title --}}
    <div>
        <label class="block font-medium text-gray-700 mb-1">Title</label>
        <input type="text" name="title" value="{{ old('title', $project->title) }}"
               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring focus:ring-indigo-200 focus:border-indigo-500">
    </div>

    {{-- Slug --}}
    <div>
        <label class="block font-medium text-gray-700 mb-1">Slug</label>
        <input type="text" name="slug" value="{{ old('slug', $project->slug) }}"
               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring focus:ring-indigo-200 focus:border-indigo-500">
    </div>

    {{-- Current Image --}}
    <div>
        <label class="block font-medium text-gray-700 mb-1">Current Image</label>
        @if($project->image)
            <img src="{{ asset('storage/'.$project->image) }}"
                 class="w-full sm:w-48 h-40 sm:h-28 object-cover rounded-lg mb-3">
        @else
            <div class="w-full sm:w-48 h-40 sm:h-28 bg-gray-100 rounded-lg flex items-center justify-center text-sm text-gray-400">
                no image
            </div>
        @endif
    </div>

    {{-- Replace Image --}}
    <div>
        <label class="block font-medium text-gray-700 mb-1">Replace Image</label>
        <input type="file" name="image"
               class="block w-full text-sm text-gray-600 border border-gray-300 rounded-lg cursor-pointer focus:outline-none focus:ring focus:ring-indigo-200">
    </div>

    {{-- URL --}}
    <div>
        <label class="block font-medium text-gray-700 mb-1">URL</label>
        <input type="url" name="url" value="{{ old('url', $project->url) }}"
               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring focus:ring-indigo-200 focus:border-indigo-500">
    </div>

    {{-- Technologies --}}
    <div>
        <label class="block font-medium text-gray-700 mb-1">Technologies</label>
        <input type="text" name="technologies" value="{{ old('technologies', $project->technologies) }}"
               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring focus:ring-indigo-200 focus:border-indigo-500">
    </div>

    {{-- Description --}}
    <div>
        <label class="block font-medium text-gray-700 mb-1">Description</label>
        <textarea name="description" rows="6"
                  class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring focus:ring-indigo-200 focus:border-indigo-500">{{ old('description', $project->description) }}</textarea>
    </div>

    {{-- Actions --}}
    <div class="flex flex-col sm:flex-row gap-3">
        <button type="submit"
                class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-indigo-700 transition text-center">
            Update Project
        </button>
        <a href="{{ route('admin.projects.index') }}"
           class="px-4 py-2 rounded-lg text-sm font-medium text-gray-600 bg-gray-100 hover:bg-gray-200 transition text-center">
            Cancel
        </a>
    </div>
</form>
@endsection
