<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TTransaction extends Model
{
    protected $table = 't_transaction';

    const CREATED_AT = 'dtRecord';
    const UPDATED_AT = 'dtModified';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'Void' => 'integer',
            'printCount' => 'integer',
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

    public function company(): BelongsTo
    {
        return $this->belongsTo(MCompany::class, 'CompanyID', 'CompanyID');
    }

    public function material(): BelongsTo
    {
        return $this->belongsTo(MMaterial::class, 'MaterialID', 'MaterialID');
    }

    public function histories(): HasMany
    {
        return $this->hasMany(TTransactionHistory::class, 'TransactionID', 'TransactionID');
    }

    public function dataHistories(): HasMany
    {
        return $this->hasMany(TTransactionDataHistory::class, 'TransactionID', 'TransactionID');
    }
}
