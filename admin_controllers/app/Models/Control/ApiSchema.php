<?php

namespace App\Models\Control;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApiSchema extends ControlModel
{
    protected $table = 'api_schemas';

    protected $fillable = [
        'api_endpoint_id',
        'type',
        'content_type',
        'schema_definition',
        'example',
        'description',
    ];

    protected $casts = [
        'schema_definition' => 'array',
        'example' => 'array',
    ];

    public function endpoint(): BelongsTo
    {
        return $this->belongsTo(ApiEndpoint::class, 'api_endpoint_id');
    }
}
