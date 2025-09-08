<?php

namespace App\Models\settings;

use Illuminate\Database\Eloquent\Model;


class LayerType extends Model
{
    protected $table = 'codelists.cl_layer_type';
    protected $primaryKey = 'id';

    public static function rules()
    {
        return array(
            'layer' => 'required',
        );
    }

    public function parent()
    {
        return $this->belongsTo(LayerType::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(LayerType::class, 'parent_id');
    }

    public function hasChildren()
    {
        return $this->children->count() > 0;
    }
}
