@extends('layouts.admin')

@section('content')
<div class="bg-white p-6 rounded shadow">
    <h1 class="text-2xl font-bold mb-4">Website Settings</h1>

    @if(session('status'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('status') }}
        </div>
    @endif

    @if($setting)
        <div class="grid grid-cols-2 gap-6">
            <div>
                <p><strong>Site Name:</strong> {{ $setting->site_name }}</p>
                <p><strong>Contact Email:</strong> {{ $setting->contact_email }}</p>
                <p><strong>Contact Phone:</strong> {{ $setting->contact_phone }}</p>
                <p><strong>SEO Title:</strong> {{ $setting->seo_title }}</p>
                <p><strong>SEO Description:</strong> {{ $setting->seo_description }}</p>
            </div>
            <div>
                <p><strong>Facebook:</strong> {{ $setting->facebook_url }}</p>
                <p><strong>Twitter:</strong> {{ $setting->twitter_url }}</p>
                <p><strong>Instagram:</strong> {{ $setting->instagram_url }}</p>
                <p><strong>Support Info:</strong> {{ $setting->support_info }}</p>
                @if($setting->site_logo)
                    <p class="mt-2"><strong>Logo:</strong></p>
                    <img src="{{ asset('storage/'.$setting->site_logo) }}" class="h-16 mt-1">
                @endif
            </div>
        </div>

        <div class="mt-6 flex space-x-3">
            <a href="{{ route('admin.settings.edit', $setting) }}"
               class="bg-indigo-600 text-white px-4 py-2 rounded">Edit</a>
            <form action="{{ route('admin.settings.destroy', $setting) }}" method="POST">
                @csrf @method('DELETE')
                <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded"
                    onclick="return confirm('Are you sure?')">Delete</button>
            </form>
        </div>
    @else
        <a href="{{ route('admin.settings.create') }}"
           class="bg-indigo-600 text-white px-4 py-2 rounded">Create Settings</a>
    @endif
</div>
@endsection
