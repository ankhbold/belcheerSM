<?php

namespace App\Models\systemSettings;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    use HasFactory;
    protected $table = 'system_main.sm_user';
    protected $primaryKey = 'id';
    public static function rules()
    {
        return array(
            'username' => 'required',
            'firstname' => 'required',
            'lastname' => 'required',
            'phone' => 'required',
            'email' => 'required',
            'register' => 'required',
        );
    }
}
