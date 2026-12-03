<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientPortalProfessionalDiary extends Model
{
    protected $table = 'b0612_diary';

    protected $fillable = ['owner_name', 'location_name', 'severity', 'public_flag', 'happened_on', 'happened_at'];

    protected $casts = ['public_flag' => 'boolean', 'happened_on' => 'date', 'happened_at' => 'datetime'];
}
