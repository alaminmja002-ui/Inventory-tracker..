<?php

namespace App\Http\Controllers;

use App\Models\SoftwareInventory;
use App\Models\HardwareInventory;
use App\Models\Software;
use App\Models\Location;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LandingController extends Controller
{
    /**
     * Show the public landing page
     */
    public function index()
    {
        return view('landing');
    }

    /**
     * View inventory by type (hardware or software) - with pagination
     */
    /**
 * View inventory by type (hardware or software) - with pagination
 */
public function viewInventoryType($type)
{
    $validTypes = ['hardware', 'software'];
    
    if (!in_array($type, $validTypes)) {
        abort(404);
    }

    if ($type === 'hardware') {
        // Hardware items are always displayed (no status field)
        $inventoryItems = HardwareInventory::orderBy('location', 'asc')
            ->orderBy('created_at', 'desc')
            ->paginate(20); // 20 items per page
        
        // Group by location for chart summary
        $allItems = HardwareInventory::get();
        $groupedByLocation = $allItems->groupBy('location');
    } else {
        // For Software - filter ONLY active items
        $inventoryItems = SoftwareInventory::with(['software', 'location', 'vendor'])
            ->where('status', 'active') // Only show active items
            ->orderBy('created_at', 'desc')
            ->paginate(20); // 20 items per page
        
        // Group by location for summary (also only active)
        $allItems = SoftwareInventory::with(['location'])
            ->where('status', 'active') // Only active items
            ->get();
        $groupedByLocation = $allItems->groupBy(function($item) {
            return $item->location->name ?? 'Unassigned';
        });
    }

    return view('inventory.public-list', [
        'type' => $type,
        'inventoryItems' => $inventoryItems,
        'groupedByLocation' => $groupedByLocation,
        'allItems' => $allItems,
    ]);
}
    /**
     * Get chart data for expiry status by location
     */
   /**
 * Get chart data for expiry status by location
 */
public function getLocationChartData($type, $location = null)
{
    try {
        $validTypes = ['hardware', 'software'];
        
        if (!in_array($type, $validTypes)) {
            return response()->json(['error' => 'Invalid type'], 400);
        }

        // Decode location name
        $location = urldecode($location);

        if ($type === 'hardware') {
            $items = HardwareInventory::where('location', $location)->get();
        } else {
            // Only get ACTIVE software items
            $items = SoftwareInventory::with(['location'])
                ->where('status', 'active') // Filter for active only
                ->get()
                ->filter(function($item) use ($location) {
                    return ($item->location->name ?? 'Unassigned') === $location;
                });
        }

        if ($items->isEmpty()) {
            return response()->json([
                'labels' => [],
                'expired' => 0,
                'soon_to_expire' => 0,
                'good_lifetime' => 0,
                'items_by_type' => [],
                'types' => [],
            ]);
        }

        // Count by expiry status
        $expiredCount = $items->filter(fn($i) => $i->expiry_status === 'expired')->count();
        $soonCount = $items->filter(fn($i) => $i->expiry_status === 'soon_to_expire')->count();
        $goodCount = $items->filter(fn($i) => $i->expiry_status === 'good_lifetime')->count();

        // Count by item type/model
        if ($type === 'hardware') {
            $byType = $items->groupBy('hardware')->map(fn($group) => $group->count());
        } else {
            $byType = $items->groupBy(function($item) {
                return $item->software->name ?? 'Unknown';
            })->map(fn($group) => $group->count());
        }

        $chartData = [
            'labels' => ['Expired', 'Soon to Expire', 'Good Lifetime'],
            'expired' => $expiredCount,
            'soon_to_expire' => $soonCount,
            'good_lifetime' => $goodCount,
            'items_by_type' => $byType->values()->toArray(),
            'types' => $byType->keys()->toArray(),
        ];

        return response()->json($chartData);

    } catch (\Exception $e) {
        return response()->json([
            'error' => 'Error loading chart data',
            'message' => $e->getMessage(),
        ], 500);
    }
}
}