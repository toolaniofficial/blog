<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Support\Str;

class HomeController extends Controller
{
    public function index()
    {
        $recentPosts = Post::with(['categories', 'tags'])
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($post) {
                return [
                    'id' => $post->id,
                    'title' => $post->title,
                    'excerpt' => $post->excerpt ?? Str::limit($post->content, 120), // ✅ fixed
                    'image' => $post->image,
                    'url' => route('blog.show', $post->slug),
                    'categories' => $post->categories->map(function ($cat) {
                        return [
                            'id' => $cat->id,
                            'name' => $cat->name,
                            'url' => route('categories.show', $cat->id),
                        ];
                    }),
                    'tags' => $post->tags->map(function ($tag) {
                        return [
                            'id' => $tag->id,
                            'name' => $tag->name,
                            'url' => route('tags.show', $tag->id),
                        ];
                    }),
                ];
            });

        return view('welcome', compact('recentPosts'));
    }
}
