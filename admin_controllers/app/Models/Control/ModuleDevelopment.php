<?php

namespace App\Models\Control;

use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ModuleDevelopment extends ControlModel
{
    protected $table = 'module_developments';

    protected $fillable = [
        'module_id',
        'developer_id',
        'branch_name',
        'repository_url',
        'status', // planning, in_progress, completed, paused
        'started_at',
        'completed_at',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }

    public function developer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'developer_id');
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(ModuleSubmission::class);
    }
}
