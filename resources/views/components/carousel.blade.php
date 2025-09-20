<div
    x-data="{ active: 0, posts: {{ $recentPosts->toJson() }} }"
    x-init="setInterval(() => active = (active + 1) % posts.length, 5000)"
    class="relative w-full h-screen overflow-hidden"
>
    <template x-for="(post, index) in posts" :key="post.id">
        <div
            x-show="active === index"
            class="absolute inset-0 transition-opacity duration-700"
            x-transition:enter="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="opacity-100"
            x-transition:leave-end="opacity-0"
        >
            <!-- Background image -->
            <img :src="'/storage/' + post.image" class="w-full h-full object-cover" alt="">

            <!-- Overlay -->
            <div class="absolute inset-0 bg-black/50 flex flex-col justify-center items-center text-white text-center px-6">

                <!-- Categories & Tags (centered above title) -->
                <div class="flex flex-wrap justify-center gap-2 mb-4">
                    <template x-for="cat in post.categories" :key="cat.id">
                        <a :href="cat.url"
                           class="px-3 py-1 bg-blue-600 text-white text-xs rounded-full hover:bg-blue-700"
                           x-text="cat.name"></a>
                    </template>
                    <template x-for="tag in post.tags" :key="tag.id">
                        <a :href="tag.url"
                           class="px-3 py-1 bg-green-600 text-white text-xs rounded-full hover:bg-green-700"
                           x-text="tag.name"></a>
                    </template>
                </div>

                <!-- Title -->
                <h2 class="text-4xl font-bold mb-4">
                    <a :href="post.url" x-text="post.title" class="hover:underline"></a>
                </h2>

                <!-- Excerpt -->
                <p class="max-w-2xl mb-6" x-text="post.excerpt"></p>

                <!-- Read More button -->
                <a :href="post.url"
                   class="mt-2 bg-red-600 px-6 py-3 rounded-lg hover:bg-red-700">
                   Read More
                </a>
            </div>
        </div>
    </template>

    <!-- Controls -->
    <button @click="active = (active - 1 + posts.length) % posts.length"
        class="absolute left-4 top-1/2 -translate-y-1/2 bg-black/50 text-white px-3 py-2 rounded-full">‹</button>
    <button @click="active = (active + 1) % posts.length"
        class="absolute right-4 top-1/2 -translate-y-1/2 bg-black/50 text-white px-3 py-2 rounded-full">›</button>
</div>
