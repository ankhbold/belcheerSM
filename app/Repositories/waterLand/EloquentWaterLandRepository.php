<?php

namespace App\Repositories\waterLand;

use App\Repositories\waterLand\WaterLandRepository;
use App\Models\systemSettings\Codelist;
use App\Models\baseLayers\BaseLayers;
use Illuminate\Http\Request;
use DataTables;
use DB;
class EloquentWaterLandRepository implements WaterLandRepository
{
	public function find($id)
	{
		$id = (int) $id;

		return BaseLayers::find($id);
	}

	public function all()
	{
		return BaseLayers::all();
	}
	public function searchWaterLand($searchQuery)
    {
        $query = BaseLayers::query();

        if ($searchQuery) {
            $query->where('name', 'LIKE', "%{$searchQuery}%");
        } else {
            $query->whereNull('parent_id');
        }

        return $query;
    }
	private function getDimensionForGeometryType($geometryType) {
        $dimensions = [
            'POINT' => 2,
            'LINESTRING' => 2,
            'POLYGON' => 2,
        ];

        return $dimensions[$geometryType] ?? 2;
    }
	public function create($input)
	{
		$geometryType = isset($input['geo_type']) ? $input['geo_type'] : [];
		if (empty($geometryType)) {
			throw new \Exception('Geometry types are not provided.');
		}

		$layerTypeId = 135;
		$waterLand = new BaseLayers;
		$waterLand->name = @$input['water_land_name'];

		
			$geometryType = strtoupper($geometryType);
			$coordinates = preg_split('/[;, ]+/', $input['coordinates']);
			switch ($geometryType) {
				case '702':
					if (count($coordinates) === 2) {
						$waterLand->geometry = 'MULTIPOINT Z (' . implode(' ', $coordinates) . ' 0)';
					} else {
						throw new \Exception('Invalid input for POINT. Exactly one pair of coordinates must be provided.');
					}
					break;

				case '703':
					if (!is_string($input['coordinates'])) {
						throw new \Exception('$coordinates must be a string for LINESTRING.');
					}
					$points = explode(',', $input['coordinates']);
					$formattedPoints = array_map(function ($point) {
						$coords = array_map('floatval', explode(' ', trim($point)));
						$coords[] = 0;
						return implode(' ', $coords);
					}, $points);
					$formattedLineString = implode(', ', $formattedPoints);
					$waterLand->geometry = "MULTILINESTRING Z((" . $formattedLineString . "))";
					break;
				case '701':
					$rings = explode(';', $input['coordinates']);
					$formattedRings = array_map(function ($ring) {
						$points = explode(',', $ring);
						$formattedPoints = array_map(function ($point) {
							$coords = array_map('floatval', explode(' ', trim($point)));
							$coords[] = 0;
							return implode(' ', $coords);
						}, $points);
						return '(' . implode(', ', $formattedPoints) . ')';
					}, $rings);
					$waterLand->geometry = "POLYGON Z(" . implode(', ', $formattedRings) . ")";
					break;

				default:
					throw new \Exception('Invalid geometry type: ' . $geometryType);
			}
		

		$waterLand->description = @$input['description'];
		$waterLand->is_active = true;
		$waterLand->layer_type_id = $layerTypeId;
		$waterLand->save();

		return $waterLand;
	}
	public function geoType(){

		$geo_type = Codelist::where('parent_id', 7)->get();
		return $geo_type;
	}

	public function update(Request $request, $id)
	{
		$waterLand = BaseLayers::find($id);
		$layerTypeId = 135;
		$data = $request->only([
			'water_land_name',
			'description',
			'geo_type',
			'coordinates',
		]);
		$waterLand->name = @$data['water_land_name'];
		$waterLand->description = @$data['description'];
		$waterLand->is_active = true;
		$waterLand->layer_type_id = $layerTypeId;
			$geometryType = strtoupper($data['geo_type']);
			$coordinates = preg_split('/[;, ]+/', $data['coordinates']);

			switch ($geometryType) {
				case '702':
					if (count($coordinates) === 2) {
						$waterLand->geometry = 'MULTIPOINT Z (' . implode(' ', $coordinates) . ' 0)';
					} else {
						throw new \Exception('Invalid input for POINT. Exactly one pair of coordinates must be provided.');
					}
					break;

				case '703':
					if (!is_string($data['coordinates'])) {
						throw new \Exception('$coordinates must be a string for LINESTRING.');
					}

					$points = explode(',', $data['coordinates']);

					$formattedPoints = array_map(function ($point) {
						$coords = array_map('floatval', explode(' ', trim($point)));
						$coords[] = 0;
						return implode(' ', $coords);
					}, $points);

					$formattedLineString = implode(', ', $formattedPoints);
					$waterLand->geometry = "MULTILINESTRING Z((" . $formattedLineString . "))";
					break;

				case '701':
					$rings = explode(';', $data['coordinates']);

					$formattedRings = array_map(function ($ring) {
						$points = explode(',', $ring);

						$formattedPoints = array_map(function ($point) {
							$coords = array_map('floatval', explode(' ', trim($point)));
							$coords[] = 0;
							return implode(' ', $coords);
						}, $points);

						return '(' . implode(', ', $formattedPoints) . ')';
					}, $rings);

					$waterLand->geometry = "POLYGON Z(" . implode(', ', $formattedRings) . ")";
					break;

				default:
					throw new \Exception('Invalid geometry type: ' . $geometryType);
			}

		$waterLand->save();


		return true;
	}
	
