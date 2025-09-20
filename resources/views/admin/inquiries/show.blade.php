{{-- resources/views/admin/inquiries/show.blade.php --}}
@extends('layouts.admin')

@section('title', 'View Inquiry')

@section('content')
<div class="p-4 md:p-6">
    <h1 class="text-2xl font-bold mb-4">Inquiry Details</h1>

    <div class="bg-white shadow rounded p-4 space-y-4 border">
        <p class="text-sm"><span class="font-semibold">Name:</span> {{ $inquiry->name }}</p>
        <p class="text-sm"><span class="font-semibold">Email:</span> {{ $inquiry->email }}</p>
        <p class="text-sm"><span class="font-semibold">Message:</span> {{ $inquiry->message }}</p>
        <p class="text-xs text-gray-500 mt-2">Received: {{ $inquiry->created_at->format('M d, Y H:i') }}</p>
    </div>

    <a href="{{ route('admin.inquiries.reply', $inquiry) }}" class="text-green-600 hover:underline mt-3 inline-block">Reply</a>

    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">
            {{ session('error') }}
        </div>
    @endif


    <div class="mt-4">
        <a href="{{ route('admin.inquiries.index') }}" class="text-blue-600 hover:underline">Back to Inquiries</a>
    </div>
</div>
@endsection
