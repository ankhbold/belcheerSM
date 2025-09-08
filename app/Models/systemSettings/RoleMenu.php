<?php

namespace App\Models\systemSettings;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoleMenu extends Model
{
    use HasFactory;
    protected $table = 'system_main.sm_role_menu';
    protected $primaryKey = 'menu_id';

    public static function rules()
    {
        return array(
            'role_id' => 'required',
            'menu_id' => 'required',
        );
    }
    public function getRole()
    {
        return $this->belongsTo(Role::class, 'role_id', 'role_id');
    }
    public function getMenu()
    {
        return $this->belongsTo(Menu::class, 'menu_id', 'menu_id');
    }
    public function getPermission()
    {
        return $this->belongsTo(Permission::class, 'permission_id', 'permission_id');
    }
}
