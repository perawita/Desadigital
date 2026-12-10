<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ControlUser extends Model
{
    protected $connection = 'control';
    protected $table = 'users';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id_user',
        'tenant_id',
        'name',
        'email',
        'password',
        'role',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(ControlTenant::class, 'tenant_id', 'id');
    }
}
