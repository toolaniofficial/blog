{{-- Blog Filters Component --}}
<div class="overflow-x-auto py-4 mb-8">
    <div class="flex gap-4 min-w-max">

        {{-- Categories Filter --}}
        <div class="flex items-center gap-2">
            <span class="font-semibold text-gray-700">Category:</span>
            @foreach($categories as $category)
                <a href="{{ route('blog.index', array_merge(request()->all(), ['category' => $category->id])) }}"
                   class="px-3 py-1 rounded-full border border-gray-300 text-sm text-gray-600 hover:bg-indigo-100 hover:text-indigo-700 transition
                   {{ request('category') == $category->id ? 'bg-indigo-600 text-white border-indigo-600' : '' }}">
                    {{ $category->name }}
                </a>
            @endforeach
        </div>

        {{-- Tags Filter --}}
        <div class="flex items-center gap-2">
            <span class="font-semibold text-gray-700">Tags:</span>
            @foreach($tags as $tag)
                <a href="{{ route('blog.index', array_merge(request()->all(), ['tag' => $tag->id])) }}"
                   class="px-3 py-1 rounded-full border border-gray-300 text-sm text-gray-600 hover:bg-indigo-100 hover:text-indigo-700 transition
                   {{ request('tag') == $tag->id ? 'bg-indigo-600 text-white border-indigo-600' : '' }}">
                    #{{ $tag->name }}
                </a>
            @endforeach
        </div>

        {{-- Authors Filter --}}
        <div class="flex items-center gap-2">
            <span class="font-semibold text-gray-700">Author:</span>
            @foreach($authors as $author)
                <a href="{{ route('blog.index', array_merge(request()->all(), ['author' => $author->id])) }}"
                   class="px-3 py-1 rounded-full border border-gray-300 text-sm text-gray-600 hover:bg-indigo-100 hover:text-indigo-700 transition
                   {{ request('author') == $author->id ? 'bg-indigo-600 text-white border-indigo-600' : '' }}">
                    {{ $author->name }}
                </a>
            @endforeach
        </div>

        {{-- Duration Filter --}}
        <div class="flex items-center gap-2">
            <span class="font-semibold text-gray-700">Duration:</span>
            @php
                $durations = [
                    'today' => 'Today',
                    'week' => 'This Week',
                    'month' => 'This Month',
                    'year' => 'This Year',
                    'all' => 'All Time'
                ];
            @endphp
            @foreach($durations as $key => $label)
                <a href="{{ route('blog.index', array_merge(request()->all(), ['duration' => $key])) }}"
                   class="px-3 py-1 rounded-full border border-gray-300 text-sm text-gray-600 hover:bg-indigo-100 hover:text-indigo-700 transition
                   {{ request('duration') == $key ? 'bg-indigo-600 text-white border-indigo-600' : '' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        {{-- Reset Filters --}}
        @if(request()->query())
            <div class="flex items-center gap-2">
                <a href="{{ route('blog.index') }}"
                   class="px-3 py-1 rounded-full border border-red-400 text-sm text-red-600 hover:bg-red-100 hover:text-red-700 transition">
                    Reset Filters
                </a>
            </div>
        @endif

    </div>
</div>
