<?php

namespace App\Models\rancherHousehold;

use App\Models\systemSettings\Codelist;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\legal_entities\LegalEntities;

class HouseholdMember extends Model
{
    use HasFactory;
    protected $table = 'base.bs_person_group_member';
    protected $primaryKey = 'id';

    public static function rules()
    {
        return array();
    }

    public function getName(){
        return $this->belongsTo(LegalEntities::class, 'member_person_id');
    }

    public function getRole(){
        return $this->belongsTo(Codelist::class, 'member_type');
    }

}
