<?php

namespace App\Repositories\pasture\pastureCapacity\pastureCapacityMap;

use App\Repositories\pasture\pastureCapacity\pastureCapacityMap\PastureCapacityMapRepository;
use App\Repositories\baseLayers\BaseLayersRepository as baseLayersRepo;

//models
use App\Models\pasture\PastureCapacityBiomassValue;
use App\Models\pasture\PastureCapacity;
use App\Models\pasture\CapacityLayerMap;
use App\Models\baseLayers\BaseLayers;

use DataTables;
use DB;
use Illuminate\Support\Facades\Auth;

class EloquentPastureCapacityMapRepository implements PastureCapacityMapRepository
{
	public function __construct(baseLayersRepo $baseLayersRepo)
	{
        $this->baseLayersRepo = $baseLayersRepo;
	}

	public function find($id)
	{
		return PastureCapacityBiomassValue::find($id);
	}

	public function all()
	{
		return PastureCapacityBiomassValue::all();
	}

	public function create($input)
	{
		$result = null;
		
		$pastureCapacityMap = new PastureCapacityBiomassValue();
		$pastureCapacityMap->pasture_capacity_id = $input['pasture_capacity_id'];
		$pastureCapacityMap->value = $input['test_value'];
		// $pastureCapacityMap->value = $input['test_value'] * 100;

		$pastureCapacityMap->created_by = Auth::user()->id;
		$pastureCapacityMap->save();

		$ps = PastureCapacity::find($input['pasture_capacity_id']);
		$ps->biomass_value = $input['test_value'];
		// $ps->biomass_value = $input['test_value'] * 100;
		
		$ps->save();

		return $pastureCapacityMap;
	}

	public function update($id, $input)
	{
		// dd($id, $input);
		$result = null;
		$success = false;
		// dd($id, $input);
		$pastureCapacityMap = PastureCapacityBiomassValue::where('pasture_capacity_id', $id)->first();
		// $pastureCapacityMap->pasture_capacity_id = $input['pasture_capacity_id'];
		$pastureCapacityMap->value = $input['test_value'];
		// $pastureCapacityMap->value = $input['test_value'] * 100;

		$pastureCapacityMap->updated_by = Auth::user()->id;
		$pastureCapacityMap->save();

		$ps = PastureCapacity::find($input['pasture_capacity_id']);
		$ps->biomass_value = $input['test_value'];
		// $ps->biomass_value = $input['test_value'] * 100;

		$ps->save();

		return $pastureCapacityMap;
	}
	

	public function delete($id)
	{
		$status = false;

		$pastureCapacityMap = PastureCapacityBiomassValue::where('pasture_capacity_id', $id);

		$pastureCapacity = PastureCapacityBiomassValue::find($id);
		$geom_id = $pastureCapacity->capacity_order_geom_id;

		$baseLayer = BaseLayers::find($pastureCapacity->capacity_order_geom_id);

		if ($pastureCapacityMap && $pastureCapacity && $baseLayer) {
			$pastureCapacityMap->delete();
			$pastureCapacity->delete();
			if ($pastureCapacityMap && $pastureCapacity) {
				$status = true;
			}
		} else {
			$status = false;
			return $status;
		}
		return $baseLayer->delete();
	}

	// public function calculateBiologiUrgats($id)
	// {
	// 	$values = PastureCapacityBiomassValue::where('pasture_capacity_id', $id)->get();
	// 	$sum = null;
	// 	foreach ($values as $value) {
	// 		$sum += $value->value;
	// 	}

	// 	$result = $sum / 5 * 10;
	// 	if($result) {
	// 		$pastureCapacity = PastureCapacity::find($id);
	// 		$pastureCapacity->biomass_value = $result;
	// 		$pastureCapacity->updated_by = Auth::user()->id;;
	// 		$pastureCapacity->save();
	// 		return $result;
	// 	} else {
	// 		return false;
	// 	}
	// }

