@extends('layouts.admin')

@section('title', 'Manage Comments')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">

    <h1 class="text-2xl font-bold mb-6">Comments Management</h1>

    @if(session('success'))
        <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
    @endif

    {{-- Mobile Cards --}}
    <div class="space-y-4 md:hidden">
        @forelse($comments as $comment)
            <div class="bg-white shadow rounded-lg p-4">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <h2 class="font-semibold text-gray-800">{{ Str::limit($comment->body, 60) }}</h2>
                        <p class="text-gray-500 text-sm">By {{ $comment->name }} on <span class="font-medium">{{ $comment->post->title }}</span></p>
                        <p class="text-gray-400 text-xs">{{ $comment->created_at->format('M d, Y H:i') }}</p>
                    </div>
                    <span class="ml-2 px-2 py-1 rounded-full text-xs font-semibold
                        {{ $comment->approved ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        {{ $comment->approved ? 'Approved' : 'Pending' }}
                    </span>
                </div>
                <div class="flex space-x-2 mt-2">
                    @if(!$comment->approved)
                        <form action="{{ route('admin.comments.approve', $comment) }}" method="POST" class="inline-flex">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="px-3 py-1 bg-indigo-600 text-white rounded hover:bg-indigo-700 text-sm w-full">
                                Approve
                            </button>
                        </form>
                    @endif
                    <form action="{{ route('admin.comments.destroy', $comment) }}" method="POST" class="inline-flex">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 text-sm w-full">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <p class="text-gray-500 text-center">No comments yet.</p>
        @endforelse
    </div>

    {{-- Desktop Table --}}
    <div class="hidden md:block overflow-x-auto bg-white shadow rounded-lg">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Post</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Comment</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Created At</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($comments as $comment)
                    <tr>
                        <td class="px-4 py-3">{{ $comment->id }}</td>
                        <td class="px-4 py-3">{{ $comment->post->title }}</td>
                        <td class="px-4 py-3">{{ $comment->name }}</td>
                        <td class="px-4 py-3">{{ Str::limit($comment->body, 50) }}</td>
                        <td class="px-4 py-3">{{ $comment->created_at->format('M d, Y H:i') }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 rounded-full text-xs font-semibold
                                {{ $comment->approved ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $comment->approved ? 'Approved' : 'Pending' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center flex justify-center gap-2">
                            @if(!$comment->approved)
                                <form action="{{ route('admin.comments.approve', $comment) }}" method="POST" class="inline-flex">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-3 py-1 bg-indigo-600 text-white rounded hover:bg-indigo-700 text-sm">
                                        Approve
                                    </button>
                                </form>
                            @endif
                            <form action="{{ route('admin.comments.destroy', $comment) }}" method="POST" class="inline-flex">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 text-sm">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-4 text-center text-gray-500">No comments yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-6">
        {{ $comments->links() }}
    </div>

</div>
@endsection
