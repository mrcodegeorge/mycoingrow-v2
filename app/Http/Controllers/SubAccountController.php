<?php

namespace App\Http\Controllers;

use App\Services\SubAccountService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class SubAccountController extends Controller
{
    protected SubAccountService $subAccountService;

    public function __construct(SubAccountService $subAccountService)
    {
        $this->subAccountService = $subAccountService;
    }

    public function index(Request $request)
    {
        return Inertia::render('SubAccounts/Index', [
            'subAccounts' => $request->user()->subAccounts,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'target_amount' => 'nullable|numeric|min:1',
            'split_percentage' => 'nullable|numeric|min:0|max:100',
            'is_locked' => 'boolean',
        ]);

        try {
            $this->subAccountService->createSubAccount($request->user(), $request->all());
            return redirect()->back()->with('success', 'Sub-account created.');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function updateSplits(Request $request)
    {
        $request->validate([
            'splits' => 'required|array',
            'splits.*.id' => 'required|exists:sub_accounts,id',
            'splits.*.percentage' => 'required|numeric|min:0|max:100',
        ]);

        try {
            $this->subAccountService->updateSplits($request->user(), $request->splits);
            return redirect()->back()->with('success', 'Splits updated.');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function withdraw(Request $request, $id)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
        ]);

        $subAccount = $request->user()->subAccounts()->findOrFail($id);

        try {
            $this->subAccountService->withdraw($subAccount, $request->amount);
            return redirect()->back()->with('success', 'Withdrawal successful.');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function destroy(Request $request, $id)
    {
        $subAccount = $request->user()->subAccounts()->findOrFail($id);

        try {
            $this->subAccountService->delete($subAccount);
            return redirect()->back()->with('success', 'Goal deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
