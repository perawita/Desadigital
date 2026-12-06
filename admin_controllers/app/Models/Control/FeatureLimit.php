<?php

namespace App\Models\Control;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FeatureLimit extends ControlModel
{
    protected $table = 'feature_limits';

    protected $fillable = [
        'feature_id',
        'limit_type',
        'default_limit',
        'description',
    ];

    protected $casts = [
        'default_limit' => 'integer',
    ];

    public function feature(): BelongsTo
    {
        return $this->belongsTo(Feature::class);
    }
}
