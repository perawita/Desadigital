<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class KeuanganApproval extends Model
{
    protected $table = 'keuangan_approvals';

    protected $fillable = [
        'approvable_type',
        'approvable_id',
        'tahap',
        'keputusan',
        'catatan',
        'actor_user_id',
        'actor_name',
        'actor_role',
        'acted_at',
    ];

    protected $casts = [
        'acted_at' => 'datetime',
    ];

    public function approvable(): MorphTo
    {
        return $this->morphTo();
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_user_id', 'id_user');
    }
}
