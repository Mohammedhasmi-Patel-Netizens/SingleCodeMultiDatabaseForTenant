<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Tenant extends Model
{
    use HasUuids;
    protected $fillable = ['name', 'db_name', 'meta'];

    protected $casts = [
        'meta' => 'array',
    ];

    protected static function booted()
    {
        static::creating(function($tenant){
            if(empty($tenant->db_name)){
                $tenant->db_name = 'tenant_' . str_replace('-', '_', $tenant->id);
            }
        });
    }

}
