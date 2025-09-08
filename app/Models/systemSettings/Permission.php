<?php

namespace App\Models\systemSettings;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    use HasFactory;
    protected $table = 'system_main.sm_permission';
    protected $primaryKey = 'permission_id';

    public static function rules()
    {
        return array(
            'code' => 'required',
            'name' => 'required',
            'name_mn' => 'required',
        );
    }
    
}
