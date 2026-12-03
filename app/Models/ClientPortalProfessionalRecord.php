<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientPortalProfessionalRecord extends Model
{
    protected $table = 'b0612_record';

    protected $fillable = ['matter_code', 'client_name', 'handler_name', 'balance_due', 'external_ref', 'renewal_on'];

    protected $casts = ['balance_due' => 'decimal:2', 'renewal_on' => 'date'];
}
