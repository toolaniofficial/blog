<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Post;
use App\Models\Category;
use App\Models\Tag;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->input('q');

        if (!$query) {
            return redirect()->back()->with('error', 'Please enter a search term.');
        }

        // Search Projects by title
        $projects = Project::where('title', 'LIKE', "%{$query}%")->get();

        // Search Posts by title, excerpt, body
        $posts = Post::where('title', 'LIKE', "%{$query}%")
                     ->orWhere('excerpt', 'LIKE', "%{$query}%")
                     ->orWhere('body', 'LIKE', "%{$query}%")
                     ->get();

        // Search Categories by name and get related posts
        $categories = Category::where('name', 'LIKE', "%{$query}%")->get();
        $categoryPosts = $categories->flatMap(function($category) {
            return $category->posts;
        });

        // Search Tags by name and get related posts
        $tags = Tag::where('name', 'LIKE', "%{$query}%")->get();
        $tagPosts = $tags->flatMap(function($tag) {
            return $tag->posts;
        });

        // Merge all posts and remove duplicates
        $allPosts = $posts->merge($categoryPosts)->merge($tagPosts)->unique('id');

        return view('search.results', [
            'query' => $query,
            'projects' => $projects,
            'posts' => $allPosts,
            'categories' => $categories,
            'tags' => $tags,
        ]);
    }
}
