@extends('layouts.admin')

@section('content')
<h1 class="text-3xl font-bold text-indigo-600 mb-8">Admin Dashboard</h1>

<div class="grid md:grid-cols-3 gap-6">
    <!-- Projects -->
    <div class="bg-white rounded-lg shadow p-6 text-center">
        <h2 class="text-xl font-semibold">Projects</h2>
        <p class="text-3xl font-bold text-indigo-600">{{ $projectsCount }}</p>
        <a href="{{ route('admin.projects.index') }}" class="text-indigo-600 hover:underline">Manage</a>
    </div>

    <!-- Posts -->
    <div class="bg-white rounded-lg shadow p-6 text-center">
        <h2 class="text-xl font-semibold">Posts</h2>
        <p class="text-3xl font-bold text-indigo-600">{{ $postsCount }}</p>
        <a href="{{ route('admin.posts.index') }}" class="text-indigo-600 hover:underline">Manage</a>
    </div>

    <!-- Inquiries -->
    <div class="bg-white rounded-lg shadow p-6 text-center">
        <h2 class="text-xl font-semibold">Inquiries</h2>
        <p class="text-3xl font-bold text-indigo-600">{{ $inquiriesCount }}</p>
        <a href="{{ route('admin.inquiries.index') }}" class="text-indigo-600 hover:underline">View</a>
    </div>

    <!-- Subscribers -->
    <div class="bg-white rounded-lg shadow p-6 text-center">
        <h2 class="text-xl font-semibold">Subscribers</h2>
        <p class="text-3xl font-bold text-indigo-600">{{ $subscribersCount ?? 0 }}</p>
        <a href="{{ route('admin.newsletters.index') }}" class="text-indigo-600 hover:underline">Manage</a>
    </div>

    <!-- Users -->
    <div class="bg-white rounded-lg shadow p-6 text-center">
        <h2 class="text-xl font-semibold">Users</h2>
        <p class="text-3xl font-bold text-indigo-600">{{ $usersCount ?? 0 }}</p>
        <a href="{{ route('admin.users.index') }}" class="text-indigo-600 hover:underline">Manage</a>
    </div>

    <!-- Settings -->
    <div class="bg-white rounded-lg shadow p-6 text-center">
        <h2 class="text-xl font-semibold">Settings</h2>
        <p class="text-3xl font-bold text-indigo-600"><i class="fas fa-cogs"></i></p>
        <a href="{{ route('admin.settings.index') }}" class="text-indigo-600 hover:underline">Configure</a>
    </div>

    <!-- Profile -->
    <div class="bg-white rounded-lg shadow p-6 text-center">
        <h2 class="text-xl font-semibold">Profile</h2>
        <p class="text-3xl font-bold text-indigo-600"><i class="fas fa-user-circle"></i></p>
        <a href="{{ route('admin.settings.profile') }}" class="text-indigo-600 hover:underline">View/Edit</a>
    </div>
    <!-- Help & Support -->
    <div class="bg-white rounded-lg shadow p-6 text-center">
        <h2 class="text-xl font-semibold">Help & Support</h2>
        <p class="text-3xl font-bold text-indigo-600"><i class="fas fa-user-circle"></i></p>
        <a href="{{ route('admin.settings.help') }}" class="text-indigo-600 hover:underline">Get Help</a>
    </div>
    <!-- Comments -->
    <div class="bg-white rounded-lg shadow p-6 text-center">
        <h2 class="text-xl font-semibold">Comments</h2>
        <p class="text-3xl font-bold text-indigo-600"><i class="fas fa-user-circle"></i></p>
        <a href="{{ route('admin.comments.index') }}" class="text-indigo-600 hover:underline">Manage Comments</a>
    </div>
</div>
@endsection
