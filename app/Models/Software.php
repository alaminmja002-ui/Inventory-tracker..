<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Software extends Model
{
    protected $fillable = [
        'name',
        'oem',
        'description',
    ];

    // A software has many inventories (can be in multiple locations)
    public function inventories()
    {
        return $this->hasMany(SoftwareInventory::class);
    }
}