<?php

namespace App\Models\baseLayers;

use App\Models\settings\LayerCodeClassify;
use App\Models\settings\LayerType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BaseLayers extends Model
{
    use HasFactory;
    protected $table = 'pasture.ps_base_layers';
    protected $primaryKey = 'id';

    public static function rules()
    {
        return array(
            'layer_code_classify_id' => 'required',
            'layer_type_id' => 'required',
            'name' => 'required',
        );
    }
  
    public function layerType()
    {
        return $this->belongsTo(LayerType::class, 'layer_type_id');
    }
    public function layerClassify()
    {
        return $this->belongsTo(LayerCodeClassify::class, 'layer_code_classify_id');
    }
}
