<?php

namespace App\Models\Control;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PlanPrice extends ControlModel
{
    protected $table = 'plan_prices';

    protected $fillable = [
        'plan_id',
        'billing_cycle',
        'duration_months',
        'price',
        'original_price',
        'discount_price',
        'discount_percent',
        'currency',
        'is_active',
    ];

    protected $casts = [
        'duration_months' => 'integer',
        'price' => 'decimal:2',
        'original_price' => 'decimal:2',
        'discount_price' => 'decimal:2',
        'discount_percent' => 'integer',
        'is_active' => 'boolean',
    ];

    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }
}
