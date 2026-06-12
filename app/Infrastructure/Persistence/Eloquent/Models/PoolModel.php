<?php

namespace App\Infrastructure\Persistence\Eloquent\Models;

use Illuminate\Database\Eloquent\Model;

final class PoolModel extends Model
{
    protected $table = 'pools';
    protected $guarded = [];
    protected $casts = ['active' => 'boolean'];
}
