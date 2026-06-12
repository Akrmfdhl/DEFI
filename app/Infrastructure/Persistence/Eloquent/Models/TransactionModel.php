<?php

namespace App\Infrastructure\Persistence\Eloquent\Models;

use Illuminate\Database\Eloquent\Model;

final class TransactionModel extends Model
{
    protected $table = 'transactions';
    protected $guarded = [];
    protected $casts = ['payload' => 'array'];
}
