<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Dhikr;
use App\Models\DhikrLog;
use App\Models\User;
use App\Services\TasbihStatsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class TasbihController extends Controller
{
    public function tasbih(TasbihStatsService $statsService): View
    {
        /** @var User $user */
        $user = Auth::user();
        $dhikrs = Dhikr::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $stats = $statsService->getUserDashboardStats($user);

        return view('user.tasbih', [
            'user' => $user,
            'dhikrs' => $dhikrs,
            'stats' => $stats,
        ]);
    }

    public function dashboard(TasbihStatsService $statsService): View
    {
        /** @var User $user */
        $user = Auth::user();
        $stats = $statsService->getUserDashboardStats($user);

        $recentLogs = DhikrLog::query()
            ->with('dhikr')
            ->where('user_id', $user->id)
            ->where('count', '>', 0)
            ->orderByDesc('log_date')
            ->orderByDesc('last_counted_at')
            ->limit(20)
            ->get();

        return view('user.dashboard', [
            'user' => $user,
            'stats' => $stats,
            'recentLogs' => $recentLogs,
        ]);
    }

    public function increment(Request $request, TasbihStatsService $statsService): JsonResponse
    {
        $validated = $request->validate([
            'dhikr_id' => ['required', 'integer', 'exists:dhikrs,id'],
            'step' => ['nullable', 'integer', 'min:1', 'max:33'],
        ]);

        /** @var User $user */
        $user = Auth::user();
        $dhikr = Dhikr::query()->where('is_active', true)->findOrFail($validated['dhikr_id']);
        $step = (int) ($validated['step'] ?? 1);
        $today = now()->toDateString();

        $log = DB::transaction(function () use ($user, $dhikr, $step, $today) {
            $row = DhikrLog::query()
                ->where('user_id', $user->id)
                ->where('dhikr_id', $dhikr->id)
                ->whereDate('log_date', $today)
                ->lockForUpdate()
                ->first();

            if (! $row) {
                $row = DhikrLog::create([
                    'user_id' => $user->id,
                    'dhikr_id' => $dhikr->id,
                    'log_date' => $today,
                    'count' => 0,
                    'rounds_completed' => 0,
                ]);
            }

            $newCount = $row->count + $step;
            $target = max(1, (int) $dhikr->recommended_target);
            $row->update([
                'count' => $newCount,
                'rounds_completed' => intdiv($newCount, $target),
                'last_counted_at' => now(),
            ]);

            return $row->fresh();
        });

        return response()->json([
            'ok' => true,
            'dhikr_id' => $dhikr->id,
            'dhikr_count' => (int) $log->count,
            'rounds_completed' => (int) $log->rounds_completed,
            'stats' => $statsService->getUserDashboardStats($user),
        ]);
    }

    public function decrement(Request $request, TasbihStatsService $statsService): JsonResponse
    {
        $validated = $request->validate([
            'dhikr_id' => ['required', 'integer', 'exists:dhikrs,id'],
        ]);

        /** @var User $user */
        $user = Auth::user();
        $dhikr = Dhikr::findOrFail($validated['dhikr_id']);
        $today = now()->toDateString();

        $log = DB::transaction(function () use ($user, $dhikr, $today) {
            $row = DhikrLog::query()
                ->where('user_id', $user->id)
                ->where('dhikr_id', $dhikr->id)
                ->whereDate('log_date', $today)
                ->lockForUpdate()
                ->first();

            if (! $row || $row->count <= 0) {
                return $row;
            }

            $newCount = max(0, $row->count - 1);
            $target = max(1, (int) $dhikr->recommended_target);
            $row->update([
                'count' => $newCount,
                'rounds_completed' => intdiv($newCount, $target),
                'last_counted_at' => now(),
            ]);

            return $row->fresh();
        });

        return response()->json([
            'ok' => true,
            'dhikr_id' => $dhikr->id,
            'dhikr_count' => $log ? (int) $log->count : 0,
            'rounds_completed' => $log ? (int) $log->rounds_completed : 0,
            'stats' => $statsService->getUserDashboardStats($user),
        ]);
    }

    public function resetToday(Request $request, TasbihStatsService $statsService): JsonResponse
    {
        $validated = $request->validate([
            'dhikr_id' => ['required', 'integer', 'exists:dhikrs,id'],
        ]);

        /** @var User $user */
        $user = Auth::user();
        $today = now()->toDateString();

        DhikrLog::query()
            ->where('user_id', $user->id)
            ->where('dhikr_id', $validated['dhikr_id'])
            ->whereDate('log_date', $today)
            ->update([
                'count' => 0,
                'rounds_completed' => 0,
            ]);

        return response()->json([
            'ok' => true,
            'dhikr_id' => (int) $validated['dhikr_id'],
            'dhikr_count' => 0,
            'rounds_completed' => 0,
            'stats' => $statsService->getUserDashboardStats($user),
        ]);
    }

    public function updateTarget(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'daily_target' => ['required', 'integer', 'min:10', 'max:5000'],
        ], [
            'daily_target.required' => 'กรุณาระบุเป้าหมายต่อวัน',
            'daily_target.min' => 'เป้าหมายขั้นต่ำคือ 10 ครั้ง/วัน',
            'daily_target.max' => 'เป้าหมายสูงสุดคือ 5,000 ครั้ง/วัน',
        ]);

        /** @var User $user */
        $user = Auth::user();
        $user->update(['daily_target' => (int) $validated['daily_target']]);

        return back()->with('status', 'อัปเดตเป้าหมายการอ่านรายวันเรียบร้อยแล้ว');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'new_password' => ['required', 'string', 'min:8', 'max:64'],
        ], [
            'current_password.required' => 'กรุณากรอกรหัสผ่านเดิม',
            'new_password.required' => 'กรุณากรอกรหัสผ่านใหม่',
            'new_password.min' => 'รหัสผ่านใหม่ต้องมีอย่างน้อย 8 ตัวอักษร',
        ]);

        /** @var User $user */
        $user = Auth::user();
        if (! Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'รหัสผ่านเดิมไม่ถูกต้อง']);
        }

        $newToken = User::makeAccessToken($validated['new_password']);
        $exists = User::query()
            ->where('role', User::ROLE_USER)
            ->where('access_token', $newToken)
            ->where('id', '!=', $user->id)
            ->exists();

        if ($exists) {
            return back()->withErrors(['new_password' => 'รหัสผ่านนี้ถูกใช้งานแล้ว กรุณาใช้รหัสอื่น']);
        }

        $user->update([
            'access_token' => $newToken,
            'password' => Hash::make($validated['new_password']),
        ]);

        return back()->with('status', 'เปลี่ยนรหัสเข้าใช้งานเรียบร้อยแล้ว');
    }
}
