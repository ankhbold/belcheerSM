<?php

namespace App\Repositories\settings;

use App\Models\settings\Attribute;
use App\Repositories\settings\LayerAttributeValueRepository;
use App\Models\settings\LayerAttributeValue;
use App\Models\settings\Attribute_group_map;
use App\Models\settings\Attribute_group;
use App\Models\baseLayers\BaseLayers;
use Illuminate\Http\Request;
use DataTables;
use DB;
use function PHPUnit\Framework\isEmpty;

class EloquentLayerAttributeValueRepository implements LayerAttributeValueRepository
{
	public function find($id)
	{
		// $id нь бүхэл тоо эсэхийг шалгаарай
		$id = (int) $id;

		return LayerAttributeValue::find($id);
	}

	public function all()
	{
		return LayerAttributeValue::all();
	}

    public function findByGeomId($geom_id) {
        return DB::select("select plav.attr_value, ca.name, ca.short_name, cag.group_name, ca.attribute_data_type as data_type
            from pasture.ps_layer_attribute_value plav
            left join codelists.cl_attribute ca on ca.id = plav.attribute_id
            left join codelists.cl_attribute_group_map cagm on cagm.attribute_id = plav.attribute_id
            left join codelists.cl_attribute_group cag on cagm.attribute_group_id = cag.id
            where plav.geom_id = $geom_id;");
    }
	public function create($input)
		{
			$value = new LayerAttributeValue;
            $value->attribute_id = @$input['attribute_id'];
            $value->geom_id = @$input['geom_id'];
            $value->attr_value = @$input['attr_value'];
            $value->save();

			return $value;
		}

		// In your repository (EloquentAttributeRepository or similar)

    public function update($input)
    {
        if (@$input['id']) {
            $value = LayerAttributeValue::find(@$input['id']);
        } else {
            $value = LayerAttributeValue::where("attribute_id", @$input['attribute_id'])->where("geom_id", @$input['geom_id'])->get();
            if ($value->isEmpty() || @$input['data_type'] == 912) {
                return $this->create($input);
            }
            $value = $value->first();
        }

        $value->attr_value = @$input['attr_value'];
        $value->save();

        return true;
    }


	public function delete($id)
	{
		$value = LayerAttributeValue::find($id);

		if (!$value) {
			// Handle the case where the attribute is not found
			return response()->json(['message' => 'Attribute value not found.'], 404);
		}

		// Now, delete the Attribute
        $value->delete();

		return response()->json(['message' => 'Attribute value deleted successfully.']);
	}

}
