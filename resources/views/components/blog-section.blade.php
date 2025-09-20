<div class="mt-16 px-4 max-w-7xl mx-auto">
    <h2 class="text-2xl sm:text-3xl font-bold text-gray-800 mb-8">Latest Blog Posts</h2>

    <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
        @foreach(\App\Models\Post::latest('published_at')->take(6)->get() as $post)
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition transform hover:-translate-y-1 flex flex-col">

                {{-- Post Image --}}
                @if($post->image)
                    <div class="h-48 w-full overflow-hidden">
                        <img src="{{ asset('storage/'.$post->image) }}" alt="{{ $post->title }}" class="w-full h-full object-cover hover:scale-105 transition duration-300">
                    </div>
                @endif

                {{-- Content --}}
                <div class="flex-1 p-6 flex flex-col justify-between">
                    <div>
                        {{-- Post Categories --}}
                        <div class="flex flex-wrap gap-2 mb-2">
                            @foreach($post->category ? [$post->category] : [] as $category)
                                <span class="bg-indigo-100 text-indigo-800 text-xs font-medium px-2 py-1 rounded-full">{{ $category->name }}</span>
                            @endforeach
                        </div>

                        {{-- Post Title --}}
                        <h3 class="text-lg sm:text-xl font-semibold text-gray-900 hover:text-indigo-600 transition mb-2">
                            <a href="{{ route('blog.show', $post) }}">{{ $post->title }}</a>
                        </h3>

                        {{-- Author & Date --}}
                        <p class="text-gray-500 text-sm mb-3">
                            <span>By <strong>{{ $post->user->name }}</strong></span>
                            &middot; <span>{{ $post->published_at?->format('M d, Y') }}</span>
                        </p>

                        {{-- Tags --}}
                        <div class="flex flex-wrap gap-2 mb-3">
                            @foreach($post->tags as $tag)
                                <span class="bg-gray-100 text-gray-800 text-xs px-2 py-1 rounded-full">#{{ $tag->name }}</span>
                            @endforeach
                        </div>

                        {{-- Excerpt --}}
                        <p class="text-gray-700 mb-4 line-clamp-3">{{ $post->excerpt }}</p>
                    </div>

                    {{-- Read More --}}
                    <a href="{{ route('blog.show', $post) }}"
                       class="mt-auto inline-block text-indigo-600 font-semibold hover:underline">
                        Read more →
                    </a>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-10 text-center">
        <a href="{{ route('blog.index') }}" class="text-indigo-600 font-semibold hover:underline">See all posts →</a>
    </div>
</div>
