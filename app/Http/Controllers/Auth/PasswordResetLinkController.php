<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Traits\ResetPasswordOtp;
use Illuminate\Http\Request;

class PasswordResetLinkController extends Controller
{
    use ResetPasswordOtp;
    /**
     * Handle an incoming password reset link request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */

    public function store(Request $request)
    {
        return $this->sendResetCode($request);
    }

    public function storeVendor(Request $request)
    {
        return $this->sendResetCode($request, 'vendor');
    }

    private function sendResetCode(Request $request, ?string $requiredRole = null)
    {
        $validated = $request->validate([
            'email' => 'required|email|exists:users,email'
        ]);
        $user = User::whereEmail($validated['email'])->first();
        if ($requiredRole && ! $user->hasRole($requiredRole)) {
            return error('Account not found for this portal.', 404);
        }
        $this->fullfill($user, 'Please use this code to reset your Password.');
        return success(['message' => 'Password reset code sent.']);
    }
}
