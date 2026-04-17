<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class HardwareInventory extends Model
{
    use HasFactory;

    protected $table = 'hardware_inventories';

    protected $fillable = [
        'hardware',
        'infra',
        'serial_number',
        'model',
        'quantity',
        'available_in_stock',
        'warranty_upto',
        'support_amc_valid_upto',
        'location',
        'oem',
        'vendor',
        'product_cost',
        'amc_support_cost',
        'cost_paid_status',
        'function_area_project',
        'business_owner',
        'tech_owner',
        'users',
        'operational',
        'uses',
        'life_span',
        'comments',
    ];

    protected $casts = [
        'warranty_upto' => 'date',
        'support_amc_valid_upto' => 'date',
        'life_span' => 'date',
        'operational' => 'boolean',
        'product_cost' => 'decimal:2',
        'amc_support_cost' => 'decimal:2',
    ];

    /**
     * Get expiry status (Expired, Soon to Expire, or Good Lifetime)
     */
    public function getExpiryStatusAttribute()
    {
        $expiryDate = $this->life_span ?? $this->support_amc_valid_upto;
        
        if (!$expiryDate) {
            return 'no_expiry';
        }

        $now = Carbon::now();
        $expiry = Carbon::parse($expiryDate);
        $daysRemaining = $now->diffInDays($expiry, false);

        if ($daysRemaining < 0) {
            return 'expired';
        } elseif ($daysRemaining <= 30) {
            return 'soon_to_expire';
        } else {
            return 'good_lifetime';
        }
    }

    /**
     * Get days remaining
     */
    public function getDaysRemainingAttribute()
    {
        $expiryDate = $this->life_span ?? $this->support_amc_valid_upto;
        
        if (!$expiryDate) {
            return null;
        }

        return Carbon::now()->diffInDays(Carbon::parse($expiryDate), false);
    }

    /**
     * Get readable expiry status text
     */
    public function getExpiryStatusTextAttribute()
    {
        $status = $this->expiry_status;
        
        switch ($status) {
            case 'expired':
                return '⚠️ Expired';
            case 'soon_to_expire':
                return '🔔 Soon to Expire';
            case 'good_lifetime':
                return '✓ Good Lifetime';
            default:
                return '✓ Active';
        }
    }
}