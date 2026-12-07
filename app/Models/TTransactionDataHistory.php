<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TTransactionDataHistory extends Model
{
    protected $table = 't_transaction_data_history';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'Void' => 'integer',
            'Gross' => 'float',
            'Tare' => 'float',
            'Nett' => 'float',
        ];
    }

    public function userAdd(): BelongsTo
    {
        return $this->belongsTo(User::class, 'UserRecord', 'id');
    }

    public function userEdit(): BelongsTo
    {
        return $this->belongsTo(User::class, 'UserModified', 'id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(MCompany::class, 'CompanyID', 'CompanyID');
    }

    public function material(): BelongsTo
    {
        return $this->belongsTo(MMaterial::class, 'MaterialID', 'MaterialID');
    }
}
