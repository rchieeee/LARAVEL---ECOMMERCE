<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class UserMongos extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'users';

    protected $fillable = [
        'name',
        'email',
        'password',
        'profile_image',
        'google_id',
    ];
}
