<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Post;
use App\Models\Inquiry;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'projectsCount'  => Project::count(),
            'postsCount'     => Post::count(),
            'inquiriesCount' => Inquiry::count(),

            // small previews you can show on the dashboard (optional)
            'latestProjects' => Project::latest()->take(5)->get(),
            'latestPosts'    => Post::whereNotNull('published_at')->latest('published_at')->take(5)->get(),
            'latestInquiries'=> Inquiry::latest()->take(5)->get(),
        ]);
    }
}
