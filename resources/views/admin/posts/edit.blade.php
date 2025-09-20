@extends('layouts.admin')

@section('title', 'Edit Post')

@section('content')
<h1 class="text-2xl font-bold text-indigo-600 mb-6">Edit Post</h1>

@if($errors->any())
    <div class="bg-red-100 text-red-800 px-4 py-3 rounded mb-6">
        <ul class="list-disc pl-5 space-y-1">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('admin.posts.update', $post) }}" method="POST" enctype="multipart/form-data"
      class="space-y-4 md:space-y-6 bg-white p-4 md:p-6 rounded-lg shadow">
    @csrf
    @method('PUT')

    <!-- Title -->
    <div>
        <label class="block font-medium text-gray-700">Title</label>
        <input name="title" value="{{ old('title', $post->title) }}"
               class="w-full border-gray-300 rounded-lg px-3 py-2 focus:ring focus:ring-indigo-200 focus:border-indigo-400">
    </div>

    <!-- Slug -->
    <div>
        <label class="block font-medium text-gray-700">Slug</label>
        <input name="slug" value="{{ old('slug', $post->slug) }}"
               class="w-full border-gray-300 rounded-lg px-3 py-2 focus:ring focus:ring-indigo-200 focus:border-indigo-400">
    </div>

    <!-- Current Image -->
    <div>
        <label class="block font-medium text-gray-700">Current Image</label>
        @if($post->image)
            <img src="{{ asset('storage/'.$post->image) }}"
                 class="w-full sm:w-48 h-40 sm:h-28 object-cover rounded mb-3">
        @else
            <div class="w-full sm:w-48 h-40 sm:h-28 bg-gray-100 rounded flex items-center justify-center text-sm text-gray-400">
                No image
            </div>
        @endif
    </div>

    <!-- Replace Image -->
    <div>
        <label class="block font-medium text-gray-700">Replace Image</label>
        <input type="file" name="image" class="w-full text-sm text-gray-600">
    </div>

    <!-- Excerpt -->
    <div>
        <label class="block font-medium text-gray-700">Excerpt</label>
        <input name="excerpt" value="{{ old('excerpt', $post->excerpt) }}"
               class="w-full border-gray-300 rounded-lg px-3 py-2 focus:ring focus:ring-indigo-200 focus:border-indigo-400">
    </div>

    <!-- Category -->
    <div>
        <label for="category_id" class="block font-medium text-gray-700">Category</label>
        <select name="category_id" id="category_id"
                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
            <option value="">-- Select Category --</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    {{ old('category_id', $post->category_id) == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>

    <!-- Tags -->
    <div>
        <label for="tags" class="block font-medium text-gray-700">Tags</label>
        <input type="text" name="tags[]" id="tags"
            value="{{ old('tags', $post->tags->pluck('name')->implode(',')) }}"
            class="w-full border-gray-300 rounded-lg px-3 py-2 focus:ring focus:ring-indigo-200 focus:border-indigo-400"
            placeholder="Enter tags separated by commas">
        <p class="text-sm text-gray-500">Example: Laravel, PHP, Tailwind</p>
    </div>

    <!-- Body -->
    <div>
        <label class="block font-medium text-gray-700">Body</label>
        <textarea id="body" name="body" rows="10">{{ old('body', $post->body) }}</textarea>
    </div>

    <!-- Status -->
    <div class="mb-4">
        <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
        <select name="status" id="status" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
            <option value="draft" {{ old('status', $post->status) === 'draft' ? 'selected' : '' }}>Draft</option>
            <option value="published" {{ old('status', $post->status) === 'published' ? 'selected' : '' }}>Published</option>
        </select>
    </div>

    <!-- Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:gap-3 gap-2">
        <button class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Update Post</button>
        <a href="{{ route('admin.posts.index') }}" class="text-gray-600 text-center sm:text-left">Cancel</a>
    </div>
</form>
@endsection

@section('scripts')
<script src="https://cdn.tiny.cloud/1/hgkulxiaeiyb4tgtl0cum9rc24qwqdjhambrbgyhrxcdjblp/tinymce/8/tinymce.min.js" referrerpolicy="origin" crossorigin="anonymous"></script>
<script>
  tinymce.init({
    selector: '#body',
    plugins: [
    'anchor', 'autolink', 'charmap', 'codesample', 'emoticons', 'link', 'lists',
    'media', 'searchreplace', 'table', 'visualblocks', 'wordcount'
    ],
    toolbar: 'undo redo | blocks | bold italic underline | link media table | numlist bullist | removeformat',
    tinycomments_mode: 'embedded',
    tinycomments_author: '{{ Auth::user()->name ?? "Admin" }}',
    height: 500,
    menubar: false,
    uploadcare_public_key: '5c9511ec27c45d459093'
  });
</script>
@endsection
