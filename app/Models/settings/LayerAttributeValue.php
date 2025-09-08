<?php

namespace App\Models\settings;
use App\Models\settings\Attribute;

use Illuminate\Database\Eloquent\Model;


class LayerAttributeValue extends Model
{
    protected $table = 'pasture.ps_layer_attribute_value';
    protected $primaryKey = 'id';

    public static function rules()
    {
        return array(
            'attribute_id' => 'required',
            'geom_id' => 'required',
            'attr_value' => 'required',
        );
    }

}
