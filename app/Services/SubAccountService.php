<?php

namespace App\Services;

use App\Models\SubAccount;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\DB;

class SubAccountService
{
    protected TransactionLoggerService $logger;

    public function __construct(TransactionLoggerService $logger)
    {
        $this->logger = $logger;
    }

    public function createSubAccount(User $user, array $data)
    {
        return DB::transaction(function () use ($user, $data) {
            $currentTotalSplit = $user->subAccounts()->sum('split_percentage');
            $newSplit = $data['split_percentage'] ?? 0;

            if ($currentTotalSplit + $newSplit > 100) {
                throw new Exception("Total split cannot exceed 100%");
            }

            $subAccount = $user->subAccounts()->create([
                'name' => $data['name'],
                'target_amount' => $data['target_amount'] ?? null,
                'is_locked' => $data['is_locked'] ?? false,
                'split_percentage' => $newSplit,
                'balance' => 0,
                'type' => $data['type'] ?? 'Savings',
                'target_date' => $data['target_date'] ?? null,
            ]);

            return $subAccount;
        });
    }

    public function updateSplits(User $user, array $splits)
    {
        return DB::transaction(function () use ($user, $splits) {
            $totalSplit = array_sum(array_column($splits, 'percentage'));
            if ($totalSplit > 100) {
                throw new Exception("Total split exceeds 100%");
            }

            foreach ($splits as $splitData) {
                $subAccount = $user->subAccounts()->findOrFail($splitData['id']);
                $subAccount->split_percentage = $splitData['percentage'];
                $subAccount->save();
            }
        });
    }

    public function withdraw(SubAccount $subAccount, float $amount)
    {
        return DB::transaction(function () use ($subAccount, $amount) {
            if ($subAccount->is_locked) {
                throw new Exception("Cannot withdraw from a locked sub-account");
            }

            if ($subAccount->balance < $amount) {
                throw new Exception("Insufficient balance in sub-account");
            }

            $subAccount->balance -= $amount;
            $subAccount->save();

            $this->logger->log(
                $subAccount->user_id,
                'SUB',
                $subAccount->id,
                'WITHDRAWAL',
                -$amount,
                $subAccount->balance,
                "Sub-account withdrawal",
                'Transfers',
                request()->isMethod('post') ? 'UI' : 'System'
            );

            return $subAccount;
        });
    }

    public function delete(SubAccount $subAccount)
    {
        if ($subAccount->balance > 0) {
            throw new Exception("Cannot delete sub-account with a positive balance");
        }
        $subAccount->delete();
    }
}
