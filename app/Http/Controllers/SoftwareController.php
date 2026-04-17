<?php

namespace App\Http\Controllers;

use App\Models\SoftwareInventory;
use App\Models\Software;
use App\Models\Vendor;
use App\Models\Location;
use App\Models\Alert;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Carbon\Carbon;

class SoftwareController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin')->only(['create', 'store', 'edit', 'update', 'destroy', 'import', 'downloadTemplate']);
        $this->middleware('auth');
    }

    // ========== INDEX - View all inventory ==========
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

    // ========== CREATE - Show create form ==========
    public function create()
    {
        $software = Software::all();
        $vendors = Vendor::all();
        $locations = Location::all();

        return view('inventory.create', compact('software', 'vendors', 'locations'));
    }

    // ========== STORE - Save new inventory ==========
    public function store(Request $request)
    {
        $software_id = $request->input('software_id');
        $vendor_id = $request->input('vendor_id');
        $location_id = $request->input('location_id');

        // Validate before creating
        $software_id_temp = $software_id;
        $vendor_id_temp = $vendor_id;
        $location_id_temp = $location_id;

        // Create Software if new
        if ($software_id_temp === 'new') {
            $request->validate([
                'software_name' => 'required|string|max:255',
                'software_oem' => 'required|string|max:255',
            ]);
            $software = Software::create([
                'name' => $request->software_name,
                'oem' => $request->software_oem,
                'description' => $request->software_description ?? null,
            ]);
            $software_id = $software->id;
        }

        // Create Vendor if new
        if ($vendor_id_temp === 'new') {
            $request->validate([
                'vendor_name' => 'required|string|max:255',
                'vendor_email' => 'required|email',
                'vendor_phone' => 'required|string',
                'vendor_address' => 'required|string',
            ]);
            $vendor = Vendor::create([
                'name' => $request->vendor_name,
                'email' => $request->vendor_email,
                'phone_number' => $request->vendor_phone,
                'address' => $request->vendor_address,
            ]);
            $vendor_id = $vendor->id;
        }

        // Create Location if new
        if ($location_id_temp === 'new') {
            $request->validate([
                'location_name' => 'required|string|max:255',
                'location_country' => 'required|string|max:255',
            ]);
            $location = Location::create([
                'name' => $request->location_name,
                'country' => $request->location_country,
            ]);
            $location_id = $location->id;
        }

        // Validate that IDs are not null
        if (!$software_id || !$vendor_id || !$location_id) {
            return back()->withErrors('Please select valid Software, Vendor, and Location');
        }

        // Validate the main inventory form
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
            'unit_cost' => 'nullable|numeric|min:0',
            'total_cost' => 'nullable|numeric|min:0',
            'currency' => 'required|string',
            'renewal_date' => 'required|date',
            'purchase_date' => 'nullable|date',
            'license_key' => 'nullable|string',
            'remark' => 'nullable|string',
        ]);

        // Add the IDs to validated data
        $validated['software_id'] = $software_id;
        $validated['vendor_id'] = $vendor_id;
        $validated['location_id'] = $location_id;
        $validated['status'] = 'active';

        $inventory = SoftwareInventory::create($validated);
        $this->createAlerts($inventory);

        return redirect()->route('inventory.index')->with('success', 'Software inventory added successfully!');
    }

    // ========== SHOW - View single inventory ==========
    public function show(SoftwareInventory $inventory)
    {
        return view('inventory.show', compact('inventory'));
    }

    // ========== EDIT - Show edit form ==========
    public function edit(SoftwareInventory $inventory)
    {
        $software = Software::all();
        $vendors = Vendor::all();
        $locations = Location::all();

        return view('inventory.edit', compact('inventory', 'software', 'vendors', 'locations'));
    }

    // ========== UPDATE - Save changes ==========
    public function update(Request $request, SoftwareInventory $inventory)
    {
        $validated = $request->validate([
            'software_id' => 'required|exists:software,id',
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

    // ========== DESTROY - Delete inventory ==========
    public function destroy(SoftwareInventory $inventory)
    {
        $name = $inventory->software->name;
        $inventory->delete();

        return redirect()->route('inventory.index')->with('success', "Software '{$name}' deleted successfully!");
    }

    // ========== DOWNLOAD TEMPLATE ==========
    // ========== DOWNLOAD TEMPLATE ==========
public function downloadTemplate()
{
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // Set column headers
    $headers = [
        'A' => 'Software Name',
        'B' => 'OEM',
        'C' => 'Vendor Name',
        'D' => 'Vendor Email',
        'E' => 'Vendor Phone',
        'F' => 'Vendor Address',
        'G' => 'Location Name',
        'H' => 'Quantity',
        'I' => 'Unit Cost',
        'J' => 'Currency',
        'K' => 'Renewal Date (DD/MM/YYYY)',
        'L' => 'Purchase Date (DD/MM/YYYY)',
        'M' => 'License Key',
        'N' => 'Remarks'
    ];

    foreach ($headers as $col => $header) {
        $sheet->setCellValue($col . '1', $header);
        $sheet->getStyle($col . '1')->getFont()->setBold(true);
        $sheet->getStyle($col . '1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
        $sheet->getStyle($col . '1')->getFill()->getStartColor()->setARGB('FFD3D3D3');
    }

    // Add sample data
    $sheet->setCellValue('A2', 'Microsoft Office');
    $sheet->setCellValue('B2', 'Microsoft');
    $sheet->setCellValue('C2', 'Microsoft Inc');
    $sheet->setCellValue('D2', 'sales@microsoft.com');
    $sheet->setCellValue('E2', '+1-425-882-8080');
    $sheet->setCellValue('F2', 'One Microsoft Way, Redmond, WA');
    $sheet->setCellValue('G2', 'Lagos');
    $sheet->setCellValue('H2', 10);
    $sheet->setCellValue('I2', 500.00);
    $sheet->setCellValue('J2', 'USD');
    $sheet->setCellValue('K2', '20/12/2026');
    $sheet->setCellValue('L2', '20/12/2025');
    $sheet->setCellValue('M2', 'XXXX-XXXX-XXXX-XXXX');
    $sheet->setCellValue('N2', 'Sample remark');

    // Auto-size columns
    foreach (range('A', 'N') as $col) {
        $sheet->getColumnDimension($col)->setAutoSize(true);
    }

    $filename = 'Software_License_Template_' . date('Y-m-d') . '.xlsx';
    
    return response()->stream(function() use ($spreadsheet) {
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
    }, 200, [
        'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        'Cache-Control' => 'no-cache, no-store, must-revalidate',
        'Pragma' => 'no-cache',
        'Expires' => '0'
    ]);
}
    // ========== IMPORT FROM EXCEL ==========
    public function import(Request $request)
    {
        $request->validate([
            'excel_file' => 'required|file|mimes:xlsx,xls,csv',
            'duplicate_action' => 'required|in:skip,update'
        ]);

        try {
            $file = $request->file('excel_file');
            $spreadsheet = IOFactory::load($file->getPathname());
            $worksheet = $spreadsheet->getActiveSheet();
            $rows = $worksheet->toArray();

            $summary = [
                'success' => 0,
                'failed' => 0,
                'skipped' => 0
            ];

            // Skip header row
            foreach (array_slice($rows, 1) as $row) {
                try {
                    // Skip empty rows
                    if (empty($row[0]) || empty($row[1])) {
                        $summary['skipped']++;
                        continue;
                    }

                    // Extract data
                    $softwareName = trim($row[0] ?? '');
                    $oem = trim($row[1] ?? '');
                    $vendorName = trim($row[2] ?? '');
                    $vendorEmail = trim($row[3] ?? '');
                    $vendorPhone = trim($row[4] ?? '');
                    $vendorAddress = trim($row[5] ?? '');
                    $locationName = trim($row[6] ?? '');
                    $quantity = intval($row[7] ?? 1);
                    $unitCost = floatval($row[8] ?? 0);
                    $currency = trim($row[9] ?? 'USD');
                    $renewalDate = $row[10] ?? '';
                    $purchaseDate = $row[11] ?? null;
                    $licenseKey = trim($row[12] ?? '');
                    $remark = trim($row[13] ?? '');

                    // Validate required fields
                    if (empty($softwareName) || empty($vendorName) || empty($locationName) || empty($renewalDate)) {
                        $summary['failed']++;
                        continue;
                    }

                    // Parse dates (DD/MM/YYYY format)
                    try {
                        $renewalDate = Carbon::createFromFormat('d/m/Y', $renewalDate)->toDateString();
                        if (!empty($purchaseDate) && $purchaseDate !== 'null') {
                            $purchaseDate = Carbon::createFromFormat('d/m/Y', $purchaseDate)->toDateString();
                        } else {
                            $purchaseDate = null;
                        }
                    } catch (\Exception $e) {
                        $summary['failed']++;
                        continue;
                    }

                    // Create or get Software
                    $software = Software::firstOrCreate(
                        ['name' => $softwareName, 'oem' => $oem],
                        ['description' => null]
                    );

                    // Create or get Vendor
                    $vendor = Vendor::firstOrCreate(
                        ['name' => $vendorName],
                        [
                            'email' => $vendorEmail,
                            'phone_number' => $vendorPhone,
                            'address' => $vendorAddress
                        ]
                    );

                    // Create or get Location
                    $location = Location::firstOrCreate(
                        ['name' => $locationName],
                        ['country' => '']
                    );

                    // Calculate total cost with VAT (7.5%)
                    $totalCost = ($quantity * $unitCost) * 1.075;

                    // Check for duplicate inventory
                    $existingInventory = SoftwareInventory::where([
                        'software_id' => $software->id,
                        'vendor_id' => $vendor->id,
                        'location_id' => $location->id
                    ])->first();

                    if ($existingInventory) {
                        if ($request->duplicate_action === 'skip') {
                            $summary['skipped']++;
                            continue;
                        } else {
                            // Update existing inventory
                            $existingInventory->update([
                                'quantity' => $quantity,
                                'unit_cost' => $unitCost,
                                'total_cost' => $totalCost,
                                'currency' => $currency,
                                'renewal_date' => $renewalDate,
                                'purchase_date' => $purchaseDate,
                                'license_key' => $licenseKey,
                                'remark' => $remark,
                                'status' => 'active'
                            ]);
                            $summary['success']++;
                            continue;
                        }
                    }

                    // Create new inventory
                    $inventory = SoftwareInventory::create([
                        'software_id' => $software->id,
                        'vendor_id' => $vendor->id,
                        'location_id' => $location->id,
                        'quantity' => $quantity,
                        'unit_cost' => $unitCost,
                        'total_cost' => $totalCost,
                        'currency' => $currency,
                        'renewal_date' => $renewalDate,
                        'purchase_date' => $purchaseDate,
                        'license_key' => $licenseKey,
                        'remark' => $remark,
                        'status' => 'active'
                    ]);

                    // Create alerts
                    $this->createAlerts($inventory);
                    $summary['success']++;

                } catch (\Exception $e) {
                    \Log::error('Import error: ' . $e->getMessage());
                    $summary['failed']++;
                }
            }

            return redirect()->route('inventory.index')->with('import_summary', $summary);

        } catch (\Exception $e) {
            \Log::error('Import failed: ' . $e->getMessage());
            return redirect()->route('inventory.index')->with('error', 'Import failed: ' . $e->getMessage());
        }
    }

    // ========== HELPER - Create Alerts ==========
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