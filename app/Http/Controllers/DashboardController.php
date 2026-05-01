<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user()->load(['wallet', 'subAccounts']);
        $wallet = $user->wallet ?? $user->wallet()->create(['balance' => 0]);
        
        $transactions = $user->transactions()->latest()->take(5)->get();

        return Inertia::render('Dashboard', [
            'wallet' => $wallet,
            'subAccounts' => $user->subAccounts,
            'recentTransactions' => $transactions,
            'onboardingCompleted' => $user->has_completed_onboarding,
        ]);
    }

    public function completeOnboarding(Request $request)
    {
        $request->user()->update(['has_completed_onboarding' => true]);
        return redirect()->back();
    }
}
