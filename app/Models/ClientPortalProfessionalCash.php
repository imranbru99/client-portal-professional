<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientPortalProfessionalCash extends Model
{
    protected $table = 'b0612_cash';

    protected $fillable = ['money_title', 'tax_amount', 'method_name', 'money_state', 'currency_code', 'approved_flag'];

    protected $casts = ['tax_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}
