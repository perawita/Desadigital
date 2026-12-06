<?php

namespace App\Models\Control;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApiEndpointPermission extends ControlModel
{
    protected $table = 'api_endpoint_permissions';

    protected $fillable = [
        'api_endpoint_id',
        'permission_code',
        'description',
        'is_required',
    ];

    protected $casts = [
        'is_required' => 'boolean',
    ];

    public function endpoint(): BelongsTo
    {
        return $this->belongsTo(ApiEndpoint::class, 'api_endpoint_id');
    }
}
