<?php

namespace App\Models\Control;

use Illuminate\Database\Eloquent\Relations\HasMany;

class ModuleCategory extends ControlModel
{
    protected $table = 'module_categories';

    protected $fillable = [
        'code',
        'name',
        'description',
        'icon',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    public function modules(): HasMany
    {
        return $this->hasMany(Module::class, 'category_id');
    }
}
