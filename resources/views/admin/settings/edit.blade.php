@extends('layouts.admin')

@section('content')
<div class="bg-white p-6 rounded shadow">
    <h1 class="text-2xl font-bold mb-4">Edit Settings</h1>

    <form action="{{ route('admin.settings.update', $setting) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @method('PUT')
        @include('admin.settings._form', ['setting' => $setting])
    </form>
</div>
@endsection
