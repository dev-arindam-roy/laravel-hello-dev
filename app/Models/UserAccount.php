<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

use App\Models\UserAccountBusiness;
use App\Models\UserBusinessAccountUser;

class UserAccount extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'user_accounts';
    protected $primaryKey = 'id';

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($userAccount) {
            $userAccount->uuid = Str::uuid()->toString();
            $userAccount->hash_id = md5(microtime(true));
        });
    }

    /**Relationship */
    public function userAccountBusiness()
    {
        return $this->hasOne(UserAccountBusiness::class,'user_account_id','id');
    }

    public function userAccountUsers()
    {
        return $this->hasMany(UserBusinessAccountUser::class,'user_account_id','id');
    }
}
