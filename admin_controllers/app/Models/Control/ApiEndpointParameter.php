<?php

namespace App\Models\Control;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApiEndpointParameter extends ControlModel
{
    protected $table = 'api_endpoint_parameters';

    protected $fillable = [
        'api_endpoint_id',
        'name',
        'in',
        'type',
        'is_required',
        'default_value',
        'description',
    ];

    protected $casts = [
        'is_required' => 'boolean',
    ];

    public function endpoint(): BelongsTo
    {
        return $this->belongsTo(ApiEndpoint::class, 'api_endpoint_id');
    }
}
