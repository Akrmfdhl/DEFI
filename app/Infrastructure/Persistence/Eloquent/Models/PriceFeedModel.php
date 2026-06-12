<?php

namespace App\Infrastructure\Persistence\Eloquent\Models;

use Illuminate\Database\Eloquent\Model;

final class PriceFeedModel extends Model
{
    protected $table = 'price_feeds';
    protected $guarded = [];
}
