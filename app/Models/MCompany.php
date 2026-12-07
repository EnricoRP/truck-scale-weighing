<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MCompany extends Model
{
    protected $table = 'm_company';

    const CREATED_AT = 'dtRecord';
    const UPDATED_AT = 'dtModified';

    protected $guarded = [];

    public function userAdd(): BelongsTo
    {
        return $this->belongsTo(User::class, 'UserRecord', 'id');
    }

    public function userEdit(): BelongsTo
    {
        return $this->belongsTo(User::class, 'UserModified', 'id');
    }
}
