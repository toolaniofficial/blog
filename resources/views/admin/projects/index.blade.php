@extends('layouts.admin')

@section('title', 'Manage Projects')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <h1 class="text-2xl font-bold text-indigo-600">Manage Projects</h1>
    <a href="{{ route('admin.projects.create') }}"
       class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-indigo-700 transition text-center">
       + Add Project
    </a>
</div>

{{-- Flash Success Message --}}
@if(session('success'))
    <div class="bg-green-100 text-green-800 px-4 py-3 rounded-lg mb-6 shadow-sm text-sm">
        {{ session('success') }}
    </div>
@endif

@if($projects->isEmpty())
    <p class="text-gray-600">No projects yet. Start by adding one.</p>
@else
    <div class="bg-white shadow rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Thumbnail</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Title</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Technologies</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Created</th>
                        <th class="px-4 py-3 text-right font-medium text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($projects as $project)
                        <tr class="hover:bg-gray-50">
                            {{-- Thumbnail --}}
                            <td class="px-4 py-3">
                                @if($project->image)
                                    <img src="{{ asset('storage/'.$project->image) }}"
                                         alt="Project Thumbnail"
                                         class="w-20 h-12 object-cover rounded">
                                @else
                                    <div class="w-20 h-12 bg-gray-100 rounded flex items-center justify-center text-xs text-gray-400">
                                        no image
                                    </div>
                                @endif
                            </td>

                            {{-- Title --}}
                            <td class="px-4 py-3 font-medium text-gray-900">{{ $project->title }}</td>

                            {{-- Technologies --}}
                            <td class="px-4 py-3 text-gray-600">{{ $project->technologies ?: '—' }}</td>

                            {{-- Created --}}
                            <td class="px-4 py-3 text-gray-500">{{ $project->created_at->format('M d, Y H:i') }}</td>

                            {{-- Actions --}}
                            <td class="px-4 py-3 text-right">
                                <div class="flex flex-col sm:flex-row sm:justify-end gap-2">
                                    <a href="{{ route('projects.show', $project) }}"
                                       class="px-3 py-1.5 rounded-lg text-xs font-medium bg-indigo-100 text-indigo-700 hover:bg-indigo-200 transition text-center">
                                        View
                                    </a>
                                    <a href="{{ route('admin.projects.edit', $project) }}"
                                       class="px-3 py-1.5 rounded-lg text-xs font-medium bg-yellow-100 text-yellow-700 hover:bg-yellow-200 transition text-center">
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.projects.destroy', $project) }}"
                                          method="POST"
                                          onsubmit="return confirm('Delete this project?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="w-full px-3 py-1.5 rounded-lg text-xs font-medium bg-red-100 text-red-700 hover:bg-red-200 transition text-center">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="p-4">
            {{ $projects->links() }}
        </div>
    </div>
@endif
@endsection
