<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

use App\Models\UserBusinessAccountUser;

class UserAccountBusiness extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'user_account_business';
    protected $primaryKey = 'id';

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($userAccountBusiness) {
            $userAccountBusiness->uuid = Str::uuid()->toString();
            $userAccountBusiness->hash_id = md5(microtime(true));
        });
    }

    /**Relationship */
    public function userBusinessAccountUsers()
    {
        return $this->hasMany(UserBusinessAccountUser::class,'user_business_account_id','id');
    }
}
