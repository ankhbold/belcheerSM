<?php

namespace App\Models\systemSettings;

use App\Models\settings\LayerType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;
    protected $table = 'system_main.sm_role';
    protected $primaryKey = 'role_id';

    public static function rules()
    {
        return array(
            'code' => 'required',
            'name' => 'required',
            'description' => 'required',
        );
    }

    public function users()
    {
    	return $this->belongsToMany(User::class, RoleUser::class, 'role_id', 'user_id')->withPivot('user_id')->selectRaw("system_main.sm_user.*, concat(substr(lastname, 1, 1), '.', firstname) as full_name");
    }
    public function layer_type()
    {
    	return $this->belongsToMany(LayerType::class, RoleLayerType::class, 'role_id', 'layer_type_id')->withPivot('layer_type_id');
    }
}