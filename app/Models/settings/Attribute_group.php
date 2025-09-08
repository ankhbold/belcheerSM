<?php

namespace App\Models\settings;
use App\Models\settings\Attribute_group_map;

use Illuminate\Database\Eloquent\Model;


class Attribute_group extends Model
{
    protected $table = 'codelists.cl_attribute_group';
    protected $primaryKey = 'id';

    public static function rules()
    {
        return array(
            // 'name' => 'required',
            //'boundary_width' => 'required',
            // 'type' => 'required',
        );
    }
    public function attribute_group()
    {
        return $this->hasMany(AttributeGroup::class, 'attribute_group_id');
    }
    public function parent()
    {
        return $this->belongsTo(Attribute::class, 'parent_id');
    }
    public function attributeGroupMaps()
    {
        return $this->hasMany(Attribute_group_map::class, 'attribute_group_id');
    }
    public function children()
    {
        return $this->hasMany(Attribute::class, 'parent_id');
    }

    public function hasChildren()
    {
        return $this->children->count() > 0;
    }
}
