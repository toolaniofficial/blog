@extends('layouts.admin')

@section('content')
<div class="bg-white p-6 rounded shadow">
    <h1 class="text-2xl font-bold mb-4">Help & Support</h1>

    <p class="mb-4">If you need assistance managing your blog website, please refer to the following:</p>

    <ul class="list-disc list-inside space-y-2">
        <li><a href="https://laravel.com/docs" class="text-indigo-600">Laravel Documentation</a></li>
        <li><a href="https://spatie.be/docs/laravel-permission" class="text-indigo-600">Spatie Roles & Permissions</a></li>
        <li>Email support: <a href="mailto:support@toolani.com" class="text-indigo-600">support@toolani.com</a></li>
    </ul>
</div>
@endsection
