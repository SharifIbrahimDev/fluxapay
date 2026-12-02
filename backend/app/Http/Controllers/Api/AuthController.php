<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\ChangePinRequest;
use App\Http\Requests\Api\ForgotPasswordRequest;
use App\Models\User;
use App\Services\WalletService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use App\Http\Requests\Api\RegisterRequest;
use App\Http\Requests\Api\LoginRequest;
use App\Http\Requests\Api\ResetPasswordRequest;
use App\Http\Requests\Api\SetPinRequest;

class AuthController extends Controller
{
    protected $walletService;

    public function __construct(WalletService $walletService)
    {
        $this->walletService = $walletService;
    }

    public function register(RegisterRequest $request)
    {
        $validated = $request->validated();

        $accountNumber = $this->generateAccountNumber();

        $user = User::create([
            'name'           => $validated['name'],
            'email'          => $validated['email'],
            'phone'          => $validated['phone'],
            'password'       => Hash::make($validated['password']),
            'account_number' => $accountNumber,
            'status'         => 'active',
        ]);

        $this->walletService->ensureWalletsExist($user);

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user->load('wallets'),
        ]);
    }

    public function login(LoginRequest $request)
    {
        $validated = $request->validated();

        $user = User::where('email', $validated['email'])->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Invalid credentials.'],
            ]);
        }

        if ($user->status !== 'active') {
            return response()->json(['message' => 'Account is suspended.'], 403);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user->load('wallets'),
        ]);
    }

    public function setPin(SetPinRequest $request)
    {
        $validated = $request->validated();

        $user = $request->user();
        $user->transaction_pin = Hash::make($validated['pin']);
        $user->save();

        return response()->json(['message' => 'Transaction PIN set successfully.']);
    }

    public function changePin(ChangePinRequest $request)
    {
        $validated = $request->validated();

        $user = $request->user();
        if (!Hash::check($request->old_pin, $user->transaction_pin)) {
            return response()->json(['message' => 'Invalid transaction PIN.'], 403);
        }

        $user->transaction_pin = Hash::make($validated['new_pin']);
        $user->save();

        return response()->json(['message' => 'Transaction PIN updated successfully.']);
    }

    public function user(Request $request)
    {
        return response()->json($request->user()->load('wallets'));
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Logged out successfully.']);
    }

    public function forgotPassword(ForgotPasswordRequest $request)
    {
        $validated = $request->validated();

        $user = User::where('email', $validated['email'])->first();

        if (!$user) {
            return response()->json(['message' => 'Email address not found in our records.'], 404);
        }

        // In a real application, you would generate a unique token and send an email.
        // For this premium MVP, we'll simulate the process with a demo token.
        return response()->json([
            'message' => 'Password reset instructions have been sent to your email.',
            'reset_token' => 'PREMIUM_RESET_TOKEN_' . strtoupper(substr(md5($user->email), 0, 8))
        ]);
    }

    public function resetPassword(ResetPasswordRequest $request)
    {
        $validated = $request->validated();

        $user = User::where('email', $validated['email'])->first();

        if (!$user) {
            return response()->json(['message' => 'User account not found.'], 404);
        }

        // Simulating token verification
        $expectedToken = 'PREMIUM_RESET_TOKEN_' . strtoupper(substr(md5($user->email), 0, 8));
        if ($validated['token'] !== $expectedToken) {
            return response()->json(['message' => 'Invalid or expired reset token.'], 422);
        }

        $user->password = Hash::make($validated['password']);
        $user->save();

        return response()->json(['message' => 'Your password has been successfully reset.']);
    }

    private function generateAccountNumber()
    {
        do {
            $number = '20' . str_pad(mt_rand(0, 99999999), 8, '0', STR_PAD_LEFT);
        } while (User::where('account_number', $number)->exists());

        return $number;
    }
}
