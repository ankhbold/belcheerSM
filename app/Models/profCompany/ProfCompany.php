<?php

namespace App\Models\profCompany;

use App\Models\legal_entities\LegalEntities;
use App\Models\profCompany\ProfStaff;
// use App\Models\systemSettings\RoleUser as roleUserModel;
use App\Models\User as User;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Model;
use Config;
use Illuminate\Support\Facades\Auth;
use core\Season;
class ProfCompany extends Model
{
    protected $table = 'base.bs_prof_company';
    // protected $table = 'base.bs_person';
    protected $primaryKey = 'id';

    public static function rules()
    {
        return array(
            // 'prof_company_id' => 'required',
            'person_id' => 'required'
        );
    }

    public static function boot() {

        parent::boot();

        static::creating(function($preservativeParcel) {

            // do somthing here
            $preservativeParcel->created_by = Auth::user()->id;
        });
    }
    public function roleUserModel()
    {
        return $this->hasMany(roleUserModel::class, 'user_id');
    }
    public function User_delete()
    {
        return $this->hasMany(User::class, 'id');
    }
    public function person()
    {
        return $this->belongsTo(LegalEntities::class, 'prof_company_id', 'person_id');
    }

    public function agrSeasons()
    {
        return $this->hasMany('core\Season', 'pro_person_id');
        // return $this->hasMany(Season::class);
    }

    public function director()
    {
        return $this->belongsTo(LegalEntities::class,  'director_person_id', 'person_id');
            // ->wherePivot('position_type_id', 1);
    }

}
