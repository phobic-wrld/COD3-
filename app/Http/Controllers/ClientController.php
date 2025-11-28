<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Blog;

class ClientController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();

        // 1. Prepare Data for the View
        $memberSince = $user->created_at->format('M Y');
        $totalBlogs = Blog::count();
        $latestBlog = Blog::latest()->first();

        // 2. Mock Subscription Data 
        // (Since we use One-Time Payments, we simulate a "subscription" object so the view works)
        $hasPremiumAccess = $user->paidBlogs()->exists(); // Check if they bought anything

        $subscription = (object) [
            'status' => $hasPremiumAccess ? 'active' : 'inactive',
            'plan'   => $hasPremiumAccess ? 'Premium Member' : 'Free Tier',
            'ends_at' => null, // Lifetime access
            'next_bill' => 'Never (One-time payment)',
        ];

        return view('client.dashboard', compact(
            'user', 
            'memberSince', 
            'totalBlogs', 
            'latestBlog', 
            'subscription'
        ));
    }
}