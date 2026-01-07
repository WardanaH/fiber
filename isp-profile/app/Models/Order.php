<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
// Pastikan baris di bawah ini benar
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    protected $table = 'orders';

    protected $fillable = [
        'package_id',
        'customer_name',
        'customer_phone',
        'installation_address',
        'status',
    ];

    /**
     * Relasi ke model Package
     */
    public function package(): BelongsTo // Sekarang ini akan merujuk ke namespace yang benar
    {
        return $this->belongsTo(Package::class, 'package_id');
    }
}
