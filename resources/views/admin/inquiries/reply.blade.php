@extends('layouts.admin')

@section('title', 'Reply to Inquiry')

@section('content')
<div class="p-4 md:p-6">
    <h1 class="text-2xl font-bold mb-4">Reply to {{ $inquiry->name }}</h1>

    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('admin.inquiries.sendReply', $inquiry) }}" method="POST">
        @csrf
        <div class="mb-4">
            <label class="block font-semibold mb-1">Subject</label>
            <input type="text" name="subject" class="w-full border rounded p-2" value="Re: Your inquiry" required>
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-1">Message</label>
            <textarea name="message" class="w-full border rounded p-2" rows="6" required></textarea>
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Send Reply</button>
        <a href="{{ route('admin.inquiries.show', $inquiry) }}" class="ml-4 text-gray-600 hover:underline">Cancel</a>
    </form>
</div>
@endsection
