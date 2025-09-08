<?php

namespace App\Models\settings;

use Illuminate\Database\Eloquent\Model;

class LayerCodeClassify extends Model
{
    protected $table = 'codelists.cl_layer_code_classify';
    protected $primaryKey = 'id';

    public static function rules()
    {
        return array(
            'name' => 'required',
            'code' => 'required'
        );
    }
    public function layerType()
    {
        return $this->belongsTo(LayerType::class, 'layer_type_id');
    }
    public function parent()
    {
        return $this->belongsTo(LayerCodeClassify::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(LayerCodeClassify::class, 'parent_id');
    }

    public function hasChildren()
    {
        return $this->children->count() > 0;
    }
}
