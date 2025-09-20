<form action="{{ route('blog.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
    @csrf
    <div>
        <label class="block font-medium">Title</label>
        <input type="text" name="title" class="w-full border-gray-300 rounded-lg">
    </div>

    <div>
        <label class="block font-medium">Thumbnail Image</label>
        <input type="file" name="image" class="w-full border-gray-300 rounded-lg">
    </div>

    <div>
        <label class="block font-medium">Excerpt</label>
        <input type="text" name="excerpt" class="w-full border-gray-300 rounded-lg">
    </div>

    <div>
        <label class="block font-medium">Body</label>
        <textarea name="body" rows="6" class="w-full border-gray-300 rounded-lg"></textarea>
    </div>

    <button class="bg-indigo-600 text-white px-6 py-2 rounded-lg">Publish</button>
</form>
