<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class SubscriptionController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // ---------------------------------------------------------
        // REAL DATA LOGIC (Replace this with your actual DB call later)
        // Example: $subscription = $user->subscription;
        // ---------------------------------------------------------
        
        // For now, we simulate "Real Time" data based on the logged-in user
        $subscription = (object) [
            'plan_name' => 'Premium Tier',
            'status'    => 'active', // active, cancelled, expired
            'price'     => 19.99,
            'next_billing_date' => Carbon::now()->addMonth(), // Updates automatically
            'created_at' => Carbon::now()->subMonths(2),
        ];

        // Simulate Billing History
        $invoices = [
            (object)[
                'date' => Carbon::now()->subMonth()->format('M d, Y'),
                'description' => 'Premium Tier - Monthly',
                'amount' => 19.99,
                'status' => 'Paid'
            ],
            (object)[
                'date' => Carbon::now()->subMonths(2)->format('M d, Y'),
                'description' => 'Premium Tier - Monthly',
                'amount' => 19.99,
                'status' => 'Paid'
            ]
        ];

        return view('subscription.manage', compact('subscription', 'invoices'));
    }
}