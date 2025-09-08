<?php
namespace App\Repositories\pasture;

use App\Repositories\pasture\CapacityOrderRepository;
use App\Models\pasture\CapacityOrder as CapacityOrder;
use App\Models\rancherHousehold\HouseholdLocation;
use DataTables;
use DB;
use Config;
use Illuminate\Support\Facades\Auth;

class EloquentCapacityOrderRepository implements CapacityOrderRepository
{
    public function find($id)
	{
		return CapacityOrder::find($id);
	}

	public function all()
	{
		return CapacityOrder::all();
	}

	public function create($input)
	{
		$capacityOrder = new CapacityOrder();
		$capacityOrder->order_date = @$input['order_date'];
        $capacityOrder->person_id = @$input['customer_id'];
        $capacityOrder->description = @$input['description'];
		$capacityOrder->created_by = Auth::user()->id;
		$capacityOrder->save();
		return $capacityOrder;
    }

    public function update($id, $input)
	{
		$capacityOrder = CapacityOrder::find($id);
        $capacityOrder->order_date = @$input['order_date'];
        $capacityOrder->person_id = @$input['customer_id'];
        $capacityOrder->description = @$input['description'];
		$capacityOrder->save();

		return $capacityOrder;
    }

    public function delete($id)
	{
		$capacityOrder = CapacityOrder::find($id);
		return $capacityOrder->delete();
    }

	public function getDatatableList($searchData)
	{
    	$searchValue = $searchData->get('search_client_name');
		$user = auth()->user();
		$userId = $user->id;
		$roleId = $user->role;

		// dd($roleId);
		if ($roleId == 1) {
			// Admin user - show all data
			$query = DB::select("SELECT pco.id, bp.first_name, pco.created_at, pco.description, pco.order_date
				FROM pasture.ps_capacity_order pco
				JOIN base.bs_person bp ON pco.person_id = bp.person_id
				WHERE LOWER(bp.first_name) LIKE LOWER(?)
				ORDER BY pco.created_at DESC",
				["%{$searchValue}%"]
			);
		} else {
			// Regular user - show only their created data
			$query = DB::select("SELECT pco.id, bp.first_name, pco.created_at, pco.description, pco.order_date
				FROM pasture.ps_capacity_order pco
				JOIN base.bs_person bp ON pco.person_id = bp.person_id
				WHERE pco.created_by = ?
				AND LOWER(bp.first_name) LIKE LOWER(?)
				ORDER BY pco.created_at DESC",
				[
					$userId,
					"%{$searchValue}%"
				]
			);
    }

		$data = DataTables::make($query)
		->editColumn('created_at', function ($capacityOrder) {
			return @$capacityOrder->created_at;
		})
		
		->addColumn('action', function ($capacityOrder) {
			$actionHtml = "";

			$actionHtml = "";

			$actionHtml .= '<a href="#" onclick="editCapacityOrder(' . $capacityOrder->id . ')" class="btn btn-icon btn-sm">
								<svg class="w-4 h-4 text-green-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
									<path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17v1a.97.97 0 0 1-.933 1H1.933A.97.97 0 0 1 1 18V5.828a2 2 0 0 1 .586-1.414l2.828-2.828A2 2 0 0 1 5.828 1h8.239A.97.97 0 0 1 15 2M6 1v4a1 1 0 0 1-1 1H1m13.14.772 2.745 2.746M18.1 5.612a2.086 2.086 0 0 1 0 2.953l-6.65 6.646-3.693.739.739-3.692 6.646-6.646a2.087 2.087 0 0 1 2.958 0Z"/>
								</svg>
							</a>';
			$actionHtml .= '<a href="#" id="orderLocation" onclick="deleteCapacityOrder(' . $capacityOrder->id . ')" class="btn btn-icon btn-sm">
								<svg class="w-4 h-4 text-red-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 20">
									<path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M1 5h16M7 8v8m4-8v8M7 1h4a1 1 0 0 1 1 1v3H6V2a1 1 0 0 1 1-1ZM3 5h12v13a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V5Z"/>
								</svg>
							</a>';
			return $actionHtml;
		})->rawColumns(['action',])
		->make(true);

		return $data;
	}

	public function getSeasonDatatableList($id){
		$seasons = HouseholdLocation::where('capacity_order_id', $id)->orderBy('current_year');

		$query = HouseholdLocation::leftJoin('pasture.ps_capacity_layer_map', function($join) use ($id) {
        $join->on('pasture.ps_capacity_layer_map.pasture_type', '=', 'pasture.ps_capacity_order.id')
             ->where('pasture.ps_capacity_layer_map.capacity_order_id', '=', $id);
		})
		->leftJoin('pasture.ps_capacity_order', 'pasture.ps_capacity_layer_map.pasture_type', '=', 'pasture.ps_capacity_order.id')
		->select('pasture.ps_capacity_layer_map.*', 'pasture.ps_capacity_order.person_id as geom_id');

			$data = DataTables::make($query)
			->editColumn('created_at', function ($item) {
				return @$item->created_at;
			})
			->addColumn('action_show', function ($item) {
				$actionHtml = "";
				if ($item->geom_id !== null) {
					$baseLayer = BaseLayers::selectRaw('ST_AsText(geometry) as geometry')
					->find($item->geom_id);

					$actionHtml .= '<a href="#" id="" onclick="zoomToGeomID(\'' . $baseLayer->id . '\')" class="btn btn-icon btn-sm">
										<svg class="w-4 h-4 text-gray-900" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 14">
											<g stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.1">
												<path d="M10 10a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" />
												<path d="M10 13c4.97 0 9-2.686 9-6s-4.03-6-9-6-9 2.686-9 6 4.03 6 9 6Z" />
											</g>
										</svg>
									</a>';
				} else {
					$actionHtml .= '<a href="#" id="" onclick="editLocation(' . $item->id . ')" class="btn btn-icon btn-sm">
										<svg class="w-4 h-4 text-gray-900" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
											<path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.1" d="M10 5.757v8.486M5.757 10h8.486M19 10a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
										</svg>
									</a>';
				}
				return $actionHtml;
			})
			->addColumn('action_delete', function ($item) {
				$actionHtml = "";

				$actionHtml = "";

				$actionHtml .= '<a href="#"  onclick="deleteSeason(' . $item->id . ')" class="btn btn-icon btn-sm">
								<svg class="w-4 h-4 text-red-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 20">
									<path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M1 5h16M7 8v8m4-8v8M7 1h4a1 1 0 0 1 1 1v3H6V2a1 1 0 0 1 1-1ZM3 5h12v13a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V5Z"/>
								</svg>
							</a>';
				return $actionHtml;
			})
			->rawColumns(['action_show', 'action_delete'])

			->make(true);

		return $data;
	}
}