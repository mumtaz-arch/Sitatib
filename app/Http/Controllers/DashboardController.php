<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;

class DashboardController extends Controller
{
    public function __construct(
        private DashboardService $dashboardService
    ) {}

    /**
     * Display the dashboard.
     */
    public function index()
    {
        $stats = $this->dashboardService->getStats();
        $topSiswa = $this->dashboardService->getTopSiswa();
        $chartData = $this->dashboardService->getMonthlyChart();

        return view('dashboard.index', compact('stats', 'topSiswa', 'chartData'));
    }

    /**
     * Get calendar events for FullCalendar.
     */
    public function calendarEvents()
    {
        $events = $this->dashboardService->getCalendarEvents();

        return response()->json($events->toArray());
    }
}
