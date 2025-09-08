<?php

namespace App\Repositories\settings\layerType;

use App\Repositories\settings\layerType\LayerTypeRepository;
use App\Models\settings\LayerType;
use DataTables;
use Illuminate\Support\Facades\Auth;
use Config;
use DB;

class EloquentLayerTypeRepository implements LayerTypeRepository
{
	public function find($id)
	{
		return LayerType::find($id);
	}

	public function all()
	{
		return LayerType::all();
	}

	public function create($input)
	{
		$layer_type = new LayerType;
		if (@$input['layer'] == 'add_layer') {
			//find max order_no
			$parent_layer_type_id = @$input['layer_type_id'];
			$max_order_no = LayerType::where('parent_id', $parent_layer_type_id)->max('order_no');

			$layer_type->order_no = is_null($max_order_no) ? 1 : $max_order_no + 1;

			$layer_type->name = @$input['layer_type_name'];
			$layer_type->parent_id = @$input['layer_type_id'];
			$layer_type->description = @$input['description'];
			$layer_type->fill_color = @$input['fill_color'];
			$layer_type->boundary_color = @$input['boundary_color'];
			$layer_type->boundary_width = @$input['boundary_width'] ?? 0.5;
			$layer_type->opacity = @$input['opacity'] ?? 0.5;

			$layer_type->point_zoom_level = @$input['point_zoom_level'] ?? 12;
			$layer_type->point_radius = @$input['point_radius'] ?? 8;
			$layer_type->zoom_fill_color = @$input['zoom_fill_color'];
			$layer_type->zoom_opacity = @$input['zoom_opacity'] ?? 0.5;
			$layer_type->stroke_width = @$input['stroke_width'] ?? 5;
			$layer_type->zoom_stroke_color = @$input['zoom_stroke_color'];
		} else if (@$input['layer'] == 'add_group') {
			$layer_type->name = @$input['layer_group_name'];
			//$layer_type->image64 = @$input['image'];

			//setting order_no when parent_id is null
			$max_order_no = LayerType::whereNull('parent_id')
				->where('name', '!=', 'other layers')
				->max('order_no');

			if (is_null($max_order_no)) {
				$layer_type->order_no = 1;
			} else {
				$layer_type->order_no = $max_order_no + 1;
			}

			$other_layer_id = Config::get('codelists.layer_type')['other_layers'];
			$other_layer = LayerType::whereNull('parent_id')
				->where('id', $other_layer_id)
				->first();

			if ($other_layer && $layer_type->order_no >= $other_layer->order_no) {
				$layer_type->order_no = $other_layer->order_no - 1;
				$other_layer->order_no += 1;
				$other_layer->save();
			}
			$layer_type->parent_id = NULL;
		}

		$layer_type->created_by = Auth::user()->id;
		$layer_type->is_active = true;
		$layer_type->save();
		return $layer_type;
	}

	public function update($input)
	{
		$id = $input['layer_type_id'];
		$layer_type =  LayerType::find($id);
		if (@$input['layer'] == 'add_layer') {
			$layer_type->name = @$input['layer_type_name'];
			$layer_type->description = @$input['description'];
			$layer_type->fill_color = @$input['fill_color'];
			$layer_type->boundary_color = @$input['boundary_color'];
			$layer_type->boundary_width = @$input['boundary_width'] ?? 0.5;
			$layer_type->opacity = @$input['opacity'] ?? 0.5;
			$layer_type->point_zoom_level = @$input['point_zoom_level'] ?? 12;
			$layer_type->point_radius = @$input['point_radius'] ?? 8;
			$layer_type->zoom_fill_color = @$input['zoom_fill_color'];
			$layer_type->zoom_opacity = @$input['zoom_opacity'] ?? 0.5;
			$layer_type->stroke_width = @$input['stroke_width'] ?? 5;
			$layer_type->zoom_stroke_color = @$input['zoom_stroke_color'];
		} else if (@$input['layer'] == 'add_group') {

			$layer_type->name = @$input['layer_group_name'];
			$layer_type->parent_id = NULL;
		}

		$layer_type->updated_by = Auth::user()->id;
		$layer_type->is_active = true;
		$layer_type->save();
		return $layer_type;
	}

	public function getDatatableList($searchData)
	{
		$qry = LayerType::orderBy('order_no');

		$layer_type_name = mb_strtolower($searchData->get('layer_type_name'));

		if (!$layer_type_name) {
			$qry->whereNull('parent_id');
		}
		if (!empty($layer_type_name)) {
			$qry->whereRaw('LOWER(name) like ?', ['%' . $layer_type_name . '%']);
		}
		$data = Datatables::make($qry)
			->editColumn('created_at', function ($LayerCodeClassify) {
				return @$LayerCodeClassify->created_at;
			})
			->addColumn('hasChildren', function ($layerType) {
				return $layerType->children()->exists();
			})

			->addColumn('action', function ($layerType) {
				$actionHtml = "";

				$actionHtml = "";

				$actionHtml .= '<a href="#" data-id="' . $layerType->id . '"  class="edit-btn btn btn-icon btn-sm">
									<svg class="w-4 h-4 text-green-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
										<path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17v1a.97.97 0 0 1-.933 1H1.933A.97.97 0 0 1 1 18V5.828a2 2 0 0 1 .586-1.414l2.828-2.828A2 2 0 0 1 5.828 1h8.239A.97.97 0 0 1 15 2M6 1v4a1 1 0 0 1-1 1H1m13.14.772 2.745 2.746M18.1 5.612a2.086 2.086 0 0 1 0 2.953l-6.65 6.646-3.693.739.739-3.692 6.646-6.646a2.087 2.087 0 0 1 2.958 0Z"/>
									</svg>
								</a>';
				$actionHtml .= '<a href="#" onclick="deletelayerType(' . $layerType->id . ')" class="btn btn-icon btn-sm">
									<svg class="w-4 h-4 text-red-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 20">
										<path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M1 5h16M7 8v8m4-8v8M7 1h4a1 1 0 0 1 1 1v3H6V2a1 1 0 0 1 1-1ZM3 5h12v13a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V5Z"/>
									</svg>
								</a>';
				return $actionHtml;
			})->rawColumns(['action',])
			->make(true);
		return $data;
	}

	public function getLayerTypeByParentId($parent_id)
	{
		return LayerType::where('parent_id', $parent_id)->get();
	}

	public function hasChildLayerTypes($id)
	{
		return LayerType::where('parent_id', $id)->exists();
	}

	public function getChildLayerType($parent_id)
	{
		return LayerType::where('parent_id', $parent_id)
			->select('id', 'name', 'order_no')
			->orderBy('order_no')
			->get();
	}

	public function getRootLayerTypes()
	{
		return DB::select("select clt.id, clt.name
        from codelists.cl_layer_type clt 
        where clt.parent_id IS NULL
        order by clt.order_no");
	}
}
