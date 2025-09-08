<?php
namespace App\Repositories\pasture;

use App\Models\baseLayers\BaseLayers;
use App\Repositories\pasture\CapacityLayerMapRepository;
use App\Models\pasture\CapacityLayerMap as CapacityLayerMap;
use DataTables;
use DateTime;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Repositories\pasture\capacityOrderPersonGroup\CapacityOrderPersonGroupRepository as capOrderPersonGroupRepo;

class EloquentCapacityLayerMapRepository implements CapacityLayerMapRepository
{
    public function __construct(capOrderPersonGroupRepo $capOrderPersonGroupRepo)
    {
        $this->capOrderPersonGroupRepo = $capOrderPersonGroupRepo;
    }

    public function find($id)
	{
		return CapacityLayerMap::find($id);
	}

	public function all()
	{
		return CapacityLayerMap::all();
	}

    public function create($input)
    {
        $capacityLayerMap = new CapacityLayerMap();
        $capacityLayerMap->use_start_date = @$input['start_date'];
        $capacityLayerMap->use_end_date = @$input['end_date'];
        $capacityLayerMap->description = @$input['description'];
        $capacityLayerMap->pasture_type = @$input['pasture_type'];
        $capacityLayerMap->capacity_order_id = @$input['capacity_order_id'];

        $startDateTime = new DateTime($capacityLayerMap->use_start_date);
        $endDateTime = new DateTime($capacityLayerMap->use_end_date);

        $interval = $startDateTime->diff($endDateTime);

        $numberOfDays = $interval->days;

        $capacityLayerMap->day_count = $numberOfDays;
        $capacityLayerMap->created_by = Auth::user()->id;
        $capacityLayerMap->save();

        return $capacityLayerMap;
    }
    public function update($id, $input)
    {
        $capacityLayerMap = CapacityLayerMap::find($id);
        $capacityLayerMap->use_start_date = @$input['use_start_date'];
        $capacityLayerMap->use_end_date = @$input['use_end_date'];
        $capacityLayerMap->description = @$input['description'];
        $capacityLayerMap->day_count = @$input['day_count'];
        $capacityLayerMap->pasture_type = @$input['pasture_type'];
        $capacityLayerMap->save();

        return $capacityLayerMap;
    }

    public function addLocationPoint($input)
    {

        $capacityLayerMap = CapacityLayerMap::find($input['id']);
        // $capacityLayerMap->capacity_order_id = $order_id;
        // $capacityLayerMap->use_start_date = $foundCapacityLayerMap->use_start_date;
        // $capacityLayerMap->use_end_date = $foundCapacityLayerMap->use_end_date;
        $capacityLayerMap->geom_id = $input['geom_id'];
        $capacityLayerMap->save();

        return $capacityLayerMap;
    }

    public function delete($id)
	{
		$capacityLayerMap = CapacityLayerMap::find($id);
		return $capacityLayerMap->delete();
    }

