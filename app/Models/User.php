<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Str;

use App\Models\UserAdditionalInformation;
use App\Models\UserAccountBusiness;
use App\Models\UserProfile;
use App\Models\UserAccount;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes, HasRoles;

    protected $table = 'users';
    protected $primaryKey = 'id';

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($user) {
            $user->uuid = Str::uuid()->toString();
            $user->hash_id = md5(microtime(true));
        });
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**Relationship */
    public function userProfile()
    {
        return $this->hasOne(UserProfile::class,'user_id','id');
    }

    public function userAdditionalInfo()
    {
        return $this->hasOne(UserAdditionalInformation::class,'user_id','id');
    }

    public function userAccounts()
    {
        return $this->hasMany(UserAccount::class,'user_id','id');
    }

    public function userBusinesses()
    {
        return $this->hasMany(UserAccountBusiness::class,'user_id','id');
    }
}
