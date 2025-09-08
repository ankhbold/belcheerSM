<?php
namespace App\Repositories\systemSettings\api;

use App\Repositories\systemSettings\api\ApiRepository;
use App\Models\systemSettings\Api;
use DataTables;

class EloquentApiRepository implements ApiRepository
{
    public function find($id)
	{
		return Api::find($id);
	}

	public function all()
	{
		return Api::all();
	}

	public function create($input)
	{
		$api = new Api();
		$api->api_url = @$input['api_url'];
		$api->layer_name = @$input['layer_name'];
		$api->description = @$input['description'];
		$api->test_params = @$input['test_params'];
		$api->username = @$input['username'];
		$api->password = @$input['password'];
		$api->is_wms = @$input['is_wms'];
		$api->layer_type_id = @$input['layer_type_id'];
		$api->person_id = @$input['person_id'];
		$api->save();

		return $api;
    }

    public function update($id, $input)
	{
		$api = Api::find($id);
		$api->api_url = @$input['api_url'];
		$api->layer_name = @$input['layer_name'];
		$api->description = @$input['description'];
		$api->test_params = @$input['test_params'];
		$api->username = @$input['username'];
		$api->password = @$input['password'];
		$api->is_wms = @$input['is_wms']=="on";
		$api->layer_type_id = @$input['layer_type_id'];
		$api->person_id = @$input['person_id'];
		$api->save();

		return $api;
    }

    public function delete($id)
	{
		$api = Api::find($id);
		return $api->delete();
    }

	public function getDatatableList($searchData)
	{
    	$searchValue = $searchData->get('api_search');
		
		
		$query = Api::query();
		if (!empty($searchValue)) {
			$query->where(function ($subQuery) use ($searchValue) {
				$subQuery->where('api_url', 'like', '%' . $searchValue . '%')
					->orWhere('layer_name', 'like', '%' . $searchValue . '%')
					->orWhere('description', 'like', '%' . $searchValue . '%')
					->orWhere('test_params', 'like', '%' . $searchValue . '%')
					->orWhere('username', 'like', '%' . $searchValue . '%')
					->orWhere('password', 'like', '%' . $searchValue . '%')
					->orWhere('token', 'like', '%' . $searchValue . '%')
					->orWhere('is_wms', 'like', '%' . $searchValue . '%')
					->orWhere('layer_type_id', 'like', '%' . $searchValue . '%')
					->orWhere('person_id', 'like', '%' . $searchValue . '%');
			});
		}

		$data = DataTables::of($query)
		->editColumn('created_at', function ($api) {
			return @$api->created_at;
		})
		->editColumn('person_id', function ($api) {
			return @$api->getPerson->first_name;
		})
		->editColumn('is_wms', function ($api) {
			if($api->is_wms == 1) {
				return 'Тийм';
			} else {
					return 'Үгүй';

				}
		})
		->addColumn('action', function ($api) {
			$actionHtml = "";

			$actionHtml = "";

			$actionHtml .= '<a href="#" onclick="editApi(' . $api->id . ')" class="btn btn-icon btn-sm">
								<svg class="w-4 h-4 text-green-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
									<path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17v1a.97.97 0 0 1-.933 1H1.933A.97.97 0 0 1 1 18V5.828a2 2 0 0 1 .586-1.414l2.828-2.828A2 2 0 0 1 5.828 1h8.239A.97.97 0 0 1 15 2M6 1v4a1 1 0 0 1-1 1H1m13.14.772 2.745 2.746M18.1 5.612a2.086 2.086 0 0 1 0 2.953l-6.65 6.646-3.693.739.739-3.692 6.646-6.646a2.087 2.087 0 0 1 2.958 0Z"/>
								</svg>
							</a>';
			$actionHtml .= '<a href="#" onclick="deleteApi(' . $api->id . ')" class="btn btn-icon btn-sm">
								<svg class="w-4 h-4 text-red-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 20">
									<path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M1 5h16M7 8v8m4-8v8M7 1h4a1 1 0 0 1 1 1v3H6V2a1 1 0 0 1 1-1ZM3 5h12v13a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V5Z"/>
								</svg>
							</a>';
			return $actionHtml;
		})->rawColumns(['action',])
		->make(true);

		return $data;
	}
	public function layerTypes()
    {
        $layerTypes = \DB::select("select clt.id as layer_type_id, clt.name as layer_name
        from codelists.cl_layer_type clt 
        where clt.parent_id IS NULL
        order by clt.order_no");

        return $layerTypes;
    }
	public function LayerType1()
    {
        $parentId = \DB::select("select clt.parent_id
        from codelists.cl_layer_type clt 
        where clt.id = $api->layer_type_id");

        return $parentId;
    }
}