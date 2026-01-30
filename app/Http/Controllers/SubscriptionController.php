<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\Payment;

class SubscriptionController extends Controller
{
    public function index()
    {
        $plans = Plan::where('is_active', true)->get();
        $subscription = auth()->user()->activeSubscription()->first();

        return view('subscription.index', compact('plans', 'subscription'));
    }

    public function checkout(Request $request)
    {
        $validated = $request->validate([
            'plan_id' => 'required|exists:plans,id'
        ]);

        $plan = Plan::findOrFail($validated['plan_id']);

        // If free plan, create subscription directly
        if ($plan->slug === 'free') {
            $subscription = Subscription::create([
                'user_id' => auth()->id(),
                'plan_id' => $plan->id,
                'status' => 'trial',
                'trial_ends_at' => now()->addDays(3),
                'started_at' => now(),
                'ends_at' => now()->addDays(3)
            ]);

            return redirect()->route('dashboard')
                ->with('success', 'Trial 3 hari berhasil diaktifkan!');
        }

        // For paid plan, redirect to Midtrans (will implement later)
        return redirect()->route('subscription.index')
            ->with('info', 'Fitur pembayaran akan segera tersedia!');
    }

    public function callback(Request $request)
    {
        // Midtrans callback handler (will implement later)
    }
}
