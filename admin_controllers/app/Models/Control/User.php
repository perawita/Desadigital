<?php

namespace App\Models\Control;

use App\Models\User as BaseUser;

/**
 * Class User
 *
 * Model pengguna terpusat pada platform SaaS SID (Database sid_control).
 * Memastikan autentikasi dan pengelolaan pengguna (Super Admin & Member Tenant Desa)
 * selalu diambil dari database kontrol (sid_control) dan TIDAK PERNAH menggunakan
 * database lokal desa seperti sid_kesik.
 *
 * @package App\Models\Control
 */
class User extends BaseUser
{
    /**
     * Nama koneksi database kontrol platform (sid_control).
     *
     * @var string
     */
    protected $connection = 'control';

    /**
     * Nama tabel pengguna pada database kontrol.
     *
     * @var string
     */
    protected $table = 'users';
}
