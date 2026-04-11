<?php

namespace App\Http\Controllers;

use App\Models\SoftwareInventory;
use App\Models\Software;
use App\Models\Vendor;
use App\Models\Location;
use App\Models\Alert;
use Illuminate\Http\Request;

class SoftwareInventoryController extends Controller
{
    public function __construct()
    {
        // Only admins can create, edit, delete
        $this->middleware('admin')->only(['create', 'store', 'edit', 'update', 'destroy']);
        // All authenticated users can view
        $this->middleware('auth');
    }

    // Show all inventories (visible to all)
    public function index()
    {
        $inventories = SoftwareInventory::with('software', 'vendor', 'location')
            ->orderBy('renewal_date', 'asc')
            ->paginate(10);

        $inventories->getCollection()->transform(function($inventory) {
            $inventory->days_remaining = $inventory->getDaysRemainingAttribute();
            $inventory->is_expired = $inventory->isExpired();
            return $inventory;
        });

        return view('inventory.index', compact('inventories'));
    }

    // Show create form
    public function create()
    {
        $softwares = Software::all();
        $vendors = Vendor::all();
        $locations = Location::all();

        return view('inventory.create', compact('softwares', 'vendors', 'locations'));
    }

    // Store new inventory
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
            'license_key' => 'nullable|string',
            'remark' => 'nullable|string',
        ]);

        $inventory = SoftwareInventory::create($validated);
        $this->createAlerts($inventory);

        return redirect()->route('inventory.index')->with('success', 'Software inventory added successfully!');
    }

    // Show single inventory
    public function show(SoftwareInventory $inventory)
    {
        return view('inventory.show', compact('inventory'));
    }

    // Show edit form
    public function edit(SoftwareInventory $inventory)
    {
        $softwares = Software::all();
        $vendors = Vendor::all();
        $locations = Location::all();

        return view('inventory.edit', compact('inventory', 'softwares', 'vendors', 'locations'));
    }

    // Update inventory
    public function update(Request $request, SoftwareInventory $inventory)
    {
        $validated = $request->validate([
            'software_id' => 'required|exists:softwares,id',
            'vendor_id' => 'required|exists:vendors,id',
            'location_id' => 'required|exists:locations,id',
            'quantity' => 'required|integer|min:1',
            'unit_cost' => 'nullable|numeric|min:0',
            'total_cost' => 'nullable|numeric|min:0',
            'currency' => 'required|string',
            'renewal_date' => 'required|date',
            'purchase_date' => 'nullable|date',
            'license_key' => 'nullable|string',
            'remark' => 'nullable|string',
            'status' => 'required|in:active,expiring_soon,expired,archived',
        ]);

        $inventory->update($validated);

        return redirect()->route('inventory.index')->with('success', 'Software inventory updated successfully!');
    }

    // Delete inventory
    public function destroy(SoftwareInventory $inventory)
    {
        $name = $inventory->software->name;
        $inventory->delete();

        return redirect()->route('inventory.index')->with('success', "Software '{$name}' deleted successfully!");
    }

    // Create alert records
    private function createAlerts(SoftwareInventory $inventory)
    {
        $alertDays = [90, 60, 30, 15, 1];

        foreach ($alertDays as $day) {
            Alert::create([
                'software_inventory_id' => $inventory->id,
                'days_before' => $day,
                'status' => 'pending',
            ]);
        }
    }
}