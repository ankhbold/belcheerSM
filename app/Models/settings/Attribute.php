<?php

namespace App\Models\settings;
use App\Models\systemSettings\Codelist;
use App\Models\settings\Attribute_group_map;
use App\Models\settings\Attribute_group;

use Illuminate\Database\Eloquent\Model;


class Attribute extends Model
{
    protected $table = 'codelists.cl_attribute';
    protected $primaryKey = 'id';

    public static function rules()
    {
        return array(
            // 'name' => 'required',
            //'boundary_width' => 'required',
            // 'type' => 'required',
        );
    }

    public function parent()
    {
        return $this->belongsTo(Attribute::class, 'parent_id');
    }
    public function getType()
    {
        return $this->belongsTo(Codelist::class, 'attribute_data_type', 'id');
    }
    public function attributeGroupMaps()
    {
        return $this->hasMany(Attribute_group_map::class, 'attribute_id');
    }
    public function attributeGroup()
    {
        return $this->belongsTo(Attribute_group_map::class, 'id','attribute_id');
    }

    

    public function hasChildren()
    {
        return $this->children->count() > 0;
    }
}
