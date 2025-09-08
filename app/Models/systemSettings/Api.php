<?php

namespace App\Models\systemSettings;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\legal_entities\LegalEntities;

class Api extends Model
{
    use HasFactory;
    protected $table = 'system_main.sm_api';
    protected $primaryKey = 'id';

    public static function rules()
    {
        return array(
            'api_url' => 'required',
            //'description' => 'required',
            'test_params' => 'required',
            'username' => 'required',
            'password' => 'required',
            // 'is_wms' => 'required',
            'layer_type_id' => 'required',
            'person_id' => 'required',
          
        );
    }
  
    public function getPerson()
    {
        return $this->belongsTo(LegalEntities::class, 'person_id', 'person_id');
    }
}
