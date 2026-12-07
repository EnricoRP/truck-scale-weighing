<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MDefault extends Model
{
    protected $table = 'm_default';

    const CREATED_AT = 'dtRecord';
    const UPDATED_AT = 'dtModified';

    protected $guarded = [];
}
