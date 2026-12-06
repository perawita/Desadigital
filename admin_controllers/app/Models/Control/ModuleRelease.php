<?php

namespace App\Models\Control;

use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ModuleRelease extends ControlModel
{
    protected $table = 'module_releases';

    protected $fillable = [
        'module_version_id',
        'release_tag',
        'release_notes',
        'checksum',
        'download_url',
        'released_at',
        'released_by',
    ];

    protected $casts = [
        'released_at' => 'datetime',
    ];

    public function version(): BelongsTo
    {
        return $this->belongsTo(ModuleVersion::class, 'module_version_id');
    }

    public function publisher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'released_by');
    }
}
