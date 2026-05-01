<?php

namespace App\Services;

use App\Models\Transaction;

class TransactionLoggerService
{
    public function log(
        int $userId,
        string $accountType,
        ?int $accountId,
        string $type,
        float $amount,
        float $balanceAfter,
        string $description,
        string $category = 'Transfers',
        string $actionSource = 'System'
    ): Transaction {
        $ipAddress = request()->ip();
        $userAgent = request()->userAgent();

        return Transaction::create([
            'user_id' => $userId,
            'account_type' => $accountType,
            'account_id' => $accountId,
            'type' => $type,
            'amount' => $amount,
            'balance_after' => $balanceAfter,
            'description' => $description,
            'category' => $category,
            'action_source' => $actionSource,
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent,
        ]);
    }
}
