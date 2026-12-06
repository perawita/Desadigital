<?php

namespace App\Models\Control;

use Illuminate\Database\Eloquent\Model;

abstract class ControlModel extends Model
{
    /**
     * The database connection that should be used by the model.
     *
     * @var string
     */
    protected $connection = 'control';
}
