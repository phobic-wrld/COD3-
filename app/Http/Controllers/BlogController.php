<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Blog;

class BlogController extends Controller
{
    // List all blogs with optional filtering by category and searching by title
    public function index(Request $request)
    {
        $query = Blog::query();

        if ($request->has('category') && $request->category != '') {
            $query->where('category', $request->category);
        }

        if ($request->has('search') && $request->search != '') {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $blogs = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('blog.index', compact('blogs'));
    }

    // Show single blog details, with access control for premium content
   
public function show($id)
{
    $blog = \App\Models\Blog::findOrFail($id);
    $user = auth()->user();

    // LOGIC: If Premium AND (User not logged in OR User hasn't paid) -> Show Locked View
    if ($blog->premium) {
        if (!$user || !$user->hasAccessToBlog($blog)) {
            // Load the Preview/Paywall page
            return view('blog.premium_preview', compact('blog'));
        }
    }

    // OTHERWISE: Show the Full Content
    return view('blog.show', compact('blog'));
}
}
