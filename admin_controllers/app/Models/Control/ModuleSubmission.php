<?php

namespace App\Models\Control;

use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ModuleSubmission extends ControlModel
{
    protected $table = 'module_submissions';

    protected $fillable = [
        'module_development_id',
        'module_version_id',
        'submitted_by',
        'submission_notes',
        'commit_hash',
        'status', // pending, reviewing, approved, rejected
        'submitted_at',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
    ];

    public function development(): BelongsTo
    {
        return $this->belongsTo(ModuleDevelopment::class, 'module_development_id');
    }

    public function version(): BelongsTo
    {
        return $this->belongsTo(ModuleVersion::class, 'module_version_id');
    }

    public function submitter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(ModuleReview::class);
    }
}
