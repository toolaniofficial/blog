<section class="mb-12">
    <h2 class="text-2xl font-semibold mb-4">Comments ({{ $post->comments->where('approved', true)->count() }})</h2>

    {{-- List Comments --}}
    @foreach($post->comments()->whereNull('parent_id')->where('approved', true)->latest()->get() as $comment)
        <div class="mb-4 p-4 bg-gray-100 rounded">
            <p class="font-semibold">{{ $comment->name }}
                <span class="text-gray-500 text-sm">{{ $comment->created_at->diffForHumans() }}</span>
            </p>
            <p>{{ $comment->body }}</p>

            {{-- Replies --}}
            @foreach($comment->replies as $reply)
                <div class="ml-6 mt-2 p-3 bg-gray-200 rounded">
                    <p class="font-semibold">{{ $reply->name }}
                        <span class="text-gray-500 text-sm">{{ $reply->created_at->diffForHumans() }}</span>
                    </p>
                    <p>{{ $reply->body }}</p>
                </div>
            @endforeach

            {{-- Reply Form --}}
            @auth
                @if(auth()->user()->hasAnyRole(['subscriber', 'admin']))
                    <form action="{{ route('comments.store', $post) }}" method="POST" class="mt-2 space-y-2 ml-6">
                        @csrf
                        <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                        <textarea name="body" rows="2" class="w-full border p-2 rounded" placeholder="Reply to this comment">{{ old('body') }}</textarea>
                        <button type="submit" class="px-3 py-1 bg-indigo-600 text-white rounded hover:bg-indigo-700">Reply</button>
                    </form>
                @endif
            @endauth
        </div>
    @endforeach

    {{-- Top-level Comment Form --}}
    @auth
        @if(auth()->user()->hasAnyRole(['subscriber', 'admin']))
            <div class="mt-6">
                <h3 class="text-xl font-semibold mb-2">Leave a Comment</h3>

                @if(session('success'))
                    <div class="mb-4 p-2 bg-green-200 rounded text-green-800">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('comments.store', $post) }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="parent_id" value="">
                    <textarea name="body" id="body" rows="4" class="w-full border p-2 rounded">{{ old('body') }}</textarea>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">Post Comment</button>
                </form>
            </div>
        @endif
    @else
        <p class="mt-4 text-gray-600">You must be logged in to leave a comment.</p>
    @endauth
</section>
