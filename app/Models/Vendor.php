<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vendor extends Model
{
    protected $fillable = [
        'name',
        'phone_number',
        'email',
        'address',
        'notes',
    ];

    // A vendor has many software inventories
    public function softwareInventories()
    {
        return $this->hasMany(SoftwareInventory::class);
    }
}