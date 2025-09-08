<?php

namespace App\Models\systemSettings;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;
    protected $table = 'system_main.sm_menu';
    protected $primaryKey = 'menu_id';

    public static function rules()
    {
        return array(
            'code' => 'required',
            'name' => 'required',
            'menu_url' => 'required',
        );
    }
}
