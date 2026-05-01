<?php

namespace App\Services;

use App\Models\SubAccount;

class GoalAnalyticsService
{
    /**
     * Update analytics for a single sub-account.
     */
    public function analyzeGoal(SubAccount $subAccount)
    {
        if (!$subAccount->target_amount) {
            return;
        }

        // Calculate velocity (average amount saved per day)
        $daysSinceCreation = max(1, $subAccount->created_at->diffInDays(now()));
        $velocity = $subAccount->balance / $daysSinceCreation;
        $subAccount->velocity_score = $velocity;

        // If velocity is > 0, project completion date
        if ($velocity > 0 && $subAccount->balance < $subAccount->target_amount) {
            $remaining = $subAccount->target_amount - $subAccount->balance;
            $daysToComplete = $remaining / $velocity;
            $subAccount->projected_completion_date = now()->addDays((int) $daysToComplete);
            
            // Risk level assessment if there's a target date
            if ($subAccount->target_date) {
                if ($subAccount->projected_completion_date > $subAccount->target_date) {
                    $subAccount->risk_level = 'High';
                } elseif ($subAccount->projected_completion_date->diffInDays($subAccount->target_date) < 14) {
                    $subAccount->risk_level = 'Medium';
                } else {
                    $subAccount->risk_level = 'Low';
                }
            }
        } elseif ($subAccount->balance >= $subAccount->target_amount) {
            $subAccount->projected_completion_date = now();
            $subAccount->risk_level = 'Low';
        }

        $subAccount->save();
    }
}
