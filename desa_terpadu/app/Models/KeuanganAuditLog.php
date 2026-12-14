<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KeuanganAuditLog extends Model
{
    protected $table = 'keuangan_audit_logs';

    protected $fillable = [
        'entity_type',
        'entity_id',
        'action',
        'description',
        'old_values',
        'new_values',
        'actor_user_id',
        'actor_name',
        'actor_role',
        'ip_address',
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
    ];

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_user_id', 'id_user');
    }
}
