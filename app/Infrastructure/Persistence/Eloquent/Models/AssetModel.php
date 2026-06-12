<?php

namespace App\Infrastructure\Persistence\Eloquent\Models;

use Illuminate\Database\Eloquent\Model;

final class AssetModel extends Model
{
    protected $table = 'assets';
    protected $guarded = [];
    protected $casts = ['active' => 'boolean'];
}
