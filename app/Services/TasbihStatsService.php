<?php

namespace App\Services;

use App\Models\Dhikr;
use App\Models\DhikrLog;
use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

class TasbihStatsService
{
    private const THAI_DAY_SHORT = [
        1 => 'จ.',
        2 => 'อ.',
        3 => 'พ.',
        4 => 'พฤ.',
        5 => 'ศ.',
        6 => 'ส.',
        7 => 'อา.',
    ];

    private const THAI_DAY_NAME = [
        1 => 'จันทร์',
        2 => 'อังคาร',
        3 => 'พุธ',
        4 => 'พฤหัสบดี',
        5 => 'ศุกร์',
        6 => 'เสาร์',
        7 => 'อาทิตย์',
    ];

    private const CHART_COLORS = [
        '#059669',
        '#0d9488',
        '#d97706',
        '#2563eb',
        '#7c3aed',
        '#db2777',
        '#0284c7',
    ];

    /**
     * Build comprehensive daily and weekly statistics for a customer dashboard.
     */
    public function getUserDashboardStats(User $user): array
    {
        $now = now();
        $today = $now->toDateString();
        $weekStart = $now->copy()->startOfWeek(CarbonInterface::MONDAY);
        $weekEnd = $weekStart->copy()->endOfWeek(CarbonInterface::SUNDAY);

        $dailyTarget = max(1, (int) $user->daily_target);

        // Today's totals
        $todayLogs = DhikrLog::query()
            ->where('user_id', $user->id)
            ->whereDate('log_date', $today)
            ->get()
            ->keyBy('dhikr_id');

        $todayTotalCount = (int) $todayLogs->sum('count');
        $todayRounds = (int) $todayLogs->sum('rounds_completed');
        $todayPercent = min(100, (int) round(($todayTotalCount / $dailyTarget) * 100));

        // All active dates (distinct dates with count > 0)
        $activeDates = DhikrLog::query()
            ->where('user_id', $user->id)
            ->where('count', '>', 0)
            ->selectRaw('log_date as active_date')
            ->groupBy('log_date')
            ->orderByDesc('active_date')
            ->pluck('active_date')
            ->map(fn ($d) => Carbon::parse($d)->toDateString())
            ->values();

        $totalDaysRead = $activeDates->count();
        $readToday = $activeDates->contains($today);
        $currentStreak = $this->calculateStreak($activeDates, $now);

        // Total lifetime count
        $totalAllTimeCount = (int) DhikrLog::query()
            ->where('user_id', $user->id)
            ->sum('count');

        // Current week day-by-day summary (Mon-Sun)
        $weekLogsByDate = DhikrLog::query()
            ->where('user_id', $user->id)
            ->whereBetween('log_date', [$weekStart->toDateString(), $weekEnd->toDateString()])
            ->selectRaw('log_date as date_key, SUM(count) as total_count, SUM(rounds_completed) as total_rounds')
            ->groupBy('log_date')
            ->get()
            ->keyBy(fn ($row) => Carbon::parse($row->date_key)->toDateString());

        $weeklyDays = [];
        $weeklyActiveDays = 0;
        $weeklyTotalCount = 0;

        for ($i = 0; $i < 7; $i++) {
            $day = $weekStart->copy()->addDays($i);
            $dateKey = $day->toDateString();
            $dayRow = $weekLogsByDate->get($dateKey);
            $dayCount = $dayRow ? (int) $dayRow->total_count : 0;
            $hasRead = $dayCount > 0;
            if ($hasRead) {
                $weeklyActiveDays++;
            }
            $weeklyTotalCount += $dayCount;

            $isoDay = (int) $day->isoWeekday();
            $weeklyDays[] = [
                'date' => $dateKey,
                'day_label' => $day->format('d/m'),
                'day_short' => self::THAI_DAY_SHORT[$isoDay],
                'day_name' => self::THAI_DAY_NAME[$isoDay],
                'count' => $dayCount,
                'rounds' => $dayRow ? (int) $dayRow->total_rounds : 0,
                'target' => $dailyTarget,
                'percent' => min(100, (int) round(($dayCount / $dailyTarget) * 100)),
                'has_read' => $hasRead,
                'is_today' => $dateKey === $today,
            ];
        }

        $weeklyTarget = $dailyTarget * 7;
        $weeklyPercent = min(100, (int) round(($weeklyTotalCount / max(1, $weeklyTarget)) * 100));
        $weeklyDaysPercent = (int) round(($weeklyActiveDays / 7) * 100);

        // Weekly breakdown by Dhikr for circular doughnut chart
        $dhikrBreakdown = DhikrLog::query()
            ->join('dhikrs', 'dhikrs.id', '=', 'dhikr_logs.dhikr_id')
            ->where('dhikr_logs.user_id', $user->id)
            ->whereBetween('dhikr_logs.log_date', [$weekStart->toDateString(), $weekEnd->toDateString()])
            ->where('dhikr_logs.count', '>', 0)
            ->selectRaw('dhikrs.id, dhikrs.title_th, dhikrs.arabic_text, dhikrs.transliteration, SUM(dhikr_logs.count) as total_count')
            ->groupBy('dhikrs.id', 'dhikrs.title_th', 'dhikrs.arabic_text', 'dhikrs.transliteration')
            ->orderByDesc('total_count')
            ->get()
            ->values()
            ->map(function ($row, $idx) {
                return [
                    'id' => $row->id,
                    'title_th' => $row->title_th,
                    'arabic_text' => $row->arabic_text,
                    'transliteration' => $row->transliteration,
                    'total_count' => (int) $row->total_count,
                    'color' => self::CHART_COLORS[$idx % count(self::CHART_COLORS)],
                ];
            });

        return [
            'today_date' => $today,
            'week_range_label' => $weekStart->format('d/m/Y') . ' - ' . $weekEnd->format('d/m/Y'),
            'daily_target' => $dailyTarget,
            'today_total_count' => $todayTotalCount,
            'today_rounds' => $todayRounds,
            'today_percent' => $todayPercent,
            'read_today' => $readToday,
            'total_days_read' => $totalDaysRead,
            'current_streak' => $currentStreak,
            'total_all_time_count' => $totalAllTimeCount,
            'weekly_active_days' => $weeklyActiveDays,
            'weekly_days_percent' => $weeklyDaysPercent,
            'weekly_total_count' => $weeklyTotalCount,
            'weekly_target' => $weeklyTarget,
            'weekly_percent' => $weeklyPercent,
            'weekly_days' => $weeklyDays,
            'today_logs_by_dhikr' => $todayLogs->map(fn ($log) => [
                'count' => (int) $log->count,
                'rounds_completed' => (int) $log->rounds_completed,
            ])->toArray(),
            'dhikr_breakdown' => $dhikrBreakdown->toArray(),
        ];
    }

    /**
     * Build overview analytics for the admin dashboard.
     */
    public function getAdminDashboardStats(): array
    {
        $now = now();
        $today = $now->toDateString();
        $weekStart = $now->copy()->startOfWeek(CarbonInterface::MONDAY);
        $weekEnd = $weekStart->copy()->endOfWeek(CarbonInterface::SUNDAY);

        $customerQuery = User::query()->where('role', User::ROLE_USER);
        $totalCustomers = (clone $customerQuery)->count();
        $activeAccountCount = (clone $customerQuery)->where('is_active', true)->count();

        $customersReadToday = DhikrLog::query()
            ->join('users', 'users.id', '=', 'dhikr_logs.user_id')
            ->where('users.role', User::ROLE_USER)
            ->whereDate('dhikr_logs.log_date', $today)
            ->where('dhikr_logs.count', '>', 0)
            ->distinct('dhikr_logs.user_id')
            ->count('dhikr_logs.user_id');

        $customersReadWeek = DhikrLog::query()
            ->join('users', 'users.id', '=', 'dhikr_logs.user_id')
            ->where('users.role', User::ROLE_USER)
            ->whereBetween('dhikr_logs.log_date', [$weekStart->toDateString(), $weekEnd->toDateString()])
            ->where('dhikr_logs.count', '>', 0)
            ->distinct('dhikr_logs.user_id')
            ->count('dhikr_logs.user_id');

        $todayTotalDhikr = (int) DhikrLog::query()
            ->join('users', 'users.id', '=', 'dhikr_logs.user_id')
            ->where('users.role', User::ROLE_USER)
            ->whereDate('dhikr_logs.log_date', $today)
            ->sum('dhikr_logs.count');

        $weekTotalDhikr = (int) DhikrLog::query()
            ->join('users', 'users.id', '=', 'dhikr_logs.user_id')
            ->where('users.role', User::ROLE_USER)
            ->whereBetween('dhikr_logs.log_date', [$weekStart->toDateString(), $weekEnd->toDateString()])
            ->sum('dhikr_logs.count');

        $allTimeTotalDhikr = (int) DhikrLog::query()
            ->join('users', 'users.id', '=', 'dhikr_logs.user_id')
            ->where('users.role', User::ROLE_USER)
            ->sum('dhikr_logs.count');

        $todayActivePercent = $totalCustomers > 0
            ? min(100, (int) round(($customersReadToday / $totalCustomers) * 100))
            : 0;
        $weeklyEngagementPercent = $totalCustomers > 0
            ? min(100, (int) round(($customersReadWeek / $totalCustomers) * 100))
            : 0;
        $activeAccountPercent = $totalCustomers > 0
            ? min(100, (int) round(($activeAccountCount / $totalCustomers) * 100))
            : 0;

        // Weekly daily totals across all customers
        $dailyRows = DhikrLog::query()
            ->join('users', 'users.id', '=', 'dhikr_logs.user_id')
            ->where('users.role', User::ROLE_USER)
            ->whereBetween('dhikr_logs.log_date', [$weekStart->toDateString(), $weekEnd->toDateString()])
            ->selectRaw('dhikr_logs.log_date as date_key, SUM(dhikr_logs.count) as total_count, COUNT(DISTINCT CASE WHEN dhikr_logs.count > 0 THEN dhikr_logs.user_id END) as active_users')
            ->groupBy('dhikr_logs.log_date')
            ->get()
            ->keyBy(fn ($row) => Carbon::parse($row->date_key)->toDateString());

        $weeklySeries = [];
        for ($i = 0; $i < 7; $i++) {
            $day = $weekStart->copy()->addDays($i);
            $dateKey = $day->toDateString();
            $row = $dailyRows->get($dateKey);
            $isoDay = (int) $day->isoWeekday();
            $weeklySeries[] = [
                'date' => $dateKey,
                'day_short' => self::THAI_DAY_SHORT[$isoDay],
                'day_name' => self::THAI_DAY_NAME[$isoDay],
                'total_count' => $row ? (int) $row->total_count : 0,
                'active_users' => $row ? (int) $row->active_users : 0,
                'is_today' => $dateKey === $today,
            ];
        }

        // Dhikr popularity (all time / week) for doughnut chart
        $dhikrPopularity = DhikrLog::query()
            ->join('dhikrs', 'dhikrs.id', '=', 'dhikr_logs.dhikr_id')
            ->join('users', 'users.id', '=', 'dhikr_logs.user_id')
            ->where('users.role', User::ROLE_USER)
            ->where('dhikr_logs.count', '>', 0)
            ->selectRaw('dhikrs.id, dhikrs.title_th, dhikrs.transliteration, SUM(dhikr_logs.count) as total_count')
            ->groupBy('dhikrs.id', 'dhikrs.title_th', 'dhikrs.transliteration')
            ->orderByDesc('total_count')
            ->limit(6)
            ->get()
            ->values()
            ->map(function ($row, $idx) {
                return [
                    'id' => $row->id,
                    'title_th' => $row->title_th,
                    'transliteration' => $row->transliteration,
                    'total_count' => (int) $row->total_count,
                    'color' => self::CHART_COLORS[$idx % count(self::CHART_COLORS)],
                ];
            });

        $totalDhikrsCount = Dhikr::query()->where('is_active', true)->count();

        $recentCustomers = User::query()
            ->where('role', User::ROLE_USER)
            ->withSum(['dhikrLogs as today_count' => fn ($q) => $q->whereDate('log_date', $today)], 'count')
            ->withSum('dhikrLogs as total_count', 'count')
            ->orderByDesc('last_login_at')
            ->orderByDesc('created_at')
            ->limit(6)
            ->get();

        return [
            'total_customers' => $totalCustomers,
            'active_account_count' => $activeAccountCount,
            'active_account_percent' => $activeAccountPercent,
            'customers_read_today' => $customersReadToday,
            'customers_read_week' => $customersReadWeek,
            'today_active_percent' => $todayActivePercent,
            'weekly_engagement_percent' => $weeklyEngagementPercent,
            'today_total_dhikr' => $todayTotalDhikr,
            'week_total_dhikr' => $weekTotalDhikr,
            'all_time_total_dhikr' => $allTimeTotalDhikr,
            'total_dhikrs_count' => $totalDhikrsCount,
            'weekly_series' => $weeklySeries,
            'dhikr_popularity' => $dhikrPopularity->toArray(),
            'recent_customers' => $recentCustomers,
        ];
    }

    private function calculateStreak(Collection $activeDatesDesc, Carbon $now): int
    {
        if ($activeDatesDesc->isEmpty()) {
            return 0;
        }

        $today = $now->toDateString();
        $yesterday = $now->copy()->subDay()->toDateString();

        $firstDate = $activeDatesDesc->first();
        if ($firstDate !== $today && $firstDate !== $yesterday) {
            return 0;
        }

        $streak = 0;
        $expected = Carbon::parse($firstDate);

        foreach ($activeDatesDesc as $dateStr) {
            if ($dateStr === $expected->toDateString()) {
                $streak++;
                $expected->subDay();
            } else {
                break;
            }
        }

        return $streak;
    }
}
