<?php
namespace App\Repositories\report;

//models
use App\Models\rancherHousehold\Livestock;

//repo
use App\Repositories\report\ReportRepository as reportRepo;

use DataTables;
use DB;
use Illuminate\Support\Facades\Auth;

class EloquentReportRepository implements ReportRepository
{
    
	public function getBaseLayerReportDatatableList()
	{
		$qry = DB::select("
				select pbl.id, pbl.name as base_layer_name, clt.name as layer_type, clcc.name as layer_code_classify, pbl.area_m2, plav.attr_value, ca.name as attr_name
				from pasture.ps_base_layers pbl 
				join pasture.ps_layer_attribute_value plav on pbl.id = plav.geom_id 
				join codelists.cl_attribute ca on plav.attribute_id = ca.id 
				left join codelists.cl_layer_code_classify clcc on pbl.layer_code_classify_id = clcc.id
				left join codelists.cl_layer_type clt on pbl.layer_type_id  = clt.id
		");

		//$layer_type_name = mb_strtolower($searchData->get('layer_type_name'));

		// if (!$layer_type_name) {
		// 	$qry->whereNull('parent_id');
		// }
		// if (!empty($layer_type_name)) {
		// 	$qry->whereRaw('LOWER(name) like ?', ['%' . $layer_type_name . '%']);
		// }

		$data = Datatables::make($qry)
				->make(true);
		return $data;
	}

}