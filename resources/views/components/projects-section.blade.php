<div class="mt-16 px-4 sm:px-6 lg:px-8">
    <h2 class="text-2xl sm:text-3xl font-bold text-gray-800 mb-8 text-center sm:text-left">Featured Projects</h2>

    <div class="grid gap-6 sm:grid-cols-1 md:grid-cols-2 lg:grid-cols-3">
        @foreach(\App\Models\Project::latest()->take(3)->get() as $project)
            <a href="{{ route('projects.show', $project) }}" class="block group">
                <div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition-transform transform hover:-translate-y-1 duration-300 overflow-hidden">
                    @if($project->image)
                        <div class="h-56 sm:h-64 w-full overflow-hidden relative">
                            <img src="{{ asset('storage/' . $project->image) }}"
                                 alt="{{ $project->title }}"
                                 class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
                            <!-- Optional gradient overlay for modern look -->
                            <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent"></div>
                        </div>
                    @endif
                    <div class="p-6 flex flex-col justify-between h-full">
                        <h3 class="text-lg font-semibold text-gray-800 mb-2 group-hover:text-indigo-600 transition-colors duration-300">
                            {{ $project->title }}
                        </h3>
                        <p class="text-gray-600 text-sm mb-4">{{ Str::limit($project->description, 120) }}</p>
                        <span class="mt-auto inline-block text-indigo-600 font-medium group-hover:underline">Read more →</span>
                    </div>
                </div>
            </a>
        @endforeach
    </div>

    <div class="mt-8 text-center sm:text-right">
        <a href="{{ route('projects.index') }}" class="text-indigo-600 font-medium hover:underline">See all projects →</a>
    </div>
</div>
