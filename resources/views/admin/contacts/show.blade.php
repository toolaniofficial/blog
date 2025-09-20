@extends('layouts.admin')

@section('content')
<div class="px-6 py-4">
    <h1 class="text-3xl font-bold mb-6">Contact Details</h1>

    <div class="bg-white shadow-md rounded-lg p-6 space-y-4">
        <div>
            <h2 class="text-lg font-semibold text-gray-700">Name</h2>
            <p class="text-gray-900">{{ $contact->name }}</p>
        </div>
        <div>
            <h2 class="text-lg font-semibold text-gray-700">Email</h2>
            <p class="text-gray-900">{{ $contact->email }}</p>
        </div>
        <div>
            <h2 class="text-lg font-semibold text-gray-700">Message</h2>
            <p class="text-gray-900">{{ $contact->message }}</p>
        </div>
        <div>
            <h2 class="text-lg font-semibold text-gray-700">Submitted At</h2>
            <p class="text-gray-900">{{ $contact->created_at->format('d M Y H:i') }}</p>
        </div>
    </div>

    <div class="mt-6">
        <a href="{{ route('admin.contacts.index') }}" class="inline-block px-4 py-2 bg-blue-100 text-blue-700 rounded hover:bg-blue-200 transition">
            Back to Contacts
        </a>
    </div>
</div>
@endsection
