{{-- resources/views/client/subscription.blade.php --}}
@extends('layouts.app')

@section('title', 'Manage Subscription')

@section('content')
<div class="min-h-screen bg-gray-900 text-gray-100 py-12">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">

        <!-- Header -->
        <div class="text-center mb-16">
            <h1 class="text-6xl font-black mb-6 bg-gradient-to-r from-indigo-400 via-purple-500 to-pink-500 bg-clip-text text-transparent">
                Manage Subscription
            </h1>
            <p class="text-xl text-gray-400">Your access, your control — everything in one place.</p>
            <p class="text-sm text-gray-500 mt-2">
                Customer ID: <span class="font-mono text-indigo-400">USR-{{ str_pad(Auth::id(), 6, '0', STR_PAD_LEFT) }}</span>
            </p>
        </div>

        <!-- Current Plan Card -->
        <div class="bg-gradient-to-br from-gray-800 via-gray-850 to-gray-900 rounded-3xl p-10 border {{ data_get($subscription, 'status') === 'active' ? 'border-green-500/40 shadow-green-500/20' : 'border-red-500/30 shadow-red-500/10' }} shadow-2xl relative overflow-hidden">
            
            <div class="absolute inset-0 opacity-20">
                <div class="absolute inset-0 bg-gradient-to-br from-indigo-600/20 to-purple-600/20 blur-3xl"></div>
            </div>

            <div class="relative z-10 flex flex-col lg:flex-row justify-between items-start gap-8">
                <div>
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-16 h-16 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl flex items-center justify-center shadow-xl">
                            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-3xl font-bold text-white">Current Plan</h2>
                            <p class="text-2xl font-black text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-purple-500">
                                {{ ucfirst(data_get($subscription, 'plan', 'Free')) }}
                            </p>
                        </div>
                    </div>

                    @if(data_get($subscription, 'status') === 'active')
                        <div class="space-y-3">
                            <p class="text-gray-300 text-lg">
                                Next billing: 
                                <span class="text-white font-bold">
                                    {{ optional(data_get($subscription, 'ends_at'))->format('d M Y') ?? 'Never' }}
                                </span>
                            </p>
                            <p class="text-gray-300 text-lg">
                                Amount: 
                                <span class="text-green-400 font-bold text-2xl">
                                    KSh {{ number_format(data_get($subscription, 'price', 0)) }}
                                </span>
                                <span class="text-gray-500">/ month</span>
                            </p>
                            @if(optional(data_get($subscription, 'ends_at'))?->isFuture())
                                <p class="text-sm text-green-400 flex items-center gap-2">
                                    <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
                                    Active until {{ optional(data_get($subscription, 'ends_at'))->format('d M Y') }}
                                </p>
                            @endif
                        </div>
                    @else
                        <div class="text-red-400">
                            <p class="text-2xl font-bold">No Active Subscription</p>
                            <p class="text-gray-400 mt-2">Upgrade now to access premium content.</p>
                        </div>
                    @endif
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col gap-4 w-full lg:w-auto">
                    @if(data_get($subscription, 'status') === 'active')
                        <button class="bg-red-600 hover:bg-red-700 text-white font-bold py-4 px-8 rounded-2xl shadow-lg transition transform hover:scale-105">
                            Cancel Subscription
                        </button>
                        <button class="bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-bold py-4 px-8 rounded-2xl shadow-xl transition transform hover:scale-105">
                            Upgrade Plan
                        </button>
                    @else
                        <a href="{{ route('pricing') ?? '#' }}" class="block text-center bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 text-white font-black text-xl py-5 px-10 rounded-2xl shadow-2xl transition transform hover:scale-105">
                            Upgrade Now
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Payment History -->
        <div class="mt-16">
            <h3 class="text-3xl font-bold text-white mb-8 flex items-center gap-3">
                <svg class="w-10 h-10 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                </svg>
                Payment History
            </h3>

            <div class="bg-gray-800/50 backdrop-blur-sm rounded-3xl border border-gray-700 overflow-hidden shadow-2xl">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-gray-900/70 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">
                                <th class="px-8 py-5">Date</th>
                                <th class="px-8 py-5">Transaction ID</th>
                                <th class="px-8 py-5">Plan</th>
                                <th class="px-8 py-5">Amount</th>
                                <th class="px-8 py-5">Status</th>
                                <th class="px-8 py-5 text-right">Receipt</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-700">
                            @forelse($payments ?? [] as $payment)
                                <tr class="hover:bg-gray-700/30 transition">
                                    <td class="px-8 py-6 text-gray-300">{{ $payment->created_at?->format('d M Y') ?? '—' }}</td>
                                    <td class="px-8 py-6 font-mono text-indigo-400 text-sm">{{ $payment->transaction_id ?? '—' }}</td>
                                    <td class="px-8 py-6 text-white font-medium">{{ ucfirst($payment->plan ?? 'Standard') }}</td>
                                    <td class="px-8 py-6 text-green-400 font-bold">KSh {{ number_format($payment->amount ?? 0) }}</td>
                                    <td class="px-8 py-6">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold
                                            {{ ($payment->status ?? '') === 'completed' ? 'bg-green-500/20 text-green-400' : 'bg-yellow-500/20 text-yellow-400' }}">
                                            {{ ucfirst($payment->status ?? 'pending') }}
                                        </span>
                                    </td>
                                    <td class="px-8 py-6 text-right">
                                        <a href="#" class="text-indigo-400 hover:text-white font-medium transition">Download</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-8 py-16 text-center text-gray-500">
                                        <div class="text-6xl mb-4">Empty</div>
                                        <p class="text-xl">No payments yet. Your journey starts when you upgrade!</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Back -->
        <div class="mt-16 text-center">
            <a href="{{ route('client.dashboard') }}" class="inline-flex items-center gap-3 text-gray-400 hover:text-white transition text-lg font-medium">
                Back to Dashboard
            </a>
        </div>
    </div>
</div>
@endsection