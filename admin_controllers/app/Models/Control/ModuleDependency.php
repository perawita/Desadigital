<?php

namespace App\Models\Control;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ModuleDependency extends ControlModel
{
    protected $table = 'module_dependencies';

    protected $fillable = [
        'module_id',
        'depends_on_module_id',
        'min_version',
        'max_version',
        'is_required',
    ];

    protected $casts = [
        'is_required' => 'boolean',
    ];

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class, 'module_id');
    }

    public function dependsOnModule(): BelongsTo
    {
        return $this->belongsTo(Module::class, 'depends_on_module_id');
    }
}
