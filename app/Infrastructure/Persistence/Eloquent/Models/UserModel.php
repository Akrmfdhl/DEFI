<?php

namespace App\Infrastructure\Persistence\Eloquent\Models;

use Laravel\Sanctum\HasApiTokens;
use Illuminate\Foundation\Auth\User as Authenticatable;

final class UserModel extends Authenticatable
{
    use HasApiTokens;

    protected $table = 'users';
    protected $guarded = [];
    protected $hidden = ['remember_token'];
}
