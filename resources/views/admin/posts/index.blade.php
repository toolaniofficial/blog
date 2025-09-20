@extends('layouts.admin')

@section('title', 'Manage Posts')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <h1 class="text-2xl font-bold text-indigo-600">Manage Posts</h1>
    <a href="{{ route('admin.posts.create') }}"
       class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition text-center">
       + Add Post
    </a>
</div>

{{-- Success Flash Message --}}
@if(session('success'))
    <div class="bg-green-100 text-green-800 px-4 py-3 rounded mb-6 shadow-sm">
        {{ session('success') }}
    </div>
@endif

@if($posts->isEmpty())
    <p class="text-gray-600">No posts yet. Start by adding one.</p>
@else
    <div class="bg-white shadow rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Thumbnail</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Title</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Author</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Category</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Tags</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Published</th>
                        <th class="px-4 py-3 text-right font-medium text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($posts as $post)
                        <tr class="hover:bg-gray-50">
                            {{-- Thumbnail --}}
                            <td class="px-4 py-3">
                                @if($post->image)
                                    <img src="{{ asset('storage/'.$post->image) }}"
                                         alt="Post Thumbnail"
                                         class="w-20 h-12 object-cover rounded">
                                @else
                                    <div class="w-20 h-12 bg-gray-100 rounded flex items-center justify-center text-xs text-gray-400">
                                        no image
                                    </div>
                                @endif
                            </td>

                            {{-- Title --}}
                            <td class="px-4 py-3 font-medium text-gray-900 truncate max-w-[150px] sm:max-w-none">
                                {{ $post->title }}
                            </td>

                            {{-- Author --}}
                            <td class="px-4 py-3 text-gray-700">
                                {{ $post->user->name ?? 'Unknown' }}
                            </td>

                            {{-- Category --}}
                            <td class="px-4 py-3 text-gray-700">
                                {{ $post->category->name ?? '—' }}
                            </td>

                            {{-- Tags --}}
                            <td class="px-4 py-3">
                                @forelse($post->tags as $tag)
                                    <span class="bg-indigo-100 text-indigo-700 px-2 py-1 rounded text-xs">
                                        {{ $tag->name }}
                                    </span>
                                @empty
                                    <span class="text-gray-400 text-xs">—</span>
                                @endforelse
                            </td>

                            {{-- Published At --}}
                            <td class="px-4 py-3 text-gray-500">
                                {{ $post->published_at ? $post->published_at->format('M d, Y H:i') : 'Draft' }}
                            </td>

                            {{-- Actions --}}
                            <td class="px-4 py-3 text-right">
                                <div class="flex flex-col sm:flex-row sm:justify-end gap-2">
                                    <a href="{{ route('blog.show', $post) }}"
                                       class="px-3 py-1 text-xs sm:text-sm rounded bg-indigo-50 text-indigo-700 hover:bg-indigo-100 text-center">
                                        View
                                    </a>
                                    <a href="{{ route('admin.posts.edit', $post) }}"
                                       class="px-3 py-1 text-xs sm:text-sm rounded bg-yellow-50 text-yellow-700 hover:bg-yellow-100 text-center">
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.posts.destroy', $post) }}"
                                          method="POST"
                                          onsubmit="return confirm('Delete this post?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="w-full sm:w-auto px-3 py-1 text-xs sm:text-sm rounded bg-red-50 text-red-700 hover:bg-red-100 text-center">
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
            {{ $posts->links() }}
        </div>
    </div>
@endif
@endsection
