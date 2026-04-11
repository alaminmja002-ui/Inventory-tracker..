<?php

namespace App\Http\Controllers;

use App\Models\SoftwareInventory;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    /**
     * Generate PDF report of expiring software
     * GET /reports/expiring
     */
    public function expiringReport(Request $request)
    {
        $days = $request->input('days', 30);
        
        // Get expiring licenses
        $licenses = SoftwareInventory::whereBetween('renewal_date', [
            now(),
            now()->addDays($days)
        ])->with(['software', 'vendor', 'location'])
          ->orderBy('renewal_date', 'asc')
          ->get();

        // Create PDF
        $pdf = Pdf::loadView('reports.expiring', [
            'licenses' => $licenses,
            'generatedAt' => now()->format('Y-m-d H:i:s'),
            'reportTitle' => "Expiring Software Report (Next {$days} Days)",
            'days' => $days,
        ]);

        return $pdf->download('expiring-software-' . now()->format('Y-m-d') . '.pdf');
    }

    /**
     * Generate PDF report of all software
     * GET /reports/all-software
     */
    public function allSoftwareReport()
    {
        $licenses = SoftwareInventory::with(['software', 'vendor', 'location'])
            ->orderBy('created_at', 'desc')
            ->get();

        $expired = $licenses->where('renewal_date', '<', now())->count();
        $expiring = $licenses->whereBetween('renewal_date', [now(), now()->addDays(30)])->count();
        $active = $licenses->where('renewal_date', '>', now()->addDays(30))->count();

        $pdf = Pdf::loadView('reports.all-software', [
            'licenses' => $licenses,
            'expired' => $expired,
            'expiring' => $expiring,
            'active' => $active,
            'generatedAt' => now()->format('Y-m-d H:i:s'),
            'totalCost' => $licenses->sum('total_cost'),
        ]);

        return $pdf->download('software-inventory-' . now()->format('Y-m-d') . '.pdf');
    }

    /**
     * Generate vendor report
     * GET /reports/vendor
     */
    public function vendorReport()
    {
        $licenses = SoftwareInventory::with(['vendor', 'software', 'location'])
            ->orderBy('vendor_id')
            ->get();

        $pdf = Pdf::loadView('reports.vendor', [
            'licenses' => $licenses,
            'generatedAt' => now()->format('Y-m-d H:i:s'),
        ]);

        return $pdf->download('vendor-report-' . now()->format('Y-m-d') . '.pdf');
    }
}