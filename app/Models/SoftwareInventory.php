<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class SoftwareInventory extends Model
{
    protected $fillable = [
        'software_id',
        'vendor_id',
        'location_id',
        'quantity',
        'unit_cost',
        'total_cost',
        'currency',
        'renewal_date',
        'purchase_date',
        'license_key',
        'remark',
        'status',
    ];

    protected $casts = [
        'renewal_date' => 'date',
        'purchase_date' => 'date',
    ];

    // Relationships
    public function software()
    {
        return $this->belongsTo(Software::class);
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function alerts()
    {
        return $this->hasMany(Alert::class);
    }

    // Calculate days remaining
    public function getDaysRemainingAttribute()
    {
        return now()->diffInDays($this->renewal_date, false);
    }

    // Check if expired
    public function isExpired()
    {
        return Carbon::now()->gt($this->renewal_date);
    }

    // Check if expiring soon (within 30 days)
    public function isExpiringSoon()
    {
        $daysRemaining = $this->getDaysRemainingAttribute();
        return $daysRemaining <= 30 && $daysRemaining > 0;
    }

    // Update status based on expiry date
    public function updateStatus()
    {
        if ($this->isExpired()) {
            $this->status = 'expired';
        } elseif ($this->isExpiringSoon()) {
            $this->status = 'expiring_soon';
        } else {
            $this->status = 'active';
        }
        $this->save();
    }
}