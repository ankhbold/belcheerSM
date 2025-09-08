<?php

namespace App\Repositories\settings\layerCodeClassify;

use App\Repositories\settings\layerCodeClassify\LayerCodeClassifyRepository;
use App\Models\settings\LayerCodeClassify;
use DataTables;
use Illuminate\Support\Facades\Auth;
use DB;

class EloquentLayerCodeClassifyRepository implements LayerCodeClassifyRepository
{
    public function find($id)
    {
        return LayerCodeClassify::find($id);
    }

    public function all()
    {
        return LayerCodeClassify::all();
    }

    public function create($input)
    {
        $layertClassifyType = new LayerCodeClassify;
        if(@$input['layer'] == 'add_lc'){
            $layertClassifyType->name = @$input['name'];
            $layertClassifyType->parent_id = @$input['parent_id'];
            $layertClassifyType->layer_type_id = @$input['layer_type'];
            $layertClassifyType->code = @$input['code'];
            $layertClassifyType->fill_color = @$input['fill_color'];
            $layertClassifyType->boundary_color = @$input['boundary_color'];
            $layertClassifyType->boundary_width = @$input['boundary_width'];
            $layertClassifyType->opacity = @$input['opacity'];
            $layertClassifyType->attribute_id = @$input['attribute_id'];
        } else if(@$input['layer'] == 'add_lc_group'){
            $layertClassifyType->name = @$input['name'];
            $layertClassifyType->parent_id = NULL;
            $layertClassifyType->layer_type_id = @$input['layer_type'];
            $layertClassifyType->code = @$input['code'];
            $layertClassifyType->fill_color = @$input['fill_color'];
            $layertClassifyType->boundary_color = @$input['boundary_color'];
            $layertClassifyType->boundary_width = @$input['boundary_width'];
            $layertClassifyType->opacity = @$input['opacity'];
            $layertClassifyType->attribute_id = @$input['attribute_id'];
        }
        $layertClassifyType->created_by = Auth::user()->id;
        $layertClassifyType->is_active = true;
        $layertClassifyType->save();
        return $layertClassifyType;
    }

    public function update($input)
    {
        $id = $input['id'];
        $layertClassifyType = LayerCodeClassify::find($id);
        if(@$input['layer'] == 'add_lc'){
            $layertClassifyType->name = @$input['name'];
            // $layertClassifyType->parent_id = @$input['parent_id']; odoogoor parent_id oorchlohgui
            $layertClassifyType->layer_type_id = @$input['layer_type'];
            $layertClassifyType->code = @$input['code'];
            $layertClassifyType->fill_color = @$input['fill_color'];
            $layertClassifyType->boundary_color = @$input['boundary_color'];
            $layertClassifyType->boundary_width = @$input['boundary_width'];
            $layertClassifyType->opacity = @$input['opacity'];
            $layertClassifyType->attribute_id = @$input['attribute_id'];
        } else if(@$input['layer'] == 'add_lc_group'){
            $layertClassifyType->name = @$input['name'];
            $layertClassifyType->parent_id = NULL;
            $layertClassifyType->layer_type_id = @$input['layer_type'];
            $layertClassifyType->code = @$input['code'];
            $layertClassifyType->fill_color = @$input['fill_color'];
            $layertClassifyType->boundary_color = @$input['boundary_color'];
            $layertClassifyType->boundary_width = @$input['boundary_width'];
            $layertClassifyType->opacity = @$input['opacity'];
            $layertClassifyType->attribute_id = @$input['attribute_id'];
        }

        $layertClassifyType->updated_by = Auth::user()->id;
        $layertClassifyType->is_active = true;
        $layertClassifyType->save();
        return $layertClassifyType;
    }

    public function delete($id)
    {
        $LayerCodeClassify = LayerCodeClassify::find($id);
        return $LayerCodeClassify->delete();
    }

