<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Models\systemSettings\RoleUser as roleUserModel;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $table = 'system_main.sm_user';
    protected $primaryKey = 'id';

    public static function rules()
    {
        return array(
            'username' => 'required',
            'firstname' => 'required',
            'lastname' => 'required',
            'phone' => 'required',
            'register' => 'required',
            // 'email' => 'required',
            'password' => 'required'
        );
    }

    protected $fillable = [
        // 'username',
        // 'firstname',
        // 'lastname',
        // 'phone',
        // 'register',
        // 'email',
        // 'password',
        // 'id'
        'name',
        'email',
        'password',
        'id'
    ];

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
    ];
    public function roleUserModel()
    {
        return $this->hasMany(roleUserModel::class, 'user_id');
    }
}
