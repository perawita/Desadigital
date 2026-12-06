<?php

namespace App\Models\Control;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ApiContractVersion extends ControlModel
{
    protected $table = 'api_contract_versions';

    protected $fillable = [
        'api_contract_id',
        'version',
        'status',
        'changelog',
    ];

    public function contract(): BelongsTo
    {
        return $this->belongsTo(ApiContract::class, 'api_contract_id');
    }

    public function endpoints(): HasMany
    {
        return $this->hasMany(ApiEndpoint::class);
    }
}
