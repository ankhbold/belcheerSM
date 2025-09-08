<?php

namespace App\Models\settings;

use Illuminate\Database\Eloquent\Model;
use App\Models\settings\Attribute_group;


class Attribute_group_map extends Model
{
    protected $table = 'codelists.cl_attribute_group_map';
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

    public function children()
    {
        return $this->hasMany(Attribute::class, 'parent_id');
    }

    public function hasChildren()
    {
        return $this->children->count() > 0;
    }

    // public function getGroupName()
    // {
    //     return $this->belongsTo(Attribute_group::class, 'parent_id');
    // }

    public function getGroupName()
    {
        return $this->belongsTo(Attribute_group::class, 'id','attribute_group_id');
    }
}
