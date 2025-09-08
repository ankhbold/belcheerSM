<?php

namespace App\Models\profCompany;

use App\Models\legal_entities\LegalEntities;
use App\Models\systemSettings\Codelist;
use App\Models\User;
use App\Models\systemSettings\RoleUser as roleUserModel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Model;
use Config;

class ProfStaff extends Model
{
    protected $table = 'base.bs_prof_company_employee';
    protected $primaryKey = 'id';

    public static function rules()
    {
        return array(
            'position_type_id' => 'required',
            'employee_id' => 'required',
            'prof_company_id' => 'required'
        );
    }

    public static function boot() {

        parent::boot();

        static::creating(function($preservativeParcel) {

            // do somthing here
            if(Auth::user())
            {
                $preservativeParcel->created_by = Auth::user()->id;
            }            
        });
    }
    public function person()
    {
        return $this->belongsTo(LegalEntities::class, 'employee_id', 'person_id');
    }
    public function position()
        {
            return $this->belongsTo(Codelist::class, 'position_type_id', 'id');
        }
        public function roleUserModel()
        {
            return $this->hasMany(roleUserModel::class, 'user_id');
        }

        public function User_delete()
        {
            return $this->hasMany(User::class, 'id');
        }
    public function agrSeasons()
    {
        return $this->hasMany('core\Season', 'pro_person_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'person_id', 'person_id');
    }
    // public function users()
    // {
    // 	return $this->belongsToMany(User::class, RoleUser::class, 'role_id', 'user_id')->withPivot('user_id')->selectRaw("system_main.sm_user.*, concat(substr(lastname, 1, 1), '.', firstname) as full_name");
    // }
}
