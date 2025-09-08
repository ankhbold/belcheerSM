<?php

namespace App\Repositories\pasture\capacityOrderPersonGroup;

//models
use App\Models\pasture\CapacityOrderPersonGroup;
//repo
use App\Repositories\pasture\capacityOrderPersonGroup\CapacityOrderPersonGroupRepository;

use DataTables;
use DB;
use Illuminate\Support\Facades\Auth;

class EloquentCapacityOrderPersonRepository implements CapacityOrderPersonGroupRepository
{
	public function find($id)
	{
		return CapacityOrderPersonGroup::find($id);
	}

	public function all()
	{
		return CapacityOrderPersonGroup::all();
	}

	public function create($input)
	{
		
		return $pastureCapacity;
	}

	public function delete($id)
	{
		
		return $baseLayer->delete();
	}

	public function getDataByPersonGroupId($id)
	{
		return CapacityOrderPersonGroup::where('person_group_id', $id)->get();
	}
	
	public function getGroupById($id)
	{
		return CapacityOrderPersonGroup::where('order_layer_map_id', $id)->first();
	}
	
	public function getHouseholdLocationByOrderLayerMapIdAndPasturType($order_layer_map_id, $pasture_type)
	{
		return DB::select(
            "select bpg.group_name, bp.person_register, ST_AsGeoJSON(pbl.geometry) as geometry, ppgl2.live_stock_type, ppgl2.current_value  
            from pasture.ps_capacity_order_person_group pcopg 
            left join base.bs_person_group bpg on pcopg.person_group_id = bpg.id 
            left join base.bs_person bp on bpg.boss_person_id = bp.person_id 
            left join pasture.ps_person_group_location ppgl on pcopg.person_group_id = ppgl.person_group_id 
            left join pasture.ps_base_layers pbl on ppgl.layer_geom_id = pbl.id 
            left join pasture.ps_person_group_livestock ppgl2 on pcopg.person_group_id = ppgl2.person_group_id 
            where pcopg.order_layer_map_id = ? and ppgl.pasture_type = ?",
            [$order_layer_map_id, $pasture_type]
        );
	}

	public function getHouseholdInfoByOrderLayerMapId($id)
	{
		return DB::select("select bpg.group_name, bp.person_register, ppgl.live_stock_type, ppgl.current_value 
        from pasture.ps_capacity_order_person_group pcopg 
        left join base.bs_person_group bpg on pcopg.person_group_id = bpg.id 
        left join base.bs_person bp on bpg.boss_person_id = bp.person_id 
        left join pasture.ps_person_group_livestock ppgl on pcopg.person_group_id = ppgl.person_group_id 
        where pcopg.order_layer_map_id = $id");
	}
}
