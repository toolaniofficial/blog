@extends('layouts.admin')

@section('content')
<div class="bg-white p-6 rounded shadow">
    <h1 class="text-2xl font-bold mb-4">Admin Profile</h1>

    <form action="{{ route('admin.settings.profile.update') }}" method="POST" class="space-y-4">
        @csrf @method('PUT')

        <div>
            <label class="block font-medium">Name</label>
            <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}"
                   class="border rounded w-full p-2">
        </div>

        <div>
            <label class="block font-medium">Email (cannot change)</label>
            <input type="email" value="{{ auth()->user()->email }}" class="border rounded w-full p-2 bg-gray-100" readonly>
        </div>

        <div>
            <label class="block font-medium">Password (leave blank to keep current)</label>
            <input type="password" name="password" class="border rounded w-full p-2">
        </div>

        <div>
            <label class="block font-medium">Confirm Password</label>
            <input type="password" name="password_confirmation" class="border rounded w-full p-2">
        </div>

        <div class="flex justify-end">
            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded">Update Profile</button>
        </div>
    </form>
</div>
@endsection
