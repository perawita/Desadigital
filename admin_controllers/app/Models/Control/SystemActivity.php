<?php

namespace App\Models\Control;

use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SystemActivity extends ControlModel
{
    protected $table = 'system_activities';

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'tenant_id',
        'action',
        'description',
        'subject_type',
        'subject_id',
        'ip_address',
        'user_agent',
        'payload',
        'created_at',
    ];

    protected $casts = [
        'payload' => 'array',
        'created_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public static function log(
        string $action,
        string $description,
        ?int $userId = null,
        ?int $tenantId = null,
        ?string $subjectType = null,
        ?int $subjectId = null,
        ?array $payload = null
    ): self {
        return self::create([
            'user_id' => $userId ?? auth()->id(),
            'tenant_id' => $tenantId,
            'action' => $action,
            'description' => $description,
            'subject_type' => $subjectType,
            'subject_id' => $subjectId,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'payload' => $payload,
            'created_at' => now(),
        ]);
    }
}
