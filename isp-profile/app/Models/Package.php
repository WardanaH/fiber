<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    protected $table = 'packages';

    protected $fillable = [
        'service_id',
        'package_name',
        'speed',
        'price',
    ];
    
    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
