<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ControlPlan extends Model
{
    protected $connection = 'control';
    protected $table = 'plans';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id_plan',
        'code',
        'name',
        'tier_tag',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
