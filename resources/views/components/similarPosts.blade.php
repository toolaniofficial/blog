@props(['similarPosts'])

@if($similarPosts->isNotEmpty())
<section class="mb-12">
    <h2 class="text-2xl font-semibold text-gray-800 mb-6">You Might Also Like</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

        @foreach($similarPosts as $spost)
        <a href="{{ route('blog.show', $spost) }}"
           class="group block bg-white rounded-2xl shadow-lg hover:shadow-xl transition-shadow duration-300 overflow-hidden">

            @if($spost->image)
            <div class="relative w-full h-48 overflow-hidden rounded-t-2xl">
                <img src="{{ asset('storage/' . $spost->image) }}"
                     alt="{{ $spost->title }}"
                     class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
            </div>
            @endif

            <div class="p-5 flex flex-col justify-between h-full">
                <!-- Post Title -->
                <h3 class="font-bold text-lg text-gray-800 mb-2 group-hover:text-indigo-600 transition-colors duration-200">
                    {{ $spost->title }}
                </h3>

                <!-- Post Excerpt -->
                <p class="text-gray-600 text-sm line-clamp-3 mb-3">
                    {{ Str::limit(strip_tags($spost->excerpt ?? $spost->body), 120) }}
                </p>

                <!-- Post Meta -->
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between text-gray-500 text-sm mb-3">
                    <span>{{ $spost->published_at?->format('M d, Y') }}</span>
                    <span class="mt-1 sm:mt-0">By <strong>{{ $spost->user->name ?? 'Unknown' }}</strong></span>
                </div>

                <!-- Categories & Tags -->
                <div class="flex flex-wrap gap-2 mb-3">
                    @foreach($spost->categories as $category)
                        <span class="text-xs bg-indigo-100 text-indigo-700 px-2 py-1 rounded-full">{{ $category->name }}</span>
                    @endforeach
                    @foreach($spost->tags as $tag)
                        <span class="text-xs bg-gray-100 text-gray-700 px-2 py-1 rounded-full">#{{ $tag->name }}</span>
                    @endforeach
                </div>

                <!-- Read More Button -->
                <div class="mt-auto">
                    <span class="inline-block px-4 py-2 text-indigo-600 border border-indigo-600 rounded-full text-sm font-medium hover:bg-indigo-600 hover:text-white transition-colors duration-200">
                        Read More
                    </span>
                </div>
            </div>
        </a>
        @endforeach

    </div>
</section>
@endif
