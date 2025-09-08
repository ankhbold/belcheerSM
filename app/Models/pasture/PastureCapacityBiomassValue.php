<?php

namespace App\Models\pasture;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PastureCapacityBiomassValue extends Model
{
    use HasFactory;
    protected $table = 'pasture.ps_pasture_biomass_value';
    protected $primaryKey = 'id';

    public static function rules()
    {
        return array(
            // 'test_1' => 'required',
            // 'test_2' => 'required',
            // 'test_3' => 'required',
            // 'test_4' => 'required',
            // 'test_5' => 'required',
        );
    }
    
}
