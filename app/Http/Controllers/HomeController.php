<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Blog; // <--- MAKE SURE TO ADD THIS LINE

class HomeController extends Controller
{
    public function index()
    {
        // 1. Fetch the 3 newest blogs
        $latestPosts = Blog::latest()->take(3)->get();

        // 2. Pass the variable to the view
        // Note: Ensure the view path matches your folder structure 'frontend.home'
        return view('frontend.home', compact('latestPosts'));
    }
}