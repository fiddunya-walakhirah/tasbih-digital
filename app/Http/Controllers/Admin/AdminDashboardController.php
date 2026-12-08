<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\TasbihStatsService;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(TasbihStatsService $statsService): View
    {
        $stats = $statsService->getAdminDashboardStats();

        return view('admin.dashboard', [
            'stats' => $stats,
        ]);
    }
}
