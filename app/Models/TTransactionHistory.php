<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TTransactionHistory extends Model
{
    protected $table = 't_transactionhistory';

    public $timestamps = false;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'Sequence' => 'integer',
            'Gross' => 'float',
            'Tare' => 'float',
            'Nett' => 'float',
        ];
    }

    public function userEdit(): BelongsTo
    {
        return $this->belongsTo(User::class, 'UserModified', 'id');
    }
}
