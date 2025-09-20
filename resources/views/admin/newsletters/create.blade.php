@extends('layouts.admin')

@section('title', 'Add Subscriber')

@section('content')
<h2 class="text-2xl font-semibold mb-4">Add Subscriber</h2>

@if($errors->any())
    <div class="bg-red-100 text-red-700 p-2 rounded mb-4">
        <ul class="list-disc pl-5">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('admin.newsletters.store') }}" method="POST" class="bg-white p-6 rounded shadow">
    @csrf
    <div class="mb-4">
        <label class="block mb-2 font-medium">Email</label>
        <input type="email" name="email" class="w-full border px-3 py-2 rounded" value="{{ old('email') }}" required>
    </div>
    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Save</button>
    <a href="{{ route('admin.newsletters.index') }}" class="ml-2 text-gray-700 hover:underline">Cancel</a>
</form>
@endsection
