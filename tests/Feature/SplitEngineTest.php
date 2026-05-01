<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\WalletService;
use App\Services\SubAccountService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SplitEngineTest extends TestCase
{
    use RefreshDatabase;

    public function test_deposit_splits_correctly()
    {
        $user = User::factory()->create();
        
        $subService = app(SubAccountService::class);
        $walletService = app(WalletService::class);
        
        $subService->createSubAccount($user, [
            'name' => 'Travel',
            'split_percentage' => 30,
        ]);
        
        $subService->createSubAccount($user, [
            'name' => 'Savings',
            'split_percentage' => 20,
        ]);

        $walletService->depositToMain($user, 1000);

        $this->assertEquals(500, $user->wallet->balance);
        $this->assertEquals(300, $user->subAccounts()->where('name', 'Travel')->first()->balance);
        $this->assertEquals(200, $user->subAccounts()->where('name', 'Savings')->first()->balance);
        
        $this->assertEquals(3, $user->transactions()->count());
    }

    public function test_cannot_exceed_100_percent()
    {
        $user = User::factory()->create();
        $subService = app(SubAccountService::class);
        
        $subService->createSubAccount($user, [
            'name' => 'Travel',
            'split_percentage' => 80,
        ]);
        
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage("Total split cannot exceed 100%");
        
        $subService->createSubAccount($user, [
            'name' => 'Savings',
            'split_percentage' => 30,
        ]);
    }
}
