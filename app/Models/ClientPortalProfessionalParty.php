<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientPortalProfessionalParty extends Model
{
    protected $table = 'b0612_party';

    protected $fillable = ['account_name', 'contact_name', 'reference_code', 'priority_band', 'channel_name', 'window_start'];

    protected $casts = ['window_start' => 'datetime'];
}
