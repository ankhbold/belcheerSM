<?php

namespace App\Models\legal_entities;

use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Model;
use App\Models\systemSettings\Codelist;
use Config;

class LegalEntities extends Model
{
    protected $table = 'base.bs_person';
    protected $primaryKey = 'person_id';

    public static function rules()
    {
        return array(
        );
    }


    public function personType()
    {
        return $this->belongsTo(Codelist::class, 'type', 'code');
    }

    public function profCompany()
    {
        return $this->belongsToMany('profCompany\ProfCompany', 'base.bs_prof_company', 'id', 'prof_organisation_id');
    }

    public function parcels()
    {
        return $this->belongsTo('parcel\Parcel', 'person_id', 'person_id');
    }

    public function profCompanyId()
    {
        return $this->belongsTo('profCompany\ProfCompany', 'base.sd_prof_company_staff', 'prof_company_id', 'prof_company_id');
    }
}
