<?php

namespace App\Models\systemSettings;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoleUser extends Model
{
    use HasFactory;

    protected $table = 'system_main.sm_role_user';
    protected $primaryKey = 'id';

    public static function rules()
    {
        return array(
            'user_id' => 'required',
            'role_id' => 'required',
        );
    }

public function getRole()
    {
        return $this->belongsTo(Role::class, 'role_id', 'role_id');
    }
}