    public function getDatatableList($searchData)
	{
    	$query = LayerCodeClassify::orderBy('order_no');

        $lccName = mb_strtolower($searchData->get('lcc_name'));
        $lccCode = mb_strtolower($searchData->get('lcc_code'));
        $lccType = $searchData->get('lcc_type');
        $lccSubName = mb_strtolower($searchData->get('lcc_sub_name'));
        $lccSubCode = mb_strtolower($searchData->get('lcc_sub_code'));

        $layerType = $searchData->get('l_type');
        $subLayerType = $searchData->get('l_sub_type');

        if(!empty($layerType) && !empty($subLayerType)){
            $query->where('layer_type_id', $subLayerType);
        } else if (!empty($layerType)) {
            $query->where('layer_type_id', $layerType);
        }

        if (!$lccSubName && !$lccSubCode) {
            $query->whereNull('parent_id');
        }

        if (!empty($lccSubName)) {
            $query->whereRaw('LOWER(name) like ?', ['%' . $lccSubName . '%']);
        }
        if (!empty($lccName)) {
            $query->whereRaw('LOWER(name) like ?', ['%' . $lccName . '%']);
        }
        if (!empty($lccCode)) {
            $query->whereRaw('LOWER(code) like ?', ['%' . $lccCode . '%']);
        }
        if (!empty($lccSubCode)) {
            $query->whereRaw('LOWER(code) like ?', ['%' . $lccSubCode . '%']);
        }

        if (!empty($lccType)) {
            $query->where('id', $lccType);
        }

		$data = DataTables::of($query)
        ->editColumn('layer_type_id', function ($LayerCodeClassify) {
			return @$LayerCodeClassify->layerType->name;
		})
        
		->editColumn('created_at', function ($LayerCodeClassify) {
			return @$LayerCodeClassify->created_at;
		})
        ->addColumn('hasChildren', function ($LayerCodeClassify) {
            return $LayerCodeClassify->children()->exists();
        })
		->addColumn('action', function ($LayerCodeClassify) {
			$actionHtml = "";

			$actionHtml = "";

			$actionHtml .= '<a href="#" onclick="editLayerCodeClassify(' . $LayerCodeClassify->id . ')" class="btn btn-icon btn-sm">
								<svg class="w-4 h-4 text-green-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
									<path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17v1a.97.97 0 0 1-.933 1H1.933A.97.97 0 0 1 1 18V5.828a2 2 0 0 1 .586-1.414l2.828-2.828A2 2 0 0 1 5.828 1h8.239A.97.97 0 0 1 15 2M6 1v4a1 1 0 0 1-1 1H1m13.14.772 2.745 2.746M18.1 5.612a2.086 2.086 0 0 1 0 2.953l-6.65 6.646-3.693.739.739-3.692 6.646-6.646a2.087 2.087 0 0 1 2.958 0Z"/>
								</svg>
							</a>';
			$actionHtml .= '<a href="#" onclick="deleteLayerCodeClassify(' . $LayerCodeClassify->id . ')" class="btn btn-icon btn-sm">
								<svg class="w-4 h-4 text-red-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 20">
									<path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M1 5h16M7 8v8m4-8v8M7 1h4a1 1 0 0 1 1 1v3H6V2a1 1 0 0 1 1-1ZM3 5h12v13a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V5Z"/>
								</svg>
							</a>';
			return $actionHtml;
		})->rawColumns(['action',])
		->make(true);
		return $data;
	}

    public function getRootLayerCodeClassifies()
    {
		return DB::select("select clt.id, clt.name, clt.code
        from codelists.cl_layer_code_classify clt 
        where clt.parent_id IS NULL");
	}

    public function getChildIdsByParentId($id)
    {
        return LayerCodeClassify::where('parent_id', $id)->pluck('id')->toArray();
    }

    public function getLayerCodeClassifiesByParentId($id)
    {
        return LayerCodeClassify::where('parent_id', $id)->get();
    }

    public function deleteByParentId($parent_id)
    {
        return LayerCodeClassify::where('parent_id', $parent_id)->delete();
    }

    public function hasChildLayerCodeClassifies($parent_id)
    {
        return LayerCodeClassify::where('parent_id', $parent_id)->exists();
    }

    public function getChildrenWithLayerType($parent_id)
    {
        return LayerCodeClassify::where('parent_id', $parent_id)->with('layerType')->get();
    }

    public function getLayerCodeClassifyById()
    {
        
    }
}
