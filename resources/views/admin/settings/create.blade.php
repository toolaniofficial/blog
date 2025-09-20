@extends('layouts.admin')

@section('content')
<div class="bg-white p-6 rounded shadow">
    <h1 class="text-2xl font-bold mb-4">Create Settings</h1>

    <form action="{{ route('admin.settings.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @include('admin.settings._form', ['setting' => new \App\Models\Setting()])
    </form>
</div>
@endsection
