<?php

namespace App\Repositories\pasture\pastureCapacity;

use App\Models\baseLayers\BaseLayers;
use App\Models\pasture\PastureCapacity;
use App\Models\pasture\PastureCapacityBiomassValue;
use App\Models\profCompany\ProfCompany;
use App\Models\pasture\CapacityLayerMap;


use App\Repositories\pasture\pastureCapacity\PastureCapacityRepository;
use App\Repositories\pasture\pastureCapacity\pastureCapacityMap\PastureCapacityMapRepository;
use App\Repositories\baseLayers\BaseLayersRepository as baseLayersRepo;
use App\Repositories\pasture\CapacityLayerMapRepository as capacityLayerMapRepo;



use DataTables;
use DB;
use Illuminate\Support\Facades\Auth;
use Config;


class EloquentPastureCapacityRepository implements PastureCapacityRepository
{
	public function __construct(baseLayersRepo $baseLayersRepo, PastureCapacityMapRepository $ps_map_repo, capacityLayerMapRepo $capacityLayerMapRepo)
	{
		$this->baseLayersRepo = $baseLayersRepo;
		$this->ps_map_repo = $ps_map_repo;
		$this->capacityLayerMapRepo = $capacityLayerMapRepo;
	}

	public function find($id)
	{
		return PastureCapacity::find($id);
	}

	public function all()
	{
		return PastureCapacity::all();
	}

