<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\User; // Import User
use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Checkout\Session;
use Stripe\Webhook;
use Stripe\Exception\SignatureVerificationException;

class PaymentController extends Controller
{
    public function checkout(Blog $blog)
    {
        Stripe::setApiKey(config('services.stripe.secret'));

        // 1. Get Currency (Default to 'usd' if not set)
        $currency = strtolower(config('services.stripe.currency', 'usd'));

        // 2. Set Amount based on Currency
        // Stripe expects amounts in the smallest unit (e.g., cents).
        if ($currency === 'kes') {
            // Minimum allowed is ~$0.50 (approx KSh 70). 
            // Let's charge KSh 150.00 to be safe.
            $amount = 15000; // 150.00 KES
            $displayAmount = 'KES 150.00';
        } else {
            // Charge $0.99
            $amount = 99;
            $displayAmount = '$0.99';
        }

        $session = Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [
                [
                    'price_data' => [
                        'currency' => $currency,
                        'product_data' => [
                            'name' => 'Premium Article: ' . $blog->title,
                            'description' => 'Lifetime access | Price: ' . $displayAmount,
                            'images' => $blog->image_url ? [$blog->image_url] : [],
                        ],
                        'unit_amount' => $amount,
                    ],
                    'quantity' => 1,
                ]
            ],
            'mode' => 'payment',
            'success_url' => route('payment.success') . '?session_id={CHECKOUT_SESSION_ID}&blog_id=' . $blog->id,
            'cancel_url' => route('payment.cancel') . '?blog_id=' . $blog->id,
            'metadata' => [
                'blog_id' => $blog->id,
                'user_id' => auth()->id(),
            ],
            'customer_email' => auth()->user()->email,
        ]);

        return redirect($session->url, 303);
    }

    public function success(Request $request)
{
    $sessionId = $request->query('session_id');
    $blogId    = $request->query('blog_id');

    if (!$sessionId || !$blogId) {
        return redirect()->route('blog.index')->with('error', 'Invalid session.');
    }

    // Verify with Stripe
    \Stripe\Stripe::setApiKey(config('services.stripe.secret'));
    
    try {
        $session = \Stripe\Checkout\Session::retrieve($sessionId);

        if ($session->payment_status === 'paid') {
            
            // 1. UNLOCK: Save to Database
            $user = auth()->user();
            $user->paidBlogs()->syncWithoutDetaching($blogId);

            // 2. REDIRECT: Go back to the blog show page
            return redirect()
                ->route('blog.show', $blogId)
                ->with('success', 'Payment successful! Enjoy your article.');
        }
    } catch (\Exception $e) {
        return redirect()->route('blog.show', $blogId)->with('error', 'Payment failed.');
    }

    return redirect()->route('blog.index');
}

    public function cancel(Request $request)
    {
        $blogId = $request->query('blog_id');
        return redirect()
            ->route('blog.show', $blogId ?? 1)
            ->with('error', 'Payment cancelled.');
    }

    public function webhook(Request $request)
    {
        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $endpointSecret = config('services.stripe.webhook_secret');

        try {
            $event = Webhook::constructEvent($payload, $sigHeader, $endpointSecret);
        } catch (\Exception $e) {
            return response('Webhook Error', 400);
        }

        if ($event->type === 'checkout.session.completed') {
            $session = $event->data->object;

            if ($session->payment_status === 'paid') {
                $blogId = $session->metadata->blog_id ?? null;
                $userId = $session->metadata->user_id ?? null;

                if ($blogId && $userId) {
                    $user = User::find($userId);
                    if ($user) {
                        // Use the same relationship name as User model
                        $user->paidBlogs()->syncWithoutDetaching($blogId);
                    }
                }
            }
        }

        return response('Webhook Handled', 200);
    }
}