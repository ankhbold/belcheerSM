<?php
namespace App\Repositories\baseLayers;

use App\Models\baseLayers\BaseLayers;
use Illuminate\Support\Facades\Auth;
use DataTables;
use DB;

class EloquentBaseLayersRepository implements BaseLayersRepository
{
    public function find($id)
	{
		return BaseLayers::find($id);
	}

	public function all()
	{
		return BaseLayers::all();
	}

	public function create($input)
	{
		$returnStatus = true;
		$returnMessage = 'Амжилттай';
      	$data = null;

		if(!array_key_exists('layer_code_classify_id', $input))
      	{
			$returnMessage = 'layer_code_classify_id байхгүй байна';
        	$returnStatus = false;
		}

		if(!array_key_exists('name', $input))
      	{
			$returnMessage = 'name байхгүй байна';
        	$returnStatus = false;
		}

		if(!array_key_exists('layer_type_id', $input))
      	{
			$returnMessage = 'layer_type_id байхгүй байна';
        	$returnStatus = false;
		}

		if(!array_key_exists('geometry_type', $input))
      	{
			$returnMessage = 'geometry_type байхгүй байна';
        	$returnStatus = false;
		}

		if(!array_key_exists('coords', $input))
      	{
			$returnMessage = 'coords байхгүй байна';
        	$returnStatus = false;
		}

		if($returnStatus)
		{
			$result = null;
			$geom_type = $input['geometry_type'];
			$coords = $input['coords'];

			if($geom_type == 'point')
			{
				// $coords = '96.0547192794977 49.37920461009594';
				$result = \DB::select("SELECT ST_GeomFromText('POINT($coords)') as geom;");
			}
			elseif($geom_type == 'line')
			{
				// $coords = '96.0547192794977 49.37920461009594, 96.88968021699773 48.97702295883769';
				$result = \DB::select("SELECT ST_MakeLine( ST_AddPoint(foo.open_line, ST_StartPoint(foo.open_line))) as geom
										FROM (
										SELECT ST_GeomFromText('LINESTRING($coords)') As open_line) As foo;");
			}
			elseif($geom_type == 'polygon')
			{
				// $coords = '105.744661709 49.980893336, 105.747017706 49.981248606, 105.747728244 49.97958445, 105.745054375 49.979397466, 105.744661709 49.980893336';
				$result = \DB::select("SELECT ST_MakePolygon( ST_AddPoint(foo.open_line, ST_StartPoint(foo.open_line))) as geom
										FROM (
										SELECT ST_GeomFromText('LINESTRING($coords)') As open_line) As foo;");
			}
            elseif($geom_type == 'wkt') {
                $result = \DB::select("SELECT ST_Force3D(ST_GeomFromText('$coords')) As geom;");
            }
			if($result == null && $result['0'] == null)
			{
				$returnMessage = 'Геометр алдаатай';
				$returnStatus = false;
			}

			if($returnStatus)
			{
				$geom = $result['0']->geom;
				$layer_code_classify_id = @$input['layer_code_classify_id'];
				$layer_type_id = @$input['layer_type_id'];
				$name = @$input['name'];

				$baseLayer = new BaseLayers();
				$baseLayer->layer_code_classify_id = $layer_code_classify_id;
				$baseLayer->layer_type_id = $layer_type_id;
				$baseLayer->name = $name;
				// $baseLayer->geometry = 'POINTZ(' . $input['x_coordinate'] . ' ' . $input['y_coordinate'] . ' 0)';
				$baseLayer->geometry = $geom;
				$baseLayer->created_by = Auth::user()->id;
				$baseLayer->save();
				// return $baseLayer;
				$data['baseLayer'] = $baseLayer;
			}
		}
		return response()->json(array('status' => $returnStatus, 'message' => $returnMessage , 'data' => $data));
	}

	public function delete($id)
	{
		$baseLayer = BaseLayers::find($id);
		return $baseLayer->delete();
    }

	public function getDatatableList($searchData)
	{
		$searchValue = $searchData->get('api_search');
		//geometry их хэмжээтэй багана давхар дуудагдаад request-ийн
		//хэмжээ их болоод удаад шиг байхаар нь select бичлээ.
		$query = BaseLayers::query()->select('layer_code_classify_id','layer_type_id','code','name','description','area_m2', 'id');

		if (!empty($searchValue)) {
			$query->where(function ($subQuery) use ($searchValue) {
				$subQuery->where('layer_code_classify_id', 'like', '%' . $searchValue . '%')
					->orWhere('layer_type_id', 'like', '%' . $searchValue . '%')
					->orWhere('code', 'like', '%' . $searchValue . '%')
					->orWhere('name', 'like', '%' . $searchValue . '%')
					->orWhere('description', 'like', '%' . $searchValue . '%')
					->orWhere('area_m2', 'like', '%' . $searchValue . '%');
			});
		}


		$data = DataTables::of($query)

        ->editColumn('layer_code_classify_id', function ($baseLayer) {
			return @$baseLayer->layerClassify->name;
		})

        ->editColumn('layer_type_id', function ($baseLayer) {
			return @$baseLayer->layerType->name;
		})
        ->addColumn('action', function ($baseLayer) {

            $actionHtml = "";

            $actionHtml .= '<a href="#" class="btn btn-icon btn-sm">
                                <span id="rancherCount" class="pr-1 ">' . $baseLayer->rancher_household_count . '</span>
                                <div class="tooltip" onclick="addAttribute(' . $baseLayer->id . ')">
                                    <svg class="w-4 h-5" xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="512" height="512" x="0" y="0" viewBox="0 0 32 32" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><circle cx="16" cy="9" r="8" fill="#69ad1c" opacity="1" data-original="#000000" class=""></circle><path d="M5 31h12.36a8.97 8.97 0 0 1-1.83-12.01 10.047 10.047 0 0 1-6.8-3.13A11.013 11.013 0 0 0 2 26v2a3.009 3.009 0 0 0 3 3z" fill="#69ad1c" opacity="1" data-original="#000000" class=""></path><path d="M16 24a7 7 0 1 0 7-7 7.008 7.008 0 0 0-7 7zm8-2v1h1a1 1 0 0 1 0 2h-1v1a1 1 0 0 1-2 0v-1h-1a1 1 0 0 1 0-2h1v-1a1 1 0 0 1 2 0z" fill="#69ad1c" opacity="1" data-original="#000000" class=""></path></g></svg>
                                    <div class="location_top">
                                        <h3>Өгөгдөл нэмэх</h3>
                                        <i></i>
                                    </div>
                                </div>
                                <div onclick="showAttributeList(event)" data-id="' . $baseLayer->id . '" class="tooltip pl-1">
                                    <svg class="w-4 h-5" xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="512" height="512" x="0" y="0" viewBox="0 0 100 100" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><path d="M18 34.38A10.49 10.49 0 1 0 7.5 23.89 10.5 10.5 0 0 0 18 34.38zm0-16a5.49 5.49 0 1 1-5.49 5.49A5.49 5.49 0 0 1 18 18.4zM84.79 14.82h-45a7.72 7.72 0 0 0-7.71 7.71v2.71A7.72 7.72 0 0 0 39.82 33h45a7.72 7.72 0 0 0 7.71-7.72v-2.75a7.72 7.72 0 0 0-7.74-7.71zm2.71 10.42A2.72 2.72 0 0 1 84.79 28h-45a2.72 2.72 0 0 1-2.71-2.72v-2.75a2.72 2.72 0 0 1 2.71-2.71h45a2.72 2.72 0 0 1 2.71 2.71zM18 60.49A10.49 10.49 0 1 0 7.5 50 10.49 10.49 0 0 0 18 60.49zm0-16A5.49 5.49 0 1 1 12.5 50a5.49 5.49 0 0 1 5.5-5.49zM84.79 40.93h-45a7.72 7.72 0 0 0-7.71 7.72v2.7a7.72 7.72 0 0 0 7.71 7.72h45a7.72 7.72 0 0 0 7.71-7.72v-2.7a7.72 7.72 0 0 0-7.71-7.72zm2.71 10.42a2.72 2.72 0 0 1-2.71 2.72h-45a2.72 2.72 0 0 1-2.71-2.72v-2.7a2.72 2.72 0 0 1 2.71-2.72h45a2.72 2.72 0 0 1 2.71 2.72zM18 86.6A10.49 10.49 0 1 0 7.5 76.11 10.49 10.49 0 0 0 18 86.6zm0-16a5.49 5.49 0 1 1-5.49 5.49A5.49 5.49 0 0 1 18 70.62zM84.79 67h-45a7.72 7.72 0 0 0-7.71 7.72v2.71a7.72 7.72 0 0 0 7.71 7.71h45a7.72 7.72 0 0 0 7.71-7.71v-2.67A7.72 7.72 0 0 0 84.79 67zm2.71 10.47a2.72 2.72 0 0 1-2.71 2.71h-45a2.72 2.72 0 0 1-2.71-2.71v-2.71A2.72 2.72 0 0 1 39.82 72h45a2.72 2.72 0 0 1 2.71 2.72z" fill="#0c509c" opacity="1" data-original="#000000" class=""></path></g></svg>
                                    <div class="location_top">
                                        <h3>Аттрибутын жагсаалт</h3>
                                        <i></i>
                                    </div>
                                </div>
                                <div onclick="zoomToGeomID(' . $baseLayer->id . ')" class="tooltip pl-1">
                                    <svg class="w-4 h-5" xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="512" height="512" x="0" y="0" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><path d="M256 0C150.112 0 64 86.112 64 192c0 133.088 173.312 307.936 180.672 315.328a16.07 16.07 0 0 0 22.656 0C274.688 499.936 448 325.088 448 192 448 86.112 361.888 0 256 0z" style="" fill="#2196f3" data-original="#2196f3" class=""></path><circle cx="256" cy="112" r="48" style="" fill="#fafafa" data-original="#fafafa"></circle><path d="M352 288H160v-48c0-26.496 21.504-48 48-48h96c26.496 0 48 21.504 48 48v48z" style="" fill="#fafafa" data-original="#fafafa"></path></g></svg>
                                    <div class="location_top">
                                        <h3>Байршил харах</h3>
                                        <i></i>
                                    </div>
                                </div>
                            </a>';
            return $actionHtml;
        })->rawColumns(['action',])
		->make(true);

		return $data;
	}

	public function getLayerTypes() {
		$query = @DB::select("SELECT DISTINCT ON (pl.layer_type_id) pl.layer_type_id, 	lt.name
		FROM pasture.ps_base_layers pl
		JOIN codelists.cl_layer_type lt ON pl.layer_type_id = lt.id");

		return $query;
	}

	public function getLayerCodeClassify($layer_type_id) {
		if ($layer_type_id == 0) {
			$query = @DB::select("SELECT DISTINCT ON (pl.layer_code_classify_id) pl.layer_code_classify_id, cc.name
			FROM pasture.ps_base_layers pl
			JOIN codelists.cl_layer_code_classify cc ON pl.layer_code_classify_id = cc.id");
			return $query;
		}
		$query = @DB::select("SELECT DISTINCT ON (pl.layer_code_classify_id) pl.layer_code_classify_id, cc.name
		FROM pasture.ps_base_layers pl
		JOIN codelists.cl_layer_code_classify cc ON pl.layer_code_classify_id = cc.id
		WHERE cc.layer_type_id = $layer_type_id");

		return $query;
	}
	public function getStatByAimag() {

		$query = DB::select('select pbl.id, pbl.name from pasture.ps_base_layers pbl where layer_type_id = 2 order by pbl.name');

		return $query;
	}
	public function getStatBySum($id) {
		$query = DB::select('SELECT
		pbl1.id, pbl1.name
			FROM
				pasture.ps_base_layers pbl1
			JOIN
				(
					SELECT
						pbl.id,
						pbl.geometry
					FROM
						pasture.ps_base_layers pbl
					WHERE
						pbl.layer_type_id = 2 AND pbl.id = ' . $id . '
				) aa
			ON
				ST_Within(ST_PointOnSurface(pbl1.geometry), aa.geometry)
			WHERE
				pbl1.layer_type_id = 3 order by pbl1.name');

		return $query;
	}
	public function getGeometryById($id)
    {
        
		$query = DB::select("select pbl.id, pbl.name, pbl.layer_type_id, st_asgeojson(pbl.geometry) geometry from pasture.ps_base_layers pbl where id = $id");
		// try {
        //     $waterLand = DB::table('pasture.ps_base_layers')
        //         ->selectRaw('ST_AsGeoJSON(geometry) AS st_asgeojson')
        //         ->where('id', $id)
        //         ->where('is_active', true)
        //         ->first();

        //     if ($waterLand) {
        //         $geometry = json_decode($waterLand->st_asgeojson);
        //         $geometryType = isset($geometry->type) ? $geometry->type : null;
        //         $coordinates = isset($geometry->coordinates) ? $geometry->coordinates : null;

        //         return response()->json(['type' => $geometryType, 'coordinates' => $coordinates]);
        //     } else {
        //         return response()->json(['error' => 'Geometry not found'], 404);
        //     }
        // } catch (\Exception $e) {
        //     return response()->json(['error' => 'An error occurred'], 500);
        // }
		return $query;
    }

	public function getUrgamljliinBusluurByGeomId($geom_id)
	{
		$returnStatus = false;
		$returnMessage = 'Амжилттай';
      	$data = null;
		if (isset($geom_id) && $geom_id !== null) {
			$geom = BaseLayers::selectRaw('ST_X(geometry::geometry) as x, ST_Y(geometry::geometry) as y')->find($geom_id);
			$x = $geom->x;
			$y = $geom->y;


			$urgamaljliin_busluur_geom = DB::select("select pbl.id, pbl.layer_code_classify_id, pbl.name, pbl.geometry from pasture.ps_base_layers pbl
        	where pbl.layer_type_id = 6 and public.ST_within(st_setsrid(st_makepoint($x, $y), 4326), st_setsrid(pbl.geometry, 4326))");
			if (!empty($urgamaljliin_busluur_geom)) {
				$data = $urgamaljliin_busluur_geom;
				$returnStatus = true;
			} else {
				$returnMessage = 'Ургамалжлын бүслүүр олдсонгүй.';
				return response()->json(array('status' => $returnStatus, 'message' => $returnMessage , 'data' => $urgamaljliin_busluur_geom));
			}
		} else {
			$returnMessage = 'geom_id байхгүй байна.';
		}

		$data = ['status' => $returnStatus, 'message' => $returnMessage, 'data' => $data];
		return $data;
	}

	public function getAuNamesFromPoint($geom_id)
	{
		return DB::select("SELECT aimag.name as aimag, sum.name as sum, bag.name as bag
		FROM pasture.ps_base_layers main
		JOIN pasture.ps_base_layers aimag ON ST_Contains(ST_SetSRID(aimag.geometry, 4326), ST_SetSRID(main.geometry, 4326))
		JOIN pasture.ps_base_layers sum ON ST_Contains(ST_SetSRID(sum.geometry, 4326), ST_SetSRID(main.geometry, 4326))
		JOIN pasture.ps_base_layers bag ON ST_Contains(ST_SetSRID(bag.geometry, 4326), ST_SetSRID(main.geometry, 4326))
		WHERE main.id = $geom_id AND aimag.layer_type_id = 2 and sum.layer_type_id = 3 and bag.layer_type_id = 4
		GROUP BY aimag.name, sum.name, bag.name;");
	}
	
	public function getGeometryJSONById($id)
    {
        $query = DB::select("select *, st_asgeojson(pbl.geometry) geom_json from main.ps_base_layers pbl where id = $id");
        return $query;
    }

}
