@extends('layouts.admin')

@section('title', 'Create Project')

@section('content')
<h1 class="text-2xl font-bold text-indigo-600 mb-6">Create Project</h1>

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

<form action="{{ route('admin.projects.store') }}"
      method="POST"
      enctype="multipart/form-data"
      class="space-y-6 bg-white p-4 sm:p-6 rounded-lg shadow-md">

    @csrf

    {{-- Title --}}
    <div>
        <label class="block font-medium text-gray-700 mb-1">Title</label>
        <input type="text" name="title" value="{{ old('title') }}"
               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring focus:ring-indigo-200 focus:border-indigo-500">
    </div>

    {{-- Slug --}}
    <div>
        <label class="block font-medium text-gray-700 mb-1">Slug (optional)</label>
        <input type="text" name="slug" value="{{ old('slug') }}"
               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring focus:ring-indigo-200 focus:border-indigo-500">
        <p class="text-xs text-gray-500 mt-1">If left empty, a slug will be generated from the title.</p>
    </div>

    {{-- Image --}}
    <div>
        <label class="block font-medium text-gray-700 mb-1">Image</label>
        <input type="file" name="image"
               class="block w-full text-sm text-gray-600 border border-gray-300 rounded-lg cursor-pointer focus:outline-none focus:ring focus:ring-indigo-200">
    </div>

    {{-- URL --}}
    <div>
        <label class="block font-medium text-gray-700 mb-1">URL</label>
        <input type="url" name="url" value="{{ old('url') }}"
               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring focus:ring-indigo-200 focus:border-indigo-500">
    </div>

    {{-- Technologies --}}
    <div>
        <label class="block font-medium text-gray-700 mb-1">Technologies (comma separated)</label>
        <input type="text" name="technologies" value="{{ old('technologies') }}"
               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring focus:ring-indigo-200 focus:border-indigo-500">
    </div>

    {{-- Description --}}
    <div>
        <label class="block font-medium text-gray-700 mb-1">Description</label>
        <textarea name="description" rows="6"
                  class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring focus:ring-indigo-200 focus:border-indigo-500">{{ old('description') }}</textarea>
    </div>

    {{-- Actions --}}
    <div class="flex flex-col sm:flex-row gap-3">
        <button type="submit"
                class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-indigo-700 transition text-center">
            Save Project
        </button>
        <a href="{{ route('admin.projects.index') }}"
           class="px-4 py-2 rounded-lg text-sm font-medium text-gray-600 bg-gray-100 hover:bg-gray-200 transition text-center">
            Cancel
        </a>
    </div>
</form>
@endsection
