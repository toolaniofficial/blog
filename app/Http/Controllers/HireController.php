<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inquiry;

class HireController extends Controller
{
    public function index()
    {
        return view('hire.index');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email',
            'message' => 'required|string|max:1000',
        ]);

        Inquiry::create($validated);

        return redirect()->back()->with('success', 'Thanks! I will get back to you soon.');
    }
}
