<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alert extends Model
{
    protected $fillable = [
        'software_inventory_id',
        'days_before',
        'status',
        'sent_at',
        'sent_to',
    ];

    protected $casts = [
        'sent_at' => 'datetime',
    ];

    public function softwareInventory()
    {
        return $this->belongsTo(SoftwareInventory::class);
    }
}