<?php

namespace App\Repositories\settings;

use App\Models\settings\Attribute;
use App\Models\settings\LayerAttribute;
use App\Repositories\settings\LayerAttributeRepository;
use App\Models\settings\LayerAttributeValue;
use App\Models\settings\Attribute_group_map;
use App\Models\settings\Attribute_group;
use App\Models\baseLayers\BaseLayers;
use Illuminate\Http\Request;
use DataTables;
use DB;
use function PHPUnit\Framework\isEmpty;

class EloquentLayerAttributeRepository implements LayerAttributeRepository
{
	public function find($id)
	{
		$id = (int) $id;

		return LayerAttribute::find($id);
	}

	public function all()
	{
		return LayerAttribute::all();
	}


    public function findByAttributeId()
    {
        return LayerAttribute::all();
    }

    public function findByLayerType()
    {
        return LayerAttribute::all();
    }

    public function findByAttributeAndLayerType($attributeId, $layerTypeId)
    {
        return LayerAttribute::query()->where('attribute_id', $attributeId)->where('layer_type_id', $layerTypeId)->first();
    }

    public function create($input) {
        $value = new LayerAttribute();
        $value->attribute_id = @$input['attribute_id'];
        $value->layer_type_id = @$input['layer_type_id'];
        $value->save();

        return $value;
    }

    public function getAttributesByLayerTypeId($id)
    {
        return DB::select("select cla.id as layer_attribute_id, cla.attribute_id, ca.name 
        from codelists.cl_layer_attribute cla 
        join codelists.cl_attribute ca on cla.attribute_id = ca.id
        where cla.layer_type_id = $id");
    }
}
