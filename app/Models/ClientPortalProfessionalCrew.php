<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientPortalProfessionalCrew extends Model
{
    protected $table = 'b0612_crew';

    protected $fillable = ['crew_name', 'hours_week', 'active_crew', 'skill_name', 'review_on', 'overtime_ok'];

    protected $casts = ['active_crew' => 'boolean', 'review_on' => 'date', 'overtime_ok' => 'boolean'];
}
