<?php

namespace App\Infrastructure\Persistence\Eloquent\Models;

use Illuminate\Database\Eloquent\Model;

final class LoanModel extends Model
{
    protected $table = 'loans';
    protected $guarded = [];
    protected $casts = ['metadata' => 'array'];
}
