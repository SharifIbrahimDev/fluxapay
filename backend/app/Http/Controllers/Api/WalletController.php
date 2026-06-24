<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\ConvertRequest;
use App\Http\Requests\Api\FundRequest;
use App\Http\Requests\Api\TransferRequest;
use App\Http\Requests\Api\WithdrawRequest;
use App\Models\Wallet;
use App\Models\ExchangeRate;
use App\Models\Transaction;
use App\Services\WalletService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Exception;

class WalletController extends Controller
{
    protected $walletService;

    public function __construct(WalletService $walletService)
    {
        $this->walletService = $walletService;
    }

    public function index(Request $request)
    {
        return response()->json($request->user()->wallets()->with('transactions')->get());
    }

    public function show(Request $request, $currency)
    {
        $wallet = $request->user()->wallets()->where('currency', strtoupper($currency))->firstOrFail();
        return response()->json($wallet->load(['transactions' => function ($q) {
            $q->latest()->limit(20);
        }]));
    }

    public function convert(ConvertRequest $request)
    {
        $validated = $request->validated();

        $user = $request->user();
        if (!Hash::check($request->pin, $user->transaction_pin)) {
            return response()->json(['message' => 'Invalid transaction PIN.'], 403);
        }
        
        try {
            $result = $this->walletService->convert(
                $request->user(),
                strtoupper($validated['from_currency']),
                strtoupper($validated['to_currency']),
                $validated['amount']
            );

            return response()->json([
                'message' => 'Conversion successful.',
                'data'    => $result
            ]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function transfer(TransferRequest $request)
    {
        $validated = $request->validated();

        $user = $request->user();
        if (!Hash::check($request->pin, $user->transaction_pin)) {
            return response()->json(['message' => 'Invalid transaction PIN.'], 403);
        }

        try {
            $result = $this->walletService->transfer(
                $request->user(),
                $validated['recipient'],
                $validated['amount'],
                strtoupper($validated['currency'])
            );

            return response()->json([
                'message' => 'Transfer successful.',
                'data'    => $result
            ]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function getRates()
    {
        return response()->json(ExchangeRate::all());
    }

    public function fund(FundRequest $request)
    {
        $validated = $request->validated();

        try {
            $transaction = $this->walletService->fund(
                $request->user(),
                strtoupper($validated['currency']),
                $validated['amount']
            );

            return response()->json([
                'message'     => 'Wallet funded successfully.',
                'transaction' => $transaction
            ]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function withdraw(WithdrawRequest $request)
    {
        $validated = $request->validated();

        $user = $request->user();
        if (!Hash::check($request->pin, $user->transaction_pin)) {
            return response()->json(['message' => 'Invalid transaction PIN.'], 403);
        }

        try {
            $transaction = $this->walletService->withdraw(
                $request->user(),
                strtoupper($validated['currency']),
                $validated['amount'],
                [
                    'bank_name'      => $validated['bank_name'],
                    'account_number' => $validated['account_number'],
                    'account_name' => $request->input('account_name', ''), // Optional field
                ]
            );

            return response()->json([
                'message'     => 'Withdrawal request submitted.',
                'transaction' => $transaction
            ]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function transactions(Request $request)
    {
        $walletsIds = $request->user()->wallets()->pluck('id');
        $transactions = Transaction::whereIn('wallet_id', $walletsIds)
            ->with('wallet')
            ->latest()
            ->paginate(20);

        return response()->json($transactions);
    }

    public function resolveAccount($account_number)
    {
        $user = \App\Models\User::where('account_number', $account_number)->first();

        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        return response()->json([
            'name' => $user->name,
            'account_number' => $user->account_number
        ]);
    }

    public function resolveExternalAccount($account_number)
    {
        if (strlen($account_number) !== 10) {
            return response()->json(['message' => 'Invalid account number'], 400);
        }

        $data = $this->walletService->resolveExternalAccount($account_number);
        return response()->json($data);
    }
}
