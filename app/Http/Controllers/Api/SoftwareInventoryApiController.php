<?php

namespace App\Http\Controllers\Api;

use App\Models\SoftwareInventory;
use Illuminate\Http\Request;

class SoftwareInventoryApiController
{
    /**
     * Get all software licenses
     * GET /api/software-licenses
     */
    public function index(Request $request)
    {
        $query = SoftwareInventory::with(['software', 'vendor', 'location']);

        // Search functionality
        if ($request->has('search')) {
            $search = $request->search;
            $query->where('license_key', 'like', "%$search%")
                  ->orWhereHas('software', function($q) use ($search) {
                      $q->where('name', 'like', "%$search%");
                  });
        }

        // Filter by status
        if ($request->has('status')) {
            $status = $request->status;
            
            if ($status === 'expiring') {
                $query->whereBetween('renewal_date', [now(), now()->addDays(30)]);
            } elseif ($status === 'expired') {
                $query->where('renewal_date', '<', now());
            } elseif ($status === 'active') {
                $query->where('renewal_date', '>', now()->addDays(30));
            }
        }

        // Pagination
        $per_page = $request->get('per_page', 15);
        $licenses = $query->orderBy('renewal_date', 'asc')->paginate($per_page);

        return response()->json([
            'success' => true,
            'data' => $licenses->items(),
            'pagination' => [
                'total' => $licenses->total(),
                'per_page' => $licenses->perPage(),
                'current_page' => $licenses->currentPage(),
                'last_page' => $licenses->lastPage(),
            ],
        ]);
    }

    /**
     * Get single software license
     * GET /api/software-licenses/{id}
     */
    public function show(SoftwareInventory $softwareInventory)
    {
        return response()->json([
            'success' => true,
            'data' => $softwareInventory->load(['software', 'vendor', 'location']),
        ]);
    }

    /**
     * Create new software license
     * POST /api/software-licenses
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'software_id' => 'required|exists:softwares,id',
            'vendor_id' => 'required|exists:vendors,id',
            'location_id' => 'required|exists:locations,id',
            'quantity' => 'required|integer|min:1',
            'unit_cost' => 'nullable|numeric|min:0',
            'total_cost' => 'nullable|numeric|min:0',
            'currency' => 'required|string',
            'renewal_date' => 'required|date|after:today',
            'purchase_date' => 'nullable|date',
            'license_key' => 'nullable|string|unique:software_inventories',
            'remark' => 'nullable|string',
        ]);

        $inventory = SoftwareInventory::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'License created successfully',
            'data' => $inventory->load(['software', 'vendor', 'location']),
        ], 201);
    }

    /**
     * Update software license
     * PUT/PATCH /api/software-licenses/{id}
     */
    public function update(Request $request, SoftwareInventory $softwareInventory)
    {
        $validated = $request->validate([
            'software_id' => 'sometimes|exists:softwares,id',
            'vendor_id' => 'sometimes|exists:vendors,id',
            'location_id' => 'sometimes|exists:locations,id',
            'quantity' => 'sometimes|integer|min:1',
            'unit_cost' => 'sometimes|numeric|min:0',
            'total_cost' => 'sometimes|numeric|min:0',
            'currency' => 'sometimes|string',
            'renewal_date' => 'sometimes|date',
            'purchase_date' => 'sometimes|date',
            'license_key' => 'sometimes|string|unique:software_inventories,license_key,' . $softwareInventory->id,
            'remark' => 'sometimes|string',
        ]);

        $softwareInventory->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'License updated successfully',
            'data' => $softwareInventory->load(['software', 'vendor', 'location']),
        ]);
    }

    /**
     * Delete software license
     * DELETE /api/software-licenses/{id}
     */
    public function destroy(SoftwareInventory $softwareInventory)
    {
        $softwareInventory->delete();

        return response()->json([
            'success' => true,
            'message' => 'License deleted successfully',
        ]);
    }

    /**
     * Get expiring licenses
     * GET /api/software-licenses/expiring/list
     */
    public function expiringList()
    {
        $licenses = SoftwareInventory::whereBetween('renewal_date', [
            now(),
            now()->addDays(30)
        ])->with(['software', 'vendor', 'location'])
          ->orderBy('renewal_date', 'asc')
          ->get();

        return response()->json([
            'success' => true,
            'message' => 'Expiring licenses in next 30 days',
            'count' => $licenses->count(),
            'data' => $licenses,
        ]);
    }

    /**
     * Get statistics
     * GET /api/statistics
     */
    public function statistics()
    {
        $total = SoftwareInventory::count();
        $expired = SoftwareInventory::where('renewal_date', '<', now())->count();
        $expiring = SoftwareInventory::whereBetween('renewal_date', [
            now(), 
            now()->addDays(30)
        ])->count();
        $active = $total - $expired - $expiring;

        return response()->json([
            'success' => true,
            'statistics' => [
                'total' => $total,
                'expired' => $expired,
                'expiring_soon' => $expiring,
                'active' => $active,
                'total_cost' => SoftwareInventory::sum('total_cost'),
            ],
        ]);
    }
}           