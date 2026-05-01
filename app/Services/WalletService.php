<?php

namespace App\Services;

use App\Models\User;
use Exception;
use Illuminate\Support\Facades\DB;

class WalletService
{
    protected TransactionLoggerService $logger;
    protected SplitEngineService $splitEngine;

    public function __construct(TransactionLoggerService $logger, SplitEngineService $splitEngine)
    {
        $this->logger = $logger;
        $this->splitEngine = $splitEngine;
    }

    public function depositToMain(User $user, float $depositAmount)
    {
        return DB::transaction(function () use ($user, $depositAmount) {
            $wallet = $user->wallet()->firstOrCreate(['user_id' => $user->id], ['balance' => 0]);
            
            // Process splits
            $totalSplitAmount = $this->splitEngine->processDeposit($user, $depositAmount);

            // Remaining stays in main wallet
            $mainAmount = $depositAmount - $totalSplitAmount;
            $wallet->balance += $mainAmount;
            $wallet->save();

            $this->logger->log(
                $user->id,
                'MAIN',
                $wallet->id,
                'DEPOSIT',
                $mainAmount,
                $wallet->balance,
                "Main deposit (remaining after splits)",
                'Income',
                request()->isMethod('post') ? 'UI' : 'System'
            );

            return $wallet;
        });
    }

    public function withdrawFromMain(User $user, float $amount)
    {
        return DB::transaction(function () use ($user, $amount) {
            $wallet = $user->wallet()->firstOrCreate(['user_id' => $user->id], ['balance' => 0]);

            if ($wallet->balance < $amount) {
                throw new Exception("Insufficient main wallet balance");
            }

            $wallet->balance -= $amount;
            $wallet->save();

            $this->logger->log(
                $user->id,
                'MAIN',
                $wallet->id,
                'WITHDRAWAL',
                -$amount,
                $wallet->balance,
                "Main wallet withdrawal",
                'Transfers',
                request()->isMethod('post') ? 'UI' : 'System'
            );

            return $wallet;
        });
    }
}
