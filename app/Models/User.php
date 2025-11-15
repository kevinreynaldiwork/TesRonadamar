<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class User extends Model
{
    protected $table = 'users';

    public $timestamps = false; // karena tidak pakai created_at & updated_at bawaan Laravel

    protected $fillable = [
        'username',
        'email',
        'password',
        'role',
        'created_by',
        'created_on',
        'updated_by',
        'updated_on',
        'Active'
    ];
}