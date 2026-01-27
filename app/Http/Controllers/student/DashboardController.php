<?php

namespace App\Http\Controllers\student;

use App\Http\Controllers\Controller;
use App\Services\LicenseService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    protected LicenseService $licenseService;

    public function __construct(LicenseService $licenseService)
    {
        $this->licenseService = $licenseService;
    }

    /**
     * Show user dashboard with license overview (LIC-04)
     */
    public function index()
    {
        $user = auth()->user();
        $licenses = $this->licenseService->getUserLicenses($user->id);

        // Calculate summary stats
        $stats = [
            'total_licenses' => $licenses->count(),
            'active_licenses' => $licenses->where('computed_status', 'valid')->count(),
            'expiring_soon' => $licenses->where('computed_status', 'expiring_soon')->count(),
            'total_earned_points' => $licenses->sum('earned_credit_points'),
        ];

        $view_path = 'frontend.' . get_frontend_settings('theme') . '.student.dashboard.index';
        return view($view_path, compact('licenses', 'stats', 'user'));
    }

    /**
     * Show detailed license view with credit history
     */
    public function licenseDetail($licenseId)
    {
        $license = auth()->user()->userLicenses()
            ->with(['licenseType', 'creditPointTransactions'])
            ->findOrFail($licenseId);

        $view_path = 'frontend.' . get_frontend_settings('theme') . '.student.dashboard.license_detail';
        return view($view_path, compact('license'));
    }
}
