<?php

namespace App\Models\systemSettings;

use App\Models\Permission;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RolePermission extends Model
{
    use HasFactory;
    protected $table = 'system_main.sm_role_permission';
    protected $primaryKey = 'permission_id';

    public static function rules()
    {
        return array(
            'role_id' => 'required',
            'permission_id' => 'required',
        );
    }
    public function getRole()
    {
        return $this->belongsTo(Role::class, 'role_id', 'role_id');
    }
    public function getPermission()
    {
        return $this->belongsTo(Permission::class, 'permission_id', 'permission_id');
    }
}
