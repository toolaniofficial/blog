<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Tag;
use App\Models\Category;


class BlogController extends Controller
{
    public function index(Request $request)
    {
        // $posts = Post::whereNotNull('published_at')
        //              ->latest('published_at')
        //              ->paginate(10);

        // return view('blog.index', compact('posts'));

        $categories = Category::all();
        $tags = Tag::all();
        $authors = User::has('posts')->get();

        $posts = Post::query()->with(['category', 'tags', 'user'])
            ->when($request->category, fn($q) => $q->where('category_id', $request->category))
            ->when($request->tag, fn($q) => $q->whereHas('tags', fn($q) => $q->where('id', $request->tag)))
            ->when($request->author, fn($q) => $q->where('user_id', $request->author))
            ->when($request->duration, function($q, $duration) {
                switch ($duration) {
                    case 'today': $q->whereDate('published_at', today()); break;
                    case 'week': $q->whereBetween('published_at', [now()->startOfWeek(), now()->endOfWeek()]); break;
                    case 'month': $q->whereMonth('published_at', now()->month); break;
                    case 'year': $q->whereYear('published_at', now()->year); break;
                }
            })
            ->published()
            ->latest()
            ->paginate(10);

        return view('blog.index', compact('posts', 'categories', 'tags', 'authors'));
    }

    public function show(Post $post)
    {
        // hide draft from viewers
        abort_unless($post->status === 'published' && $post->published_at <= now(), 404);

         // eager load comments
        $post->load(['comments' => fn($q) => $q->latest()]);

        // fetch similar posts (same category, excluding current post)
        $similarPosts = Post::where('category_id', $post->category_id)
                            ->where('id', '!=', $post->id)
                            ->where('status', 'published')
                            ->latest()
                            ->take(3)
                            ->get();

        // show publishded posts
        return view('blog.show', compact('post', 'similarPosts'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|unique:posts,slug',
            'excerpt' => 'nullable|string|max:500',
            'body' => 'required|string',
            'published_at' => 'nullable|date',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('posts', 'public');
        }

        Post::create($validated);

        return redirect()->route('blog.index')->with('success', 'Post created successfully.');
    }

}