	public function getDatatableList($searchData, $capacityOrderId)
	{
    	$searchValue = $searchData->get('capacityLayerMap_search');

        $query = DB::select("SELECT t.id,
                                t.capacity_order_id,
                                t.geom_id,
                                t.use_start_date,
                                t.use_end_date,
                                cc.name as pasture_type,
                                t.pasture_type as pasture_type_id,
                                t.description,
                                t.day_count,
                                bl.geometry,
                                (SELECT COUNT(pcopg.order_layer_map_id)
                                    FROM pasture.ps_capacity_order_person_group pcopg 
                                    WHERE pcopg.order_layer_map_id = t.id) as rancher_household_count
                            FROM pasture.ps_capacity_layer_map t
                            LEFT JOIN pasture.ps_base_layers bl on t.geom_id = bl.id
                            LEFT JOIN codelists.cl_codelists cc on t.pasture_type = cc.id
                            WHERE t.capacity_order_id = @$capacityOrderId
                        ");
		if (!empty($searchValue)) {
			$query->where(function ($subQuery) use ($searchValue) {
				$subQuery->where('use_start_date', 'like', '%' . $searchValue . '%')
                    ->orWhere('use_end_date', 'like', '%' . $searchValue . '%')
                    ->orWhere('day_count', 'like', '%' . $searchValue . '%')
                    ->orWhere('pasture_type', 'like', '%' . $searchValue . '%')
                    ->orWhere('description', 'like', '%' . $searchValue . '%');
			});
		}

		$data = DataTables::of($query)
		->editColumn('created_at', function ($capacityLayerMap) {
			return @$capacityLayerMap->created_at;
		})
       
        ->addColumn('action_show', function ($item) {
            $actionHtml = "";
            if ($item->geom_id !== null) {
                $baseLayer = BaseLayers::selectRaw('ST_AsText(geometry) as geometry')
                    ->find($item->geom_id);
                $actionHtml .= '<a href="#" onclick="zoomToGeomID(\'' . $item->geom_id . '\')" class="btn btn-icon btn-sm">
										<svg class="w-4 h-4 text-gray-900" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 14">
											<g stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.1">
												<path d="M10 10a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" />
												<path d="M10 13c4.97 0 9-2.686 9-6s-4.03-6-9-6-9 2.686-9 6 4.03 6 9 6Z" />
											</g>
										</svg>
									</a>';
            } else {
                $actionHtml .= '<a href="#" id="orderLocation" onclick="addLocation(' . $item->id . ')" class="btn btn-icon btn-sm">
										<svg class="w-4 h-4 text-gray-900" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
											<path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.1" d="M10 5.757v8.486M5.757 10h8.486M19 10a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
										</svg>
									</a>';
            }
            return $actionHtml;
        })
		->addColumn('rancher_household', function ($capacityLayerMap) {
			$actionHtml = "";

			$actionHtml .= '<a href="#" class="btn btn-icon btn-sm">
                                <span id="rancherCount" class="pr-1 text-lg">' . $capacityLayerMap->rancher_household_count . '</span>
                                <div class="tooltip" onclick="addRancherHousehold(\'' . $capacityLayerMap->id . '\', \'' . $capacityLayerMap->pasture_type_id .'\')">
                                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="512" height="512" x="0" y="0" viewBox="0 0 32 32" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><circle cx="16" cy="9" r="8" fill="#69ad1c" opacity="1" data-original="#000000" class=""></circle><path d="M5 31h12.36a8.97 8.97 0 0 1-1.83-12.01 10.047 10.047 0 0 1-6.8-3.13A11.013 11.013 0 0 0 2 26v2a3.009 3.009 0 0 0 3 3z" fill="#69ad1c" opacity="1" data-original="#000000" class=""></path><path d="M16 24a7 7 0 1 0 7-7 7.008 7.008 0 0 0-7 7zm8-2v1h1a1 1 0 0 1 0 2h-1v1a1 1 0 0 1-2 0v-1h-1a1 1 0 0 1 0-2h1v-1a1 1 0 0 1 2 0z" fill="#69ad1c" opacity="1" data-original="#000000" class=""></path></g></svg>                            
                                    <div class="location_top">
                                        <h3>Малчин өрх нэмэх</h3>
                                        <i></i>
                                    </div>
                                </div>
                                
                                
                            </a>';             
			return $actionHtml;
		})
        ->addColumn('rancher_list', function ($capacityLayerMap) {
            $actionHtml = "";

			$actionHtml .= '<a href="#" class="btn btn-icon btn-sm">
            <div onclick="showRancherList(event)" data-id="' . $capacityLayerMap->id . '" class="tooltip pl-1">
                                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="512" height="512" x="0" y="0" viewBox="0 0 100 100" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><path d="M18 34.38A10.49 10.49 0 1 0 7.5 23.89 10.5 10.5 0 0 0 18 34.38zm0-16a5.49 5.49 0 1 1-5.49 5.49A5.49 5.49 0 0 1 18 18.4zM84.79 14.82h-45a7.72 7.72 0 0 0-7.71 7.71v2.71A7.72 7.72 0 0 0 39.82 33h45a7.72 7.72 0 0 0 7.71-7.72v-2.75a7.72 7.72 0 0 0-7.74-7.71zm2.71 10.42A2.72 2.72 0 0 1 84.79 28h-45a2.72 2.72 0 0 1-2.71-2.72v-2.75a2.72 2.72 0 0 1 2.71-2.71h45a2.72 2.72 0 0 1 2.71 2.71zM18 60.49A10.49 10.49 0 1 0 7.5 50 10.49 10.49 0 0 0 18 60.49zm0-16A5.49 5.49 0 1 1 12.5 50a5.49 5.49 0 0 1 5.5-5.49zM84.79 40.93h-45a7.72 7.72 0 0 0-7.71 7.72v2.7a7.72 7.72 0 0 0 7.71 7.72h45a7.72 7.72 0 0 0 7.71-7.72v-2.7a7.72 7.72 0 0 0-7.71-7.72zm2.71 10.42a2.72 2.72 0 0 1-2.71 2.72h-45a2.72 2.72 0 0 1-2.71-2.72v-2.7a2.72 2.72 0 0 1 2.71-2.72h45a2.72 2.72 0 0 1 2.71 2.72zM18 86.6A10.49 10.49 0 1 0 7.5 76.11 10.49 10.49 0 0 0 18 86.6zm0-16a5.49 5.49 0 1 1-5.49 5.49A5.49 5.49 0 0 1 18 70.62zM84.79 67h-45a7.72 7.72 0 0 0-7.71 7.72v2.71a7.72 7.72 0 0 0 7.71 7.71h45a7.72 7.72 0 0 0 7.71-7.71v-2.67A7.72 7.72 0 0 0 84.79 67zm2.71 10.47a2.72 2.72 0 0 1-2.71 2.71h-45a2.72 2.72 0 0 1-2.71-2.71v-2.71A2.72 2.72 0 0 1 39.82 72h45a2.72 2.72 0 0 1 2.71 2.72z" fill="#0c509c" opacity="1" data-original="#000000" class=""></path></g></svg>
                                    <div class="location_top">
                                        <h3>Малчин өрхийн жагсаалт</h3>
                                        <i></i>
                                    </div>
                                </div>
                            </a>';             
			return $actionHtml;
        })
        ->addColumn('rancher_location', function ($capacityLayerMap) {
            $actionHtml = "";

			$actionHtml .= '<a href="#" class="btn btn-icon btn-sm">
            <div onclick="showRancherLocation(\'' . $capacityLayerMap->id . '\', \'' . $capacityLayerMap->pasture_type_id .'\')" class="tooltip pl-1">
                                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="512" height="512" x="0" y="0" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><path d="M256 0C150.112 0 64 86.112 64 192c0 133.088 173.312 307.936 180.672 315.328a16.07 16.07 0 0 0 22.656 0C274.688 499.936 448 325.088 448 192 448 86.112 361.888 0 256 0z" style="" fill="#2196f3" data-original="#2196f3" class=""></path><circle cx="256" cy="112" r="48" style="" fill="#fafafa" data-original="#fafafa"></circle><path d="M352 288H160v-48c0-26.496 21.504-48 48-48h96c26.496 0 48 21.504 48 48v48z" style="" fill="#fafafa" data-original="#fafafa"></path></g></svg>
                                    <div class="location_top">
                                        <h3>Малчин өрхийн байршил харах</h3>
                                        <i></i>
                                    </div>
                                </div>
                            </a>';             
			return $actionHtml;
        })
        ->addcolumn('capacity_calculate', function ($item){
            $actionHtml = "";
            if ($item->geom_id !== null) {
                $actionHtml .= '<a href="#" onclick="calculateOrder(' . $item->id . ', ' . $item->geom_id . ')" class="btn btn-icon btn-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="20" height="20" x="0" y="0" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g>
                            <path d="M45 241h151c24.814 0 45-20.186 45-45V45c0-24.814-20.186-45-45-45H45C20.186 0 0 20.186 0 45v151c0 24.814 20.186 45 45 45zm31-135h30V76c0-8.291 6.709-15 15-15s15 6.709 15 15v30h30c8.291 0 15 6.709 15 15s-6.709 15-15 15h-30v30c0 8.291-6.709 15-15 15s-15-6.709-15-15v-30H76c-8.291 0-15-6.709-15-15s6.709-15 15-15zM467 0H316c-24.814 0-45 20.186-45 45v151c0 24.814 20.186 45 45 45h151c24.814 0 45-20.186 45-45V45c0-24.814-20.186-45-45-45zm-30 136h-91c-8.291 0-15-6.709-15-15s6.709-15 15-15h91c8.291 0 15 6.709 15 15s-6.709 15-15 15zM467 271H316c-24.814 0-45 20.186-45 45v151c0 24.814 20.186 45 45 45h151c24.814 0 45-20.186 45-45V316c0-24.814-20.186-45-45-45zm-30 165h-91c-8.291 0-15-6.709-15-15s6.709-15 15-15h91c8.291 0 15 6.709 15 15s-6.709 15-15 15zm0-60h-91c-8.291 0-15-6.709-15-15s6.709-15 15-15h91c8.291 0 15 6.709 15 15s-6.709 15-15 15zM241 467V316c0-24.814-20.186-45-45-45H45c-24.814 0-45 20.186-45 45v151c0 24.814 20.186 45 45 45h151c24.814 0 45-20.186 45-45zm-77.578-54.789c5.859 5.859 5.859 15.352 0 21.211s-15.352 5.859-21.211 0L121 412.211l-21.211 21.211c-5.859 5.859-15.352 5.859-21.211 0s-5.859-15.352 0-21.211L99.789 391l-21.211-21.211c-5.859-5.859-5.859-15.352 0-21.211s15.352-5.859 21.211 0L121 369.789l21.211-21.211c5.859-5.859 15.352-5.859 21.211 0s5.859 15.352 0 21.211L142.211 391z" fill="#32a0e5" opacity="1" data-original="#000000" class=""></path></g>
                            </svg>
                        </a>';

            } else {
                // dd($item);
                $first_rancher_geom_id = $this->getRancherLocationsOfCapacityLayerMap($item->id, $item->pasture_type_id, 2024);
                if($first_rancher_geom_id) {
                    $actionHtml .= '<a href="#" onclick="calculateOrder(' . $item->id . ', ' . $first_rancher_geom_id[0]->layer_geom_id . ')" class="btn btn-icon btn-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="20" height="20" x="0" y="0" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g>
                    <path d="M45 241h151c24.814 0 45-20.186 45-45V45c0-24.814-20.186-45-45-45H45C20.186 0 0 20.186 0 45v151c0 24.814 20.186 45 45 45zm31-135h30V76c0-8.291 6.709-15 15-15s15 6.709 15 15v30h30c8.291 0 15 6.709 15 15s-6.709 15-15 15h-30v30c0 8.291-6.709 15-15 15s-15-6.709-15-15v-30H76c-8.291 0-15-6.709-15-15s6.709-15 15-15zM467 0H316c-24.814 0-45 20.186-45 45v151c0 24.814 20.186 45 45 45h151c24.814 0 45-20.186 45-45V45c0-24.814-20.186-45-45-45zm-30 136h-91c-8.291 0-15-6.709-15-15s6.709-15 15-15h91c8.291 0 15 6.709 15 15s-6.709 15-15 15zM467 271H316c-24.814 0-45 20.186-45 45v151c0 24.814 20.186 45 45 45h151c24.814 0 45-20.186 45-45V316c0-24.814-20.186-45-45-45zm-30 165h-91c-8.291 0-15-6.709-15-15s6.709-15 15-15h91c8.291 0 15 6.709 15 15s-6.709 15-15 15zm0-60h-91c-8.291 0-15-6.709-15-15s6.709-15 15-15h91c8.291 0 15 6.709 15 15s-6.709 15-15 15zM241 467V316c0-24.814-20.186-45-45-45H45c-24.814 0-45 20.186-45 45v151c0 24.814 20.186 45 45 45h151c24.814 0 45-20.186 45-45zm-77.578-54.789c5.859 5.859 5.859 15.352 0 21.211s-15.352 5.859-21.211 0L121 412.211l-21.211 21.211c-5.859 5.859-15.352 5.859-21.211 0s-5.859-15.352 0-21.211L99.789 391l-21.211-21.211c-5.859-5.859-5.859-15.352 0-21.211s15.352-5.859 21.211 0L121 369.789l21.211-21.211c5.859-5.859 15.352-5.859 21.211 0s5.859 15.352 0 21.211L142.211 391z" fill="#32a0e5" opacity="1" data-original="#000000" class=""></path></g>
                    </svg>
                </a>';
                }
                
            }
            return $actionHtml;
        })
        ->addcolumn('action', function ($item){
            $actionHtml = "";

			$actionHtml .= '<a href="#" id="orderLocation" onclick="deleteCapacityLayerMap(' . $item->id . ')" class="btn btn-icon btn-sm">
								<svg class="w-4 h-4 text-red-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 20">
									<path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M1 5h16M7 8v8m4-8v8M7 1h4a1 1 0 0 1 1 1v3H6V2a1 1 0 0 1 1-1ZM3 5h12v13a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V5Z"/>
								</svg>
							</a>';
			return $actionHtml;
        })->rawColumns(['rancher_household','action_show', 'capacity_calculate', 'rancher_location', 'rancher_list', 'action'])
		->make(true);

		return $data;
	}

    public function getOrderTotalLivestockCount($id)
    {
        return DB::select("SELECT pgpl.live_stock_type, SUM(pgpl.current_value) as total_livestock
        FROM pasture.ps_capacity_layer_map pclm
        LEFT JOIN pasture.ps_capacity_order_person_group pcopg ON pclm.id = pcopg.order_layer_map_id
        LEFT JOIN pasture.ps_person_group_livestock pgpl ON pcopg.person_group_id = pgpl.person_group_id
        WHERE pclm.id = $id AND pgpl.live_stock_type IS NOT NULL
        GROUP BY pgpl.live_stock_type");
    }

    public function getRancherLocationsOfCapacityLayerMap($layer_map_id, $pasture_type, $year) 
    {
        return DB::select("select ppgl.layer_geom_id 
                        from pasture.ps_capacity_order_person_group pcopg 
                        join pasture.ps_person_group_location ppgl on pcopg.person_group_id = ppgl.person_group_id 
                        where pcopg.order_layer_map_id = $layer_map_id and ppgl.pasture_type = $pasture_type and ppgl.current_year = 2025
                        ");
    }

    public function getPastureMapNameByGeomId($geom_id) 
    {
        return DB::select("select pasture_map.name, clcc.index
        from pasture.ps_base_layers point
        join pasture.ps_base_layers pasture_map on ST_Contains(ST_SetSRID(pasture_map.geometry, 4326), ST_SetSRID(point.geometry, 4326))
        join codelists.cl_layer_code_classify clcc on pasture_map.layer_code_classify_id = clcc.id
        where point.id = $geom_id and pasture_map.layer_type_id = 7
        group by pasture_map.name, clcc.index");
    }
}
