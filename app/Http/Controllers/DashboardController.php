<?php

namespace App\Http\Controllers;

use App\Models\SoftwareInventory;
use App\Models\Alert;
use App\Models\Vendor;
use App\Models\Location;
use App\Models\Software;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Get all software inventories with related data
        $inventories = SoftwareInventory::with('software', 'vendor', 'location')->get();

        // Calculate days remaining for each inventory
        $inventories = $inventories->map(function($inventory) {
            $inventory->days_remaining = $inventory->getDaysRemainingAttribute();
            $inventory->is_expired = $inventory->isExpired();
            $inventory->is_expiring_soon = $inventory->isExpiringSoon();
            return $inventory;
        });

        // Statistics
        $totalSoftware = SoftwareInventory::count();
        $activeSoftware = SoftwareInventory::where('status', 'active')->count();
        
        // Filter expiring soon - only items WITH renewal_date and within 30 days
        $expiringSoon = $inventories->filter(function($inv) {
            return $inv->days_remaining !== null 
                && $inv->days_remaining <= 30 
                && $inv->days_remaining > 0;
        })->count();
        
        // Filter expired - only items WITH renewal_date that are past renewal date
        $expired = $inventories->filter(function($inv) {
            return $inv->is_expired === true;
        })->count();

        // Get pending alerts
        $pendingAlerts = [];
        try {
            $pendingAlerts = Alert::where('status', 'pending')
                ->with('softwareInventory.software', 'softwareInventory.location')
                ->orderBy('days_before', 'desc')
                ->limit(10)
                ->get();
        } catch (\Exception $e) {
            // Alert table might not exist
        }

        // Group by location for analysis
        $locations = Location::withCount('softwareInventories')->get();

        // Group by vendor for analysis
        $vendors = Vendor::withCount('softwareInventories')->get();

        // Software expiring in next 30 days (sorted by renewal date)
        $expiringNext30Days = $inventories->filter(function($inv) {
            return $inv->days_remaining !== null 
                && $inv->days_remaining <= 30 
                && $inv->days_remaining > 0;
        })->sortBy('days_remaining')->take(10);

        // Recently expired (last 30 days)
        $recentlyExpired = $inventories->filter(function($inv) {
            return $inv->is_expired === true 
                && $inv->renewal_date 
                && Carbon::parse($inv->renewal_date)->gte(Carbon::now()->subDays(30));
        })->sortByDesc('renewal_date')->take(10);

        return view('dashboard.index', [
            'inventories' => $inventories,
            'totalSoftware' => $totalSoftware,
            'activeSoftware' => $activeSoftware,
            'expiringSoon' => $expiringSoon,
            'expired' => $expired,
            'pendingAlerts' => $pendingAlerts,
            'locations' => $locations,
            'vendors' => $vendors,
            'expiringNext30Days' => $expiringNext30Days,
            'recentlyExpired' => $recentlyExpired,
        ]);
    }
}