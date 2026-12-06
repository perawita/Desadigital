<?php

namespace App\Models\Control;

use Laravel\Sanctum\PersonalAccessToken as SanctumPersonalAccessToken;

class PersonalAccessToken extends SanctumPersonalAccessToken
{
    /**
     * Pastikan token Sanctum selalu disimpan & dibaca dari koneksi database 'control' (sid_control).
     */
    protected $connection = 'control';
}
