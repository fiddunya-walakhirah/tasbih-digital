<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class UserAuthController extends Controller
{
    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            /** @var User $user */
            $user = Auth::user();
            return $user->isAdmin()
                ? redirect()->route('admin.dashboard')
                : redirect()->route('user.tasbih');
        }

        return view('auth.user-login');
    }

    /**
     * Single-field entry for customers:
     * - Minimum 8 characters, no email/username required.
     * - Existing code logs straight into that account.
     * - New code automatically creates a customer account on first use.
     */
    public function enter(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'access_code' => ['required', 'string', 'min:8', 'max:64'],
        ], [
            'access_code.required' => 'กรุณากรอกรหัสเข้าใช้งาน',
            'access_code.min' => 'รหัสเข้าใช้งานต้องมีอย่างน้อย 8 ตัวอักษร',
        ]);

        $code = $validated['access_code'];
        $token = User::makeAccessToken($code);

        $user = User::query()
            ->where('role', User::ROLE_USER)
            ->where('access_token', $token)
            ->first();

        if ($user) {
            if (! $user->is_active) {
                return back()->withErrors([
                    'access_code' => 'บัญชีนี้ถูกระงับการใช้งาน กรุณาติดต่อผู้ดูแลระบบ',
                ]);
            }

            $user->update(['last_login_at' => now()]);
        } else {
            $nextNumber = User::query()->where('role', User::ROLE_USER)->count() + 1;
            $user = User::create([
                'name' => 'ผู้ใช้งาน #' . $nextNumber,
                'username' => 'u' . Str::lower(Str::random(7)),
                'email' => null,
                'access_token' => $token,
                'role' => User::ROLE_USER,
                'password' => Hash::make($code),
                'daily_target' => 99,
                'is_active' => true,
                'last_login_at' => now(),
            ]);
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect()->route('user.tasbih');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('user.login');
    }
}
