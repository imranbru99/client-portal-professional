<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientPortalProfessionalSupply extends Model
{
    protected $table = 'b0612_supply';

    protected $fillable = ['supplier_name', 'preferred', 'contact_name', 'quality_ok', 'warehouse_name', 'tax_number'];

    protected $casts = ['preferred' => 'boolean', 'quality_ok' => 'boolean'];
}