	public function getDatatableList($searchData)
	{
		$waterLand = BaseLayers::where('layer_type_id', '135');
		$qry = $waterLand;

		$data = Datatables::make($qry)
			->filter(function ($qry) use ($searchData) {
				if (@$searchData->get('search_group_name') && $searchData->get('search_group_name') != null) {
					$qry->whereRaw('LOWER(ps_base_layers.name) like ?', array('%' . mb_strtolower($searchData->get('search_group_name')) . '%'));
				}
			})
			->filter(function ($qry) use ($searchData) {
				if (@$searchData->get('water_land_type') && $searchData->get('water_land_type') != null) {
					$qry->whereRaw('ps_base_layers.geometry_type = ?', $searchData->get('water_land_type'));
				}
			})
			->editColumn('waterLand_data_type', function ($waterLand) {
				return @$waterLand->getType->name;
			})
			->editColumn('geometry', function ($waterLand) {
				$geometry = $waterLand->geometry;

				$wkt = BaseLayers::selectRaw("ST_AsText('{$geometry}') as wkt")->first()->wkt;

				$translatedType = $this->translateGeometryType($wkt);

				return $translatedType;
			})
			->addColumn('action', function ($waterLand) {
				$actionHtml = "";
				$actionHtml .= '<a href="#" onclick="zoomToGeomID(' . $waterLand->id . ')" class="btn btn-icon btn-sm">
									<svg class="w-4 h-4 text-gray-900" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 14">
										<g stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.1">
											<path d="M10 10a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" />
											<path d="M10 13c4.97 0 9-2.686 9-6s-4.03-6-9-6-9 2.686-9 6 4.03 6 9 6Z" />
										</g>
									</svg>
								</a>';
				$actionHtml .= '<a href="#" onclick="editWaterLand(' . $waterLand->id . ')" class="btn btn-icon btn-sm">
									<svg class="w-4 h-4 text-green-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
										<path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17v1a.97.97 0 0 1-.933 1H1.933A.97.97 0 0 1 1 18V5.828a2 2 0 0 1 .586-1.414l2.828-2.828A2 2 0 0 1 5.828 1h8.239A.97.97 0 0 1 15 2M6 1v4a1 1 0 0 1-1 1H1m13.14.772 2.745 2.746M18.1 5.612a2.086 2.086 0 0 1 0 2.953l-6.65 6.646-3.693.739.739-3.692 6.646-6.646a2.087 2.087 0 0 1 2.958 0Z"/>
									</svg>
								</a>';
				$actionHtml .= '<a href="#" onclick="deleteWaterLands(' . $waterLand->id . ')" class="btn btn-icon btn-sm">
									<svg class="w-4 h-4 text-red-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 20">
										<path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M1 5h16M7 8v8m4-8v8M7 1h4a1 1 0 0 1 1 1v3H6V2a1 1 0 0 1 1-1ZM3 5h12v13a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V5Z"/>
									</svg>
								</a>';
				return $actionHtml;
			})
			->rawColumns(['action',])
			->make(true);
		return $data;
	}

	private function translateGeometryType($wkt)
	{
		$translations = [
			'MULTILINESTRING Z' => 'Шугам',
			'MULTIPOINT Z' => 'Цэг',
			'POLYGON Z' => 'Полигон',
		];
		foreach ($translations as $key => $translation) {
			if (strpos($wkt, $key) !== false) {
				$wktWithoutCoordinates = preg_replace('/\b[-+]?[0-9]*\.?[0-9]+\s[0-9]*\.?[0-9]+\s[0-9]*\.?[0-9]+\b/', '', $wkt);
				$wktWithoutCoordinates = str_replace(['(', ')', '.', ',', "'", '’'], '', $wktWithoutCoordinates);
				$translatedWkt = str_replace($key, $translation, $wktWithoutCoordinates);
				return $translatedWkt;
			}
		}
		return $wkt;
	}
	public function delete($id)
	{
		try {
			$waterLand = BaseLayers::find($id);

			if (!$waterLand) {
				return response()->json(['message' => 'WaterLand not found.'], 404);
			}

			$waterLand->delete();

			return response()->json(['message' => 'WaterLand deleted successfully.']);
		} catch (\Exception $e) {
			return response()->json(['message' => 'Error deleting WaterLand.', 'error' => $e->getMessage()], 500);
		}
	}
	
}