	public function getZoneConstantValueByPastureTypeAndZoneType($pasture_type, $zone_type)
	{
		$zone_constant_values = DB::select("select pszpt.harvest_coeff_value, pszpt.uses_percent, pszpt.use_days, pszpt.sheep_unit_crop
		from pasture.ps_set_zone_pasture_type pszpt 
		where pszpt.pasture_type = ? and pszpt.zone_type = ?", [$pasture_type, $zone_type]);

		return $zone_constant_values;
	}

	public function calculateBoditUrgats($id)
	{
		$pastureCapacity = PastureCapacity::find($id);
		$biologi_urgats = $pastureCapacity->biomass_value;
// dd($pastureCapacity);
		if ($biologi_urgats) {
			$capacityLayerMap = CapacityLayerMap::find($pastureCapacity->capacity_layer_map_id);
			$urgamaljliin_busluur_geom = $this->baseLayersRepo->getUrgamljliinBusluurByGeomId($capacityLayerMap->geom_id);
			
			if ($urgamaljliin_busluur_geom['status']) {
				$firstResult = $urgamaljliin_busluur_geom['data'][0];

				$zone_constant_values = $this->getZoneConstantValueByPastureTypeAndZoneType($capacityLayerMap->pasture_type, $firstResult->layer_code_classify_id);
				if ($zone_constant_values) {
					$uses_percent = $zone_constant_values[0]->uses_percent ?? new stdClass();
					$bodit_urgats = $biologi_urgats * $uses_percent / 100;
					if($bodit_urgats) {
						$pastureCapacity->biomass_real_value = $bodit_urgats;
						$pastureCapacity->updated_by = Auth::user()->id;;
						$pastureCapacity->save();
						return $bodit_urgats;
					}
				}
			}
		}
	}

	public function calculateBelcheerDaats($id)
	{
		$pastureCapacity = PastureCapacity::find($id);
		$bodit_urgats = $pastureCapacity->biomass_real_value;
		//maliin too shalgah

		if ($bodit_urgats) {
			$capacityLayerMap = CapacityLayerMap::find($pastureCapacity->capacity_layer_map_id);
			$urgamaljliin_busluur_geom = $this->baseLayersRepo->getUrgamljliinBusluurByGeomId($capacityLayerMap->geom_id);
			
			if ($urgamaljliin_busluur_geom['status']) {
				$firstResult = $urgamaljliin_busluur_geom['data'][0];

				$zone_constant_values = $this->getZoneConstantValueByPastureTypeAndZoneType($capacityLayerMap->pasture_type, $firstResult->layer_code_classify_id);

				if ($zone_constant_values) {
					$use_days = $zone_constant_values[0]->use_days ?? new stdClass();
					$sheep_unit_crop_kg = $zone_constant_values[0]->sheep_unit_crop ?? new stdClass();
					$sheep_unit_crop = $sheep_unit_crop_kg /100; //centner

					$pasture_capacity_per_sheep = $bodit_urgats / ($use_days * $sheep_unit_crop);
					// dd($bodit_urgats, $use_days, $sheep_unit_crop, $pasture_capacity_per_sheep);
					if($pasture_capacity_per_sheep) {
						$pastureCapacity->capacity_sheep_unit = round($pasture_capacity_per_sheep, 3);

						$pastureCapacity->updated_by = Auth::user()->id;;
						$pastureCapacity->save();
						return $pastureCapacity->capacity_sheep_unit;
					}
				}
			}
		}
	}

	public function getDatatableList($id)
	{
		$query = PastureCapacityBiomassValue::query();
		if (!empty($id)) {
			$query->where(function ($subQuery) use ($id) {
				$subQuery->where('capacity_order_id', 'like', '%' . $id . '%');
			});
		}

		$data = DataTables::make($query)
			->editColumn('prof_company_id', function ($pastureCapacity) {
				$profCompany = ProfCompany::find($pastureCapacity->prof_company_id);
				$person = $profCompany->person->name;
				return $person;
			})
			->editColumn('capacity_method_type', function ($pastureCapacity) {
				return @$pastureCapacity->methodType->name;
			})
			->editColumn('created_at', function ($pastureCapacity) {
				return @$pastureCapacity->created_at;
			})
			->addcolumn('value', function ($pastureCapacity) {
				$pcMap = PastureCapacityBiomassValue::where('pasture_capacity_id', $pastureCapacity->id)->first();
				return $pcMap->value;
			})
			->addColumn('action_show', function ($pastureCapacity) {
				$actionHtml = "";
				$actionHtml .= '<a href="#" id="pastureCapacity" onclick="zoomToGeomID(\'' . $pastureCapacity->id . '\')" class="btn btn-icon btn-sm">
								<svg class="w-4 h-4 text-gray-900" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 14">
									<g stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.1">
										<path d="M10 10a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" />
										<path d="M10 13c4.97 0 9-2.686 9-6s-4.03-6-9-6-9 2.686-9 6 4.03 6 9 6Z" />
									</g>
								</svg>
							</a>';
				return $actionHtml;
			})
			->addColumn(
				'action',
				function ($pastureCapacity) {
					$actionHtml = "";
					$actionHtml .= '<a href="#" onclick="edit(' . $pastureCapacity->id . ')" class="btn btn-icon btn-sm">
								<svg class="w-4 h-4 text-green-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
									<path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17v1a.97.97 0 0 1-.933 1H1.933A.97.97 0 0 1 1 18V5.828a2 2 0 0 1 .586-1.414l2.828-2.828A2 2 0 0 1 5.828 1h8.239A.97.97 0 0 1 15 2M6 1v4a1 1 0 0 1-1 1H1m13.14.772 2.745 2.746M18.1 5.612a2.086 2.086 0 0 1 0 2.953l-6.65 6.646-3.693.739.739-3.692 6.646-6.646a2.087 2.087 0 0 1 2.958 0Z"/>
								</svg>
							</a>';
					$actionHtml .= '<a href="#"  onclick="deletePastureCapacity(' . $pastureCapacity->id . ')" class="btn btn-icon btn-sm">
								<svg class="w-4 h-4 text-red-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 20">
									<path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M1 5h16M7 8v8m4-8v8M7 1h4a1 1 0 0 1 1 1v3H6V2a1 1 0 0 1 1-1ZM3 5h12v13a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V5Z"/>
								</svg>
							</a>';
					return $actionHtml;
				}
			)->rawColumns(['action', 'action_show', 'value'])
			->make(true);
		return $data;
	}
}

