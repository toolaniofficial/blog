@extends('layouts.admin')

@section('title', 'Newsletter Subscribers')

@section('content')
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
    <h2 class="text-2xl font-semibold">Subscribers</h2>
    <a href="{{ route('admin.newsletters.create') }}"
       class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
       Add Subscriber
    </a>
</div>

@if(session('success'))
    <div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('success') }}</div>
@endif

<!-- Small screens: Card layout -->
<div class="space-y-4 sm:hidden">
    @foreach($newsletters as $newsletter)
        <div class="bg-white p-4 rounded shadow flex flex-col gap-2">
            <div class="flex justify-between items-center">
                <span class="font-medium">ID: {{ $newsletter->id }}</span>
                <span class="text-gray-500 text-sm">{{ $newsletter->created_at->format('d M Y H:i') }}</span>
            </div>
            <div class="text-gray-800">{{ $newsletter->email }}</div>
            <div class="flex gap-4 mt-2">
                <a href="{{ route('admin.newsletters.edit', $newsletter) }}"
                   class="text-blue-600 hover:underline">Edit</a>
                <form action="{{ route('admin.newsletters.destroy', $newsletter) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button onclick="return confirm('Are you sure?')"
                            class="text-red-600 hover:underline">Delete</button>
                </form>
            </div>
        </div>
    @endforeach
</div>

<!-- Medium+ screens: Table layout -->
<div class="hidden sm:block overflow-x-auto">
    <table class="w-full bg-white rounded shadow">
        <thead class="bg-gray-200">
            <tr>
                <th class="px-4 py-2 text-left">#</th>
                <th class="px-4 py-2 text-left">Email</th>
                <th class="px-4 py-2 text-left">Subscribed At</th>
                <th class="px-4 py-2 text-left">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($newsletters as $newsletter)
                <tr class="border-b">
                    <td class="px-4 py-2">{{ $newsletter->id }}</td>
                    <td class="px-4 py-2">{{ $newsletter->email }}</td>
                    <td class="px-4 py-2">{{ $newsletter->created_at->format('d M Y H:i') }}</td>
                    <td class="px-4 py-2 flex gap-4">
                        <a href="{{ route('admin.newsletters.edit', $newsletter) }}"
                           class="text-blue-600 hover:underline">Edit</a>
                        <form action="{{ route('admin.newsletters.destroy', $newsletter) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Are you sure?')"
                                    class="text-red-600 hover:underline">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Pagination -->
<div class="mt-6">
    {{ $newsletters->links() }}
</div>
@endsection