	public function create($input)
	{
		$user_id = Auth::user()->id;
		$profCompanyIdResult = DB::select("select bpc.id
		from system_main.sm_user su 
		left join base.bs_prof_company bpc on bpc.director_person_id = su.person_id 
		where su.id = ?", [$user_id]);

		$profCompanyId = $profCompanyIdResult[0]->id ?? null;

		$pastureCapacity = new PastureCapacity();
		$pastureCapacity->area = @$input['area'];
		$pastureCapacity->capacity_order_geom_id = @$input['capacity_order_geom_id'];
		$pastureCapacity->monitoring_date = @$input['monitoring_date'];
		$pastureCapacity->capacity_method_type = @$input['method_type'];
		$pastureCapacity->capacity_layer_map_id = @$input['layer_map_id'];
		$pastureCapacity->prof_company_id = $profCompanyId;
		$pastureCapacity->created_by = $user_id;
		$pastureCapacity->save();

		return $pastureCapacity;
	}

	public function update($id, $input)
	{
		$user_id = Auth::user()->id;
		$profCompanyIdResult = DB::select("select bpc.id
		from system_main.sm_user su 
		left join base.bs_prof_company bpc on bpc.director_person_id = su.person_id 
		where su.id = ?", [$user_id]);

		$profCompanyId = $profCompanyIdResult[0]->id ?? null;

		$pastureCapacity = PastureCapacity::find($id);
		$pastureCapacity->area = @$input['area'];
		$pastureCapacity->monitoring_date = @$input['monitoring_date'];
		$pastureCapacity->capacity_method_type = @$input['method_type'];
		// $pastureCapacity->capacity_layer_map_id = @$input['layer_map_id'];
		$pastureCapacity->prof_company_id = $profCompanyId;
		$pastureCapacity->updated_by = $user_id;
		$pastureCapacity->save();

		return $pastureCapacity;
	}

	public function delete($id)
	{
		$status = false;

		$pastureCapacityMap = PastureCapacityBiomassValue::where('pasture_capacity_id', $id);

		$pastureCapacity = PastureCapacity::find($id);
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

	public function saveArea($id, $area)
	{
		$pastureCapacity = PastureCapacity::find($id);
		$pastureCapacity->area = $area;
		$pastureCapacity->save();
		return $pastureCapacity;
	}

	public function getSeasonPastureCapacity($id)
	{
		$pastureCapacity = PastureCapacity::find($id);

		$total_livestock = $this->capacityLayerMapRepo->getOrderTotalLivestockCount($pastureCapacity->capacity_layer_map_id);
		$horse = null; //53
		$cattle = null; //54
		$camel = null; //55
		$sheep = null; //56
		$goat = null; //57

		$total = null;

		foreach ($total_livestock as $livestock) {
			switch ($livestock->live_stock_type) {
				case '53':
					$horse = $livestock->total_livestock * 7;
					$total += $horse;
					break;
				case '54':
					$cattle = $livestock->total_livestock * 6;
					$total += $cattle;
					break;
				case '55':
					$camel = $livestock->total_livestock * 5;
					$total += $camel;
					break;
				case '56':
					$sheep = $livestock->total_livestock;
					$total += $sheep;
					break;
				case '57':
					$goat = $livestock->total_livestock * 0.9;
					$total += $goat;
					break;
			}
		}

		$biologi_urgats = $pastureCapacity->biomass_value;

		$capacityLayerMap = CapacityLayerMap::find($pastureCapacity->capacity_layer_map_id);
		$current_season = $capacityLayerMap->pasture_type;
		// dd($current_season);
		$urgamaljliin_busluur_geom = $this->baseLayersRepo->getUrgamljliinBusluurByGeomId($capacityLayerMap->geom_id);

		if ($urgamaljliin_busluur_geom['status']) {
			$firstResult = $urgamaljliin_busluur_geom['data'][0];
			$layerCodeClassifyName = $firstResult->name;
			$data['urgamaljliin_busluur'] = $layerCodeClassifyName;
			// dd($layerCodeClassifyName, $firstResult->layer_code_classify_id);

			//current season's harvest coeff value
			$zone_constant_values = $this->ps_map_repo->getZoneConstantValueByPastureTypeAndZoneType($capacityLayerMap->pasture_type, $firstResult->layer_code_classify_id);
			// dd($zone_constant_values);
			if ($zone_constant_values) {
				$harvest_coeff_value = $zone_constant_values[0]->harvest_coeff_value ?? new stdClass();
				// $summer_ps = $this->calculateSeasonalYields($biologi_urgats, $harvest_coeff_value, $zone_constant_values[0]);

				// $biologiinUrgats = $biologi_urgats * $zone_constant_values[0]->harvest_coeff_value / $harvest_coeff_value;
				$boditUrgats = $pastureCapacity->biomass_real_value;
				$daats = $boditUrgats / ($zone_constant_values[0]->use_days * $zone_constant_values[0]->sheep_unit_crop);
				// dd($boditUrgats, $zone_constant_values[0]->use_days,  $zone_constant_values[0]->sheep_unit_crop);
				$formatted_summer_ps = number_format($daats, 3, '.', '');
				$daatsForArea = number_format((float)$formatted_summer_ps * (float)$pastureCapacity->area, 1, '.', '');



				$sheep_count_per_ha = $total / $pastureCapacity->area;

				$rate_check = number_format(($sheep_count_per_ha / $formatted_summer_ps * 100), 2, '.', '');
				$rate = number_format(($sheep_count_per_ha / $formatted_summer_ps), 2, '.', '');
				$isOverload = $this->checkRate($rate_check);
				$rate_detail = $this->checkRateWithDescription($rate_check);
				$summer_ps = [
					'pasture_capacity' => $formatted_summer_ps,
					'ps_area' => $daatsForArea,
					'ps_rate' => $rate,
					'ps_rate_detail' => $rate_detail,
					'is_overload' => $isOverload,
					'days' => $zone_constant_values[0]->use_days
				];
				// dd($zone_constant_values[0]->uses_percent, $zone_constant_values[0]->use_days, $zone_constant_values[0]->sheep_unit_crop);
			}

			// dd($summer_ps);
			//other season's coeff value
			$winter = $this->ps_map_repo->getZoneConstantValueByPastureTypeAndZoneType(Config::get('codelists.codelist')['winter'], $firstResult->layer_code_classify_id);
			if ($winter) {
				$winter_ps = $this->calculateSeasonalYields($biologi_urgats, $harvest_coeff_value, $winter[0], $total, $pastureCapacity->area);
			}
			// dd($winter_ps);
			$spring = $this->ps_map_repo->getZoneConstantValueByPastureTypeAndZoneType(Config::get('codelists.codelist')['spring'], $firstResult->layer_code_classify_id);
			if ($spring) {
				$spring_ps = $this->calculateSeasonalYields($biologi_urgats, $harvest_coeff_value, $spring[0], $total, $pastureCapacity->area);
			}

			$autumn = $this->ps_map_repo->getZoneConstantValueByPastureTypeAndZoneType(Config::get('codelists.codelist')['autumn'], $firstResult->layer_code_classify_id);
			if ($autumn) {
				$autumn_ps = $this->calculateSeasonalYields($biologi_urgats, $harvest_coeff_value, $autumn[0], $total, $pastureCapacity->area);
			}

			$summer_autumn = $this->ps_map_repo->getZoneConstantValueByPastureTypeAndZoneType(Config::get('codelists.codelist')['summer_autumn'], $firstResult->layer_code_classify_id);
			if ($summer_autumn) {
				$summer_autumn_ps = $this->calculateSeasonalYields($biologi_urgats, $harvest_coeff_value, $summer_autumn[0], $total, $pastureCapacity->area);
			}

			$winter_spring = $this->ps_map_repo->getZoneConstantValueByPastureTypeAndZoneType(Config::get('codelists.codelist')['winter_spring'], $firstResult->layer_code_classify_id);
			if ($winter_spring) {
				$winter_spring_ps = $this->calculateSeasonalYields($biologi_urgats, $harvest_coeff_value, $winter_spring[0], $total, $pastureCapacity->area);
			}


			return [
				'status' => true,
				'summer_ps' => [
					'pasture_capacity' => $summer_ps['pasture_capacity'],
					'ps_area' => $summer_ps['ps_area'],
					'ps_rate' => $summer_ps['ps_rate'],
					'ps_rate_detail' => $summer_ps['ps_rate_detail'],
					'is_overload' => $summer_ps['is_overload'],
					'days' => $summer_ps['days']
				],
				'winter_ps' => [
					'pasture_capacity' => $winter_ps['pasture_capacity'],
					'ps_area' => $winter_ps['ps_area'],
					'ps_rate' => $winter_ps['ps_rate'],
					'ps_rate_detail' => $winter_ps['ps_rate_detail'],
					'is_overload' => $winter_ps['is_overload'],
					'days' => $winter_ps['days']
				],
				'spring_ps' => [
					'pasture_capacity' => $spring_ps['pasture_capacity'],
					'ps_area' => $spring_ps['ps_area'],
					'ps_rate' => $spring_ps['ps_rate'],
					'ps_rate_detail' => $spring_ps['ps_rate_detail'],
					'is_overload' => $spring_ps['is_overload'],
					'days' => $spring_ps['days']
				],
				'autumn_ps' => [
					'pasture_capacity' => $autumn_ps['pasture_capacity'],
					'ps_area' => $autumn_ps['ps_area'],
					'ps_rate' => $autumn_ps['ps_rate'],
					'ps_rate_detail' => $autumn_ps['ps_rate_detail'],
					'is_overload' => $autumn_ps['is_overload'],
					'days' => $autumn_ps['days']
				],
				'summer_autumn_ps' => [
					'pasture_capacity' => $summer_autumn_ps['pasture_capacity'],
					'ps_area' => $summer_autumn_ps['ps_area'],
					'ps_rate' => $summer_autumn_ps['ps_rate'],
					'ps_rate_detail' => $summer_autumn_ps['ps_rate_detail'],
					'is_overload' => $summer_autumn_ps['is_overload'],
					'days' => $summer_autumn_ps['days']
				],
				'winter_spring_ps' => [
					'pasture_capacity' => $winter_spring_ps['pasture_capacity'],
					'ps_area' => $winter_spring_ps['ps_area'],
					'ps_rate' => $winter_spring_ps['ps_rate'],
					'ps_rate_detail' => $winter_spring_ps['ps_rate_detail'],
					'is_overload' => $winter_spring_ps['is_overload'],
					'days' => $winter_spring_ps['days']
				],
			];
		} else {
			dd('No results found');
		}

		// print_r($urgamaljliin_busluur_geom);

		// if ($urgamaljliin_busluur_geom['status']) {
		// 	$firstResult = $urgamaljliin_busluur_geom['data'][0];
		// 	dd($firstResult);
		// 	$zone_constant_values = $this->ps_map_repo->getZoneConstantValueByPastureTypeAndZoneType($capacityLayerMap->pasture_type, $firstResult->layer_code_classify_id);
		// 	// if ($zone_constant_values) {
		// 	// 	$uses_percent = $zone_constant_values[0]->uses_percent ?? new stdClass();
		// 	// }
		// }

		// $winter = $capacityLayerMap->
	}

	function calculateSeasonalYields($biomassValue, $currentSeasonCoeff, $targetSeasonData, $sheep, $area)
	{
		if (!isset($targetSeasonData->harvest_coeff_value, $targetSeasonData->uses_percent, $targetSeasonData->use_days, $targetSeasonData->sheep_unit_crop)) {
			return ['biologiinUrgats' => null, 'boditUrgats' => null];
		}

		$biologiinUrgats = $biomassValue * $targetSeasonData->harvest_coeff_value / $currentSeasonCoeff;
		$boditUrgats = number_format($biologiinUrgats, 3, '.', '') * $targetSeasonData->uses_percent / 100;
		$daats = number_format($boditUrgats, 3, '.', '') / ($targetSeasonData->use_days * $targetSeasonData->sheep_unit_crop);
		// dd($biologiinUrgats, $boditUrgats)
		$formattedDaats = number_format($daats, 3, '.', '');
		$daatsForArea = number_format((float)$formattedDaats * (float)$sheep, 1, '.', '');
		// dd($sheep);
		$sheep_count_per_ha = $area / $sheep;
		// $rate = $sheep_count_per_ha / $formattedDaats * 100;
		$rate_check = number_format(($sheep_count_per_ha / $formattedDaats * 100), 2, '.', '');
		$rate = number_format(($sheep_count_per_ha / $formattedDaats), 2, '.', '');
		$isOverload = $this->checkRate($rate_check);
		$rate_detail = $this->checkRateWithDescription($rate_check);
		$days = $targetSeasonData->use_days;
		return [
			'pasture_capacity' => $formattedDaats,
			'ps_area' => $daatsForArea,
			'ps_rate' => $rate,
			'ps_rate_detail' => $rate_detail,
			'is_overload' => $isOverload,
			'days' => $days
		];
	}

	function checkRate($rate)
	{
		if ($rate >= 0 && $rate <= 50) {
			$status = $rate . '% буюу бэлчээрийн даац хэтрээгүй.';
		} elseif ($rate >= 50.1 && $rate <= 100) {
			$status = $rate . '% буюу бэлчээрийн даац хэтрээгүй.';
		} elseif ($rate >= 100.1 && $rate <= 300) {
			$val = number_format(($rate / 100), 0, '.', '');
			$status = $rate . '% буюу даац ' . $val . ' дахин хэтэрсэн';
		} elseif ($rate >= 300.1 && $rate <= 500) {
			$val = number_format(($rate / 100), 0, '.', '');
			$status = $rate . '% буюу даац ' . $val . ' дахин хэтэрсэн';
		} else {
			$val = number_format(($rate / 100), 0, '.', '');
			// $status = 'Даац '. $val . ' дахин хэтэрсэн';
			$status = $rate . '% буюу даац ' . $val . ' дахин хэтэрсэн';
		}

		return $status;
	}

	function checkRateWithDescription($rate)
	{
		if ($rate >= 0 && $rate <= 50) {
			$status = 'Бэлчээрийн нөөцтэй';
		} elseif ($rate >= 50.1 && $rate <= 100) {
			$status = 'Бэлчээр хүрэлцээтэй';
		} elseif ($rate >= 100.1 && $rate <= 300) {
			$val = number_format(($rate / 100), 2, '.', '');
			$status = 'Даац ' . $val . ' дахин хэтэрсэн';
		} elseif ($rate >= 300.1 && $rate <= 500) {
			$val = number_format(($rate / 100), 2, '.', '');
			$status = 'Даац ' . $val . ' дахин хэтэрсэн';
		} else {
			// $val = number_format(($rate / 100), 2, '.', '');
			// $status = 'Даац '. $val . ' дахин хэтэрсэн';
			$status = 'Даац олон дахин хэтэрсэн';
		}

		return $status;
	}
}
