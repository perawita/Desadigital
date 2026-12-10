<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ControlSubscription extends Model
{
    protected $connection = 'control';
    protected $table = 'subscriptions';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id_subscribe',
        'tenant_id',
        'id_tenant',
        'plan_id',
        'id_plan',
        'status',
        'invoice_number',
        'total_amount',
        'payment_status',
        'starts_at',
        'ends_at',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at'   => 'datetime',
    ];

    public function plan(): BelongsTo
    {
        return $this->belongsTo(ControlPlan::class, 'plan_id', 'id');
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(ControlTenant::class, 'tenant_id', 'id');
    }
}
