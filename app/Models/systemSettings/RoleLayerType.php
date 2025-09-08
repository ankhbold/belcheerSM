<?php

namespace App\Models\systemSettings;

use App\Models\settings\LayerType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoleLayerType extends Model
{
    use HasFactory;
    protected $table = 'system_main.sm_role_layer';
    protected $primaryKey = 'layer_type_id';

    public static function rules()
    {
        return array(
            'layer_type_id' => 'required',
            'role_id' => 'required',
        );
    }
    public function getRole()
    {
        return $this->belongsTo(Role::class, 'role_id', 'role_id');
    }
    public function getLayerType()
    {
        return $this->belongsTo(LayerType::class, 'layer_type_id', 'id');
    }
}
