<?php

namespace App\Models\rancherHousehold;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\legal_entities\LegalEntities;

class HouseholdLocation extends Model
{
    use HasFactory;
    protected $table = 'pasture.ps_person_group_location';
    protected $primaryKey = 'id';

    public static function rules()
    {
        return array(
            'location-season' => 'required',
            'location-year' => 'required',
        );
    }

}
