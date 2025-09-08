<?php

namespace App\Models\rancherHousehold;

use App\Models\systemSettings\Codelist;
use App\Models\rancherHousehold\RancherHousehold;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Livestock extends Model
{
    use HasFactory;
    protected $table = 'pasture.ps_person_group_livestock';
    protected $primaryKey = 'id';

    protected $fillable = [
        'live_stock_type',
        'person_group_id',
        'current_value',
        'current_year',
    ];

    public static function rules()
    {
        return array();
    }

    public function livestockType(){
        return $this->belongsTo(Codelist::class, 'live_stock_type');
    }

}

