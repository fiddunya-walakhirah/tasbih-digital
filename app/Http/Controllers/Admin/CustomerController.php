<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', 'all');
        $today = now()->toDateString();
        $weekStart = now()->startOfWeek()->toDateString();
        $weekEnd = now()->endOfWeek()->toDateString();

        $query = User::query()
            ->where('role', User::ROLE_USER)
            ->withSum(['dhikrLogs as today_count' => fn ($q) => $q->whereDate('log_date', $today)], 'count')
            ->withSum(['dhikrLogs as week_count' => fn ($q) => $q->whereBetween('log_date', [$weekStart, $weekEnd])], 'count')
            ->withSum('dhikrLogs as total_count', 'count')
            ->withCount([
                'dhikrLogs as days_read_count' => fn ($q) => $q
                    ->where('count', '>', 0)
                    ->select(DB::raw('COUNT(DISTINCT log_date)')),
            ]);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%");
            });
        }

        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }

        $customers = $query
            ->orderByDesc('last_login_at')
            ->orderByDesc('created_at')
            ->paginate(12)
            ->withQueryString();

        return view('admin.customers.index', [
            'customers' => $customers,
            'search' => $search,
            'status' => $status,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['nullable', 'string', 'max:80'],
            'password' => ['required', 'string', 'min:8', 'max:64'],
            'daily_target' => ['nullable', 'integer', 'min:10', 'max:5000'],
        ], [
            'password.required' => 'กรุณากำหนดรหัสเข้าใช้งาน',
            'password.min' => 'รหัสเข้าใช้งานต้องมีอย่างน้อย 8 ตัวอักษร',
        ]);

        $token = User::makeAccessToken($validated['password']);
        if (User::query()->where('role', User::ROLE_USER)->where('access_token', $token)->exists()) {
            return back()->withErrors(['password' => 'รหัสเข้าใช้งานนี้มีอยู่ในระบบแล้ว กรุณาใช้รหัสอื่น']);
        }

        $nextNumber = User::query()->where('role', User::ROLE_USER)->count() + 1;
        $customer = User::create([
            'name' => ! empty($validated['name']) ? trim($validated['name']) : 'ผู้ใช้งาน #' . $nextNumber,
            'username' => 'u' . Str::lower(Str::random(7)),
            'email' => null,
            'access_token' => $token,
            'role' => User::ROLE_USER,
            'password' => Hash::make($validated['password']),
            'daily_target' => $validated['daily_target'] ?? 99,
            'is_active' => true,
        ]);

        return back()->with('status', "เพิ่มลูกค้า \"{$customer->name}\" เรียบร้อยแล้ว");
    }

    public function resetPassword(Request $request, User $customer): RedirectResponse
    {
        abort_unless($customer->role === User::ROLE_USER, 404);

        $validated = $request->validate([
            'new_password' => ['required', 'string', 'min:8', 'max:64'],
        ], [
            'new_password.required' => 'กรุณากรอกรหัสผ่านใหม่',
            'new_password.min' => 'รหัสผ่านใหม่ต้องมีอย่างน้อย 8 ตัวอักษร',
        ]);

        $newToken = User::makeAccessToken($validated['new_password']);
        $exists = User::query()
            ->where('role', User::ROLE_USER)
            ->where('access_token', $newToken)
            ->where('id', '!=', $customer->id)
            ->exists();

        if ($exists) {
            return back()->withErrors(['new_password' => 'รหัสผ่านนี้ซ้ำกับลูกค้ารายอื่น กรุณากำหนดรหัสอื่น']);
        }

        $customer->update([
            'access_token' => $newToken,
            'password' => Hash::make($validated['new_password']),
            'password_reset_at' => now(),
        ]);

        return back()->with('reset_success', [
            'name' => $customer->name,
            'new_password' => $validated['new_password'],
        ]);
    }

    public function toggleStatus(User $customer): RedirectResponse
    {
        abort_unless($customer->role === User::ROLE_USER, 404);

        $customer->update(['is_active' => ! $customer->is_active]);
        $label = $customer->is_active ? 'เปิดใช้งาน' : 'ระงับการใช้งาน';

        return back()->with('status', "{$label}บัญชี \"{$customer->name}\" เรียบร้อยแล้ว");
    }
}
