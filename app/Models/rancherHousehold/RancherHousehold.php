<?php

namespace App\Models\rancherHousehold;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RancherHousehold extends Model
{
    use HasFactory;
    protected $table = 'base.bs_person_group';
    protected $primaryKey = 'id';

    public static function rules()
    {
        return array(
            'rancher_person_id' => 'required',
            'member_role' => 'required',
        );
    }

    public static function memberRules()
    {
        return array(
            'member_person_id' => 'required',
        );
    }

}
