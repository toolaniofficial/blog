{{-- resources/views/admin/inquiries/index.blade.php --}}
@extends('layouts.admin')

@section('title', 'Inquiries')

@section('content')
<div class="p-4 md:p-6">
    <h1 class="text-2xl font-bold mb-4">Inquiries</h1>

    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
            {{ session('success') }}
        </div>
    @endif

    @if($inquiries->isEmpty())
        <p class="text-gray-600">No inquiries yet.</p>
    @else
        <!-- Mobile (card layout) -->
        <div class="space-y-4 md:hidden">
            @foreach($inquiries as $inquiry)
                <div class="bg-white shadow rounded p-4 border">
                    <p class="text-sm text-gray-600"><span class="font-semibold">Name:</span> {{ $inquiry->name }}</p>
                    <p class="text-sm text-gray-600"><span class="font-semibold">Email:</span> {{ $inquiry->email }}</p>
                    <p class="text-sm text-gray-600"><span class="font-semibold">Message:</span> {{ Str::limit($inquiry->message, 80) }}</p>
                    <p class="text-xs text-gray-500 mt-2">{{ $inquiry->created_at->format('M d, Y') }}</p>
                    <div class="flex gap-3 mt-3">
                        <a href="{{ route('admin.inquiries.show', $inquiry) }}" class="text-blue-600 hover:underline text-sm">View</a>
                        <form action="{{ route('admin.inquiries.destroy', $inquiry) }}" method="POST" onsubmit="return confirm('Delete this inquiry?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline text-sm">Delete</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Desktop (table layout) -->
        <div class="hidden md:block overflow-x-auto">
            <table class="min-w-full border border-gray-300 bg-white">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-2 border text-left">Name</th>
                        <th class="px-4 py-2 border text-left">Email</th>
                        <th class="px-4 py-2 border text-left">Message</th>
                        <th class="px-4 py-2 border text-left">Date</th>
                        <th class="px-4 py-2 border text-left">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($inquiries as $inquiry)
                        <tr>
                            <td class="px-4 py-2 border">{{ $inquiry->name }}</td>
                            <td class="px-4 py-2 border">{{ $inquiry->email }}</td>
                            <td class="px-4 py-2 border">{{ Str::limit($inquiry->message, 50) }}</td>
                            <td class="px-4 py-2 border">{{ $inquiry->created_at->format('M d, Y') }}</td>
                            <td class="px-4 py-2 border">
                                <div class="flex gap-2">
                                    <a href="{{ route('admin.inquiries.show', $inquiry) }}" class="text-blue-600 hover:underline">View</a>
                                    <form action="{{ route('admin.inquiries.destroy', $inquiry) }}" method="POST" onsubmit="return confirm('Delete this inquiry?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $inquiries->links() }}
        </div>
    @endif
</div>
@endsection
