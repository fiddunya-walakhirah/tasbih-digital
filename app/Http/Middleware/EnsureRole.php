<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (! Auth::check()) {
            return $role === User::ROLE_ADMIN
                ? redirect()->route('admin.login')
                : redirect()->route('user.login');
        }

        /** @var User $user */
        $user = Auth::user();

        if (! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            $loginRoute = $role === User::ROLE_ADMIN ? 'admin.login' : 'user.login';

            return redirect()->route($loginRoute)
                ->withErrors(['auth' => 'บัญชีของท่านถูกระงับการใช้งานชั่วคราว กรุณาติดต่อผู้ดูแลระบบ']);
        }

        if ($user->role !== $role) {
            return $user->isAdmin()
                ? redirect()->route('admin.dashboard')
                : redirect()->route('user.tasbih');
        }

        return $next($request);
    }
}
