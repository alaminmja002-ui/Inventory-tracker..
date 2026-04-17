<?php

namespace App\Http\Controllers;

use App\Models\SoftwareInventory;
use App\Models\Software;
use App\Models\Vendor;
use App\Models\Location;
use App\Models\Alert;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class SoftwareInventoryController extends Controller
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
        'days_remaining',
    ];

    protected $casts = [
        'renewal_date' => 'date',
        'purchase_date' => 'date',
    ];

    /**
     * Encrypt license key before saving
     */
    public function setLicenseKeyAttribute($value)
    {
        if ($value) {
            $this->attributes['license_key'] = Crypt::encryptString($value);
        }
    }

    /**
     * Decrypt license key when retrieving
     */
    public function getLicenseKeyAttribute($value)
    {
        if ($value) {
            try {
                return Crypt::decryptString($value);
            } catch (\Exception $e) {
                return null;
            }
        }
        return null;
    }

    /**
     * Get masked license key (only show last 4 characters)
     */
    public function getMaskedLicenseKeyAttribute()
    {
        $key = $this->license_key;
        if ($key && strlen($key) > 4) {
            return '•••••••••••' . substr($key, -4);
        }
        return '••••••••••••••';
    }

    /**
     * Get expiry status (Expired, Soon to Expire, or Good Lifetime)
     */
    public function getExpiryStatusAttribute()
    {
        if (!$this->renewal_date) {
            return 'no_expiry';
        }

        $now = Carbon::now();
        $renewalDate = Carbon::parse($this->renewal_date);
        $daysRemaining = $now->diffInDays($renewalDate, false);

        if ($daysRemaining < 0) {
            return 'expired';
        } elseif ($daysRemaining <= 30) {
            return 'soon_to_expire';
        } else {
            return 'good_lifetime';
        }
    }

    /**
     * Get days remaining until expiry
     */
    public function getDaysRemainingAttribute()
    {
        if (!$this->renewal_date) {
            return null;
        }

        return Carbon::now()->diffInDays(Carbon::parse($this->renewal_date), false);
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

    /**
     * Check if item is expired
     */
    public function isExpired()
    {
        if (!$this->renewal_date) {
            return false;
        }

        return Carbon::now()->isAfter(Carbon::parse($this->renewal_date));
    }

    /**
     * Check if item is expiring soon (within 30 days)
     */
    public function isExpiringSoon()
    {
        if (!$this->renewal_date) {
            return false;
        }

        $now = Carbon::now();
        $renewalDate = Carbon::parse($this->renewal_date);
        $daysRemaining = $now->diffInDays($renewalDate, false);

        return $daysRemaining > 0 && $daysRemaining <= 30;
    }

    /**
     * Relationships
     */

    /**
     * Get the software associated with this inventory
     */
    public function software()
    {
        return $this->belongsTo(Software::class);
    }

    /**
     * Get the vendor associated with this inventory
     */
    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    /**
     * Get the location associated with this inventory
     */
    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    /**
     * Get alerts for this inventory
     */
    public function alerts()
    {
        return $this->hasMany(Alert::class, 'software_inventory_id');
    }
}