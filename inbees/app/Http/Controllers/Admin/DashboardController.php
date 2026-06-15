<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\Tenant;
use App\Models\Product;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistics Cards
        $stats = [
            'totalEvents' => Event::count(),
            'upcomingEvents' => Event::upcoming()->count(),
            'totalRegistrations' => EventRegistration::count(),
            'pendingRegistrations' => EventRegistration::pending()->count(),
            'totalTenants' => Tenant::count(),
            'activeTenants' => Tenant::active()->count(),
            'totalProducts' => Product::count(),
            'totalGalleries' => Gallery::count(),
        ];

        // Recent Registrations
        $recentRegistrations = EventRegistration::with('event')
            ->latest()
            ->limit(5)
            ->get();

        // Event Registration Chart Data (Monthly)
        $registrationsByMonth = EventRegistration::select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('COUNT(*) as count')
            )
            ->whereYear('created_at', date('Y'))
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('count', 'month')
            ->toArray();

        // Fill missing months with 0
        $chartData = [];
        for ($i = 1; $i <= 12; $i++) {
            $chartData[] = $registrationsByMonth[$i] ?? 0;
        }

        // Registration Status Distribution
        $registrationStatus = [
            'pending' => EventRegistration::pending()->count(),
            'approved' => EventRegistration::approved()->count(),
            'rejected' => EventRegistration::rejected()->count(),
        ];

        // Tenant Status Distribution
        $tenantStatus = [
            'active' => Tenant::where('status', 'active')->count(),
            'graduated' => Tenant::where('status', 'graduated')->count(),
            'inactive' => Tenant::where('status', 'inactive')->count(),
        ];

        return view('admin.dashboard', compact(
            'stats',
            'recentRegistrations',
            'chartData',
            'registrationStatus',
            'tenantStatus'
        ));
    }
}