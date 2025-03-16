<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class VinylCopy extends Model
{
    protected $table = 'vinyl_copies';
    protected $fillable = [
	 	'vinyl_id',
        'barcode',
        'physical_condition',
        'location',
        'acquisition_date',
        'price',
        'supplier',
        'status',
        'circulation_count',
        'last_inventory_date',
        'notes'
    ];

    public function loan() :hasOne
    {
        return $this->hasOne(Loan::class, 'vinyl_id');
    }

    public function vinyl() : belongsTo
    {
        return $this->belongsTo(Vinyl::class, 'vinyl_id');
    }
}
