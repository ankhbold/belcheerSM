<?php

namespace App\Models\pasture;
use App\Models\systemSettings\Codelist;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CapacityLayerMap extends Model
{
    use HasFactory;
    protected $table = 'pasture.ps_capacity_layer_map';
    protected $primaryKey = 'id';

    public static function rules()
    {
        return array(
            'start_date' => 'required',
            'end_date' => 'required',
            'pasture_type' => 'required',
        );
    }

    public function season()
    {
        return $this->belongsTo(Codelist::class, 'pasture_type', 'id');
    }

}
