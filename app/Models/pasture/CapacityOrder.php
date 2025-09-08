<?php

namespace App\Models\pasture;

use App\Models\legal_entities\LegalEntities;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CapacityOrder extends Model
{
    use HasFactory;
    protected $table = 'pasture.ps_capacity_order';
    protected $primaryKey = 'id';

    public static function rules()
    {
        return array(
            'customer_id' => 'required',
        );
    }

    public function getCapacityOrder()
    {
        return $this->belongsTo(LegalEntities::class,'person_id','person_id');
    }
}
