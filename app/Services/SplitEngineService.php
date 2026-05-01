<?php

namespace App\Services;

use App\Models\User;
use Exception;

class SplitEngineService
{
    protected TransactionLoggerService $logger;
    protected GoalAnalyticsService $analytics;

    public function __construct(TransactionLoggerService $logger, GoalAnalyticsService $analytics)
    {
        $this->logger = $logger;
        $this->analytics = $analytics;
    }

    public function processDeposit(User $user, float $depositAmount)
    {
        $subAccounts = $user->subAccounts;
        $settings = $user->settings()->firstOrCreate(['user_id' => $user->id]);
        
        $totalSplitPercentage = $subAccounts->sum('split_percentage');
        if (!$settings->smart_mode_enabled && $totalSplitPercentage > 100) {
            throw new Exception("Split exceeds 100%");
        }

        $totalSplitAmount = 0;

        foreach ($subAccounts as $sub) {
            if ($sub->split_percentage > 0) {
                // Check if already reached target
                if ($sub->target_amount !== null && $sub->balance >= $sub->target_amount) {
                    continue; // Skip this split, funds will remain in main wallet
                }

                $amount = ($depositAmount * $sub->split_percentage) / 100;

                // Cap the amount if it exceeds the target
                if ($sub->target_amount !== null && ($sub->balance + $amount) > $sub->target_amount) {
                    $amount = $sub->target_amount - $sub->balance;
                }

                $totalSplitAmount += $amount;
                
                $sub->balance += $amount;
                
                // Smart lock logic
                if ($sub->is_locked) {
                    if ($sub->target_amount !== null && $sub->balance >= $sub->target_amount) {
                        $sub->is_locked = false; // Auto-unlock on target met
                    } elseif ($sub->unlock_at !== null && $sub->unlock_at <= now()) {
                        $sub->is_locked = false; // Auto-unlock on time met
                    }
                }
                $sub->save();

                $this->logger->log(
                    $user->id,
                    'SUB',
                    $sub->id,
                    'AUTO-SPLIT',
                    $amount,
                    $sub->balance,
                    "Auto-split from main deposit",
                    'Savings',
                    'System'
                );

                // Run Analytics
                $this->analytics->analyzeGoal($sub);
            }
        }

        return $totalSplitAmount;
    }
}
