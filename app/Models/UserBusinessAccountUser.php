<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserBusinessAccountUser extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'user_business_account_users';
    protected $primaryKey = 'id';
}
