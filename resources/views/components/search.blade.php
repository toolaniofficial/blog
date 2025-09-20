<div class="flex justify-end mt-4">
    <form action="{{ route('search') }}" method="GET" class="flex items-center">
        <input
            type="text"
            name="q"
            placeholder="Search projects, blogs, pages..."
            class="border rounded-l px-4 py-2 w-64 focus:outline-none"
            required
        >
        <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-r hover:bg-indigo-700">
            Search
        </button>
    </form>
</div>

