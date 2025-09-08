<?php

namespace App\Models\pasture;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\systemSettings\Codelist;

use App\Models\profCompany\ProfCompany;
use App\Models\legal_entities\LegalEntities;

class PastureCapacity extends Model
{
    use HasFactory;
    protected $table = 'pasture.ps_pasture_capacity';
    protected $primaryKey = 'id';

    public static function rules()
    {
        return array(
            
        );
    }

    public function profCompany() {
        return $this->belongsTo(ProfCompany::class, 'prof_company_id');
    }

    public function methodType(){
        return $this->belongsTo(Codelist::class, 'capacity_method_type');
    }
    
}
