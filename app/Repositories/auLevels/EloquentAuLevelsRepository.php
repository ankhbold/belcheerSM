<?php
namespace App\Repositories\auLevels;

use App\Models\Aulevels;
use App\Repositories\auLevels\AuLevelsRepository;
use DB;
use Config;

class EloquentAuLevelsRepository implements AuLevelsRepository
{

	public function find($id)
	{
		return Aulevels::find($id);
	}

	public function all()
	{
		return Aulevels::all();
	}

	public function getAimagNiislel()
	{
		return Aulevels::where('admin_unit_type', Config::get('codelists.codelist')['aimag_city'])
		->orderBy('name')
		->select('id', 'name')
		->get();
	}	

	public function getSumDuureg()
	{
		$sumDistrictCode = Config::get('codelists.codelist')['sum_district'];

		return DB::select("select al.id, al.name
			from base.au_levels al 
			where al.admin_unit_type = " . $sumDistrictCode . "
			order by al.name");
	}
	
	public function getBagKhoroo()
	{
		$sumDistrictCode = Config::get('codelists.codelist')['bag_khoroo'];

		return DB::select("select al.id, al.name
			from base.au_levels al 
			where al.admin_unit_type = " . $sumDistrictCode . "
			order by al.name");
	}	
	
}