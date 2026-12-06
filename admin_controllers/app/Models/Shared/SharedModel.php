<?php

namespace App\Models\Shared;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;

abstract class SharedModel extends Model
{
    use BelongsToTenant;

    /**
     * Database connection used for operational shared tenant tables.
     *
     * @var string
     */
    protected $connection = 'shared';
}
