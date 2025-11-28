<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Blog; // Make sure this Model exists!
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Real subscription data from DB
        $subscription = (object) [
            'status' => $user->subscription_status ?? 'inactive',
            'plan' => $user->subscription_plan ?? 'Free Tier',
            'ends_at' => $user->subscription_ends_at,
            'next_bill' => $user->subscription_ends_at?->format('M d, Y'),
        ];

        // Grace period: if subscription ended in last 3 days → still "active"
        if ($subscription->status === 'active' && $subscription->ends_at?->isPast()) {
            if ($subscription->ends_at->diffInDays(now()) <= 3) {
                // still show as active (grace period)
            } else {
                $subscription->status = 'expired';
            }
        }

        $memberSince = $user->created_at->format('M Y');

        $totalBlogs = class_exists(\App\Models\Blog::class)
            ? \App\Models\Blog::count()
            : 0;
        $latestBlog = class_exists(\App\Models\Blog::class)
            ? \App\Models\Blog::latest()->first()
            : null;

        return view('client.dashboard', compact(
            'user',
            'memberSince',
            'totalBlogs',
            'latestBlog',
            'subscription'
        ));
    }
}