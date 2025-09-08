<?php

namespace App\Models\settings;

use Illuminate\Database\Eloquent\Model;

class LayerAttribute extends Model
{
    protected $table = 'codelists.cl_layer_attribute';
    protected $primaryKey = 'id';

    public static function rules()
    {
        return array(
            'attribute_id' => 'required',
            'layer_type_id' => 'required',
        );
    }
}
