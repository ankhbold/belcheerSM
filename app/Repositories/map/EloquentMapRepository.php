<?php

namespace App\Repositories\map;

//repo
use App\Repositories\map\MapRepository;

//model
use App\Models\baseLayers\BaseLayers;
use App\Models\settings\LayerType as LayerType;
use App\Models\systemSettings\Menu as Menu;

//lib
use Illuminate\Http\Request;
use DataTables;
use DB;

class EloquentMapRepository implements MapRepository
{

	public function getLayers()
	{
		$returnStatus = true;
		$returnMessage = 'Амжилттай';
      	$data = null;

		$result = \DB::select("select clt.order_no, clt.id, clt.name, parent.id as parent_id, clt.geo_layer_name, clt.image64 from codelists.cl_layer_type clt
			left join codelists.cl_layer_type parent on clt.parent_id = parent.id order by clt.order_no");
		$result = LayerType::hydrate($result);

		$data['layers'] = $result;

		return array('status' => $returnStatus, 'message' => $returnMessage , 'data' => $data);
	}

	public function getMenus($input)
	{
		$returnStatus = true;
		$returnMessage = 'Амжилттай';
      	$data = null;

		$user_id = $input['user_id'];

		$result = \DB::select("select sm.*,
			(select count(sm1.menu_id) child_count from system_main.sm_user su1
			join system_main.sm_role_user sru on su1.id = sru.user_id
			join system_main.sm_role_menu srm on sru.role_id = srm.role_id
			join system_main.sm_menu sm1 on srm.menu_id = sm1.menu_id
			where su1.id = $user_id and sm1.parent_id = sm.menu_id) as child_count
			from system_main.sm_user su
			join system_main.sm_role_user sru on su.id = sru.user_id
			join system_main.sm_role_menu srm on sru.role_id = srm.role_id
			join system_main.sm_menu sm on srm.menu_id = sm.menu_id
			where su.id = $user_id order by sort_order");
		if(count($result) > 0)
		{
			$result = Menu::hydrate($result);
		}

		$data['menus'] = $result;

		return array('status' => $returnStatus, 'message' => $returnMessage , 'data' => $data);
	}

	public function getGeomInfo($input)
	{
		$returnStatus = true;
		$returnMessage = 'Амжилттай';
      	$data = null;

		$layer_id = $input['layer_id'];
		$lat = $input['latitude'];
		$lon = $input['longitude'];

		// dd($layer_id, $lat, $lon);

		$result = null;
		try {
			$result = \DB::select("select pbl.id, pbl.name, pbl.area_m2::text || ' м2' as area_m2, round((pbl.area_m2/10000), 2)::text || ' га' as area_ha, clt.parent_id as layer_group_id,
			(select clt1.name as layer_group_name from codelists.cl_layer_type clt1
			where clt1.id = clt.parent_id limit 1) as layer_group_name, clt.id as layer_id, clt.zoom_fill_color, clt.zoom_stroke_color, clt.zoom_opacity, clt.point_zoom_level, clt.point_radius, clt.stroke_width,
			clt.name as layer_name, clcc.name as layer_classify_name, clcc.code as layer_classify_code, COALESCE(pbl.description, '') as description,
			ST_AsGeoJSON(pbl.geometry) as geom_json, st_setsrid((ST_MakePoint(93.6339, 48.5389)), 4326) as point_geom from pasture.ps_base_layers pbl
			left join codelists.cl_layer_type clt on pbl.layer_type_id = clt.id
			left join codelists.cl_layer_code_classify clcc on pbl.layer_code_classify_id = clcc.id
			where pbl.layer_type_id = $layer_id and st_intersects(ST_Buffer(st_setsrid((ST_MakePoint($lon, $lat)), 4326), 0.01), ST_Transform(st_setsrid(pbl.geometry, 4326), 4326))");
		} catch (\Illuminate\Database\QueryException $e) {
			$result =  \DB::select("select pbl.id, pbl.name, pbl.area_m2::text || ' м2' as area_m2, round((pbl.area_m2/10000), 2)::text || ' га' as area_ha, clt.parent_id as layer_group_id,
			(select clt1.name as layer_group_name from codelists.cl_layer_type clt1
			where clt1.id = clt.parent_id limit 1) as layer_group_name, clt.id as layer_id, clt.zoom_fill_color, clt.zoom_stroke_color, clt.zoom_opacity, clt.point_zoom_level, clt.point_radius, clt.stroke_width,
			clt.name as layer_name, clcc.name as layer_classify_name, clcc.code as layer_classify_code, COALESCE(pbl.description, '') as description,
			ST_AsGeoJSON(pbl.geometry) as geom_json, st_setsrid((ST_MakePoint(93.6339, 48.5389)), 4326) as point_geom from pasture.ps_base_layers pbl
			left join codelists.cl_layer_type clt on pbl.layer_type_id = clt.id
			left join codelists.cl_layer_code_classify clcc on pbl.layer_code_classify_id = clcc.id
			where pbl.layer_type_id = $layer_id ORDER BY ST_Distance(st_setsrid(pbl.geometry, 4326), ST_MakePoint($lon, $lat)) limit 1;");
		}

		$base_layers_id = $result[0]->id;
		// dd($base_layers_id);
		$attrInfo = \DB::select("select pbl.id as layer_id,
            ca.name as name, plav.attr_value, ca.attribute_data_type as data_type, ca.id as attribute_id
            from pasture.ps_base_layers pbl
            left join codelists.cl_layer_attribute cla on pbl.layer_type_id = cla.layer_type_id
            left join codelists.cl_attribute ca on cla.attribute_id = ca.id
            left join pasture.ps_layer_attribute_value plav on plav.attribute_id = ca.id and plav.geom_id = pbl.id
            where pbl.id = $base_layers_id");
        $attachInfo = \DB::select("select plav.id as id, plav.geom_id as layer_id,
            ca.name as name, plav.attr_value, ca.attribute_data_type as data_type, ca.id as attribute_id
            from pasture.ps_layer_attribute_value plav
            left join codelists.cl_attribute ca on plav.attribute_id = ca.id
            where ca.attribute_data_type = 912  and plav.geom_id = $base_layers_id");

        $data['headerInfo'] = $result;
        $data['attrInfo'] = array_merge($attrInfo, $attachInfo);

		return array('status' => $returnStatus, 'message' => $returnMessage , 'data' => $data);
	}

	public function getLayerStyles($input)
	{
		$returnStatus = true;
		$returnMessage = 'Амжилттай';
      	$data = null;

		$layer_id = $input['layer_id'];

		$result = \DB::select("select clcc.*, ca.date_interval_level, cc.code date_interval_code from codelists.cl_layer_code_classify clcc
		left join codelists.cl_attribute ca on clcc.attribute_id = ca.id
		left join codelists.cl_codelists cc on ca.date_interval_level = cc.id 
		where clcc.layer_type_id = $layer_id and clcc.parent_id is null");

		$data['layer_styles'] = $result;

		$data['layers'] = $result;

		return array('status' => $returnStatus, 'message' => $returnMessage , 'data' => $data);
	}
}
