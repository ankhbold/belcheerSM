<?php

namespace App\Models\pasture;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CapacityOrderPersonGroup extends Model
{
    use HasFactory;
    protected $table = 'pasture.ps_capacity_order_person_group';
    protected $primaryKey = 'id';

    public static function rules()
    {
        return array(
            'boss_id' => 'required',
            'pasture_type' => 'required'
        );
    }
}
