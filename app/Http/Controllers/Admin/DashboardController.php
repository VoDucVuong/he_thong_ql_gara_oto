<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\DashboardReportService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        protected DashboardReportService $reportService
    ) {}

    /**
     * Màn hình Bàn làm việc & Báo cáo tổng quan Quản trị viên
     */
    public function index(Request $request): View
    {
        $fromDate = $request->query('from_date');
        $toDate = $request->query('to_date');
        $periodType = $request->query('period_type', 'day');

        if (! in_array($periodType, ['day', 'week', 'month'], true)) {
            $periodType = 'day';
        }

        // Kiểm tra hợp lệ ngày tháng
        if ($fromDate && ! strtotime($fromDate)) {
            $fromDate = null;
        }
        if ($toDate && ! strtotime($toDate)) {
            $toDate = null;
        }

        $revenueSummary = $this->reportService->getRevenueSummary($fromDate, $toDate);
        $revenueTimeline = $this->reportService->getRevenueTimeline($periodType, $fromDate, $toDate);
        $revenueStructure = $this->reportService->getRevenueStructure($fromDate, $toDate);
        $intakeStats = $this->reportService->getIntakeStats($fromDate, $toDate);
        $statusBreakdown = $this->reportService->getOrdersByStatus($fromDate, $toDate);
        $topServices = $this->reportService->getTopServices(5, $fromDate, $toDate);
        $topParts = $this->reportService->getTopParts(5, $fromDate, $toDate);
        $lowStockParts = $this->reportService->getLowStockParts(5);
        $lowStockCount = $this->reportService->getLowStockCount();
        $recentOrders = $this->reportService->getRecentOrders(5, $fromDate, $toDate);
        $systemCounts = $this->reportService->getSystemCounts();

        return view('admin.dashboard', compact(
            'fromDate',
            'toDate',
            'periodType',
            'revenueSummary',
            'revenueTimeline',
            'revenueStructure',
            'intakeStats',
            'statusBreakdown',
            'topServices',
            'topParts',
            'lowStockParts',
            'lowStockCount',
            'recentOrders',
            'systemCounts'
        ));
    }

    /**
     * Màn hình Báo cáo thống kê chi tiết chuyên sâu
     */
    public function reports(Request $request): View
    {
        $fromDate = $request->query('from_date');
        $toDate = $request->query('to_date');
        $periodType = $request->query('period_type', 'day');

        if (! in_array($periodType, ['day', 'week', 'month'], true)) {
            $periodType = 'day';
        }

        if ($fromDate && ! strtotime($fromDate)) {
            $fromDate = null;
        }
        if ($toDate && ! strtotime($toDate)) {
            $toDate = null;
        }

        $revenueSummary = $this->reportService->getRevenueSummary($fromDate, $toDate);
        $revenueTimeline = $this->reportService->getRevenueTimeline($periodType, $fromDate, $toDate);
        $revenueStructure = $this->reportService->getRevenueStructure($fromDate, $toDate);
        $intakeStats = $this->reportService->getIntakeStats($fromDate, $toDate);
        $statusBreakdown = $this->reportService->getOrdersByStatus($fromDate, $toDate);
        $topServices = $this->reportService->getTopServices(10, $fromDate, $toDate);
        $topParts = $this->reportService->getTopParts(10, $fromDate, $toDate);
        $lowStockParts = $this->reportService->getLowStockParts(10);
        $lowStockCount = $this->reportService->getLowStockCount();
        $recentOrders = $this->reportService->getRecentOrders(10, $fromDate, $toDate);

        return view('admin.reports.index', compact(
            'fromDate',
            'toDate',
            'periodType',
            'revenueSummary',
            'revenueTimeline',
            'revenueStructure',
            'intakeStats',
            'statusBreakdown',
            'topServices',
            'topParts',
            'lowStockParts',
            'lowStockCount',
            'recentOrders'
        ));
    }
}
