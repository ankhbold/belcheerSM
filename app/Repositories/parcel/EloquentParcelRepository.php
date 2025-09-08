<?php namespace parcel;
 
use parcel\Parcel as Parcel;
use codelists\Aulevel;
use ConfigHelper;
use DB;
use DataTables;
use Yajra\DataTables\Html\Builder;
use Illuminate\Support\Facades\Auth;
use Session;

class EloquentParcelRepository implements ParcelRepository {

	public function find($id)
	{
		return Parcel::find($id);
	}

	public function all()
	{
		return Parcel::all();
	}

	public function addFromCadastre($parcel)
	{
		$company_person_id = Session::get('company_person_id');
		if(@$parcel->geom_parcel && @$parcel->geom_parcel->features && @$parcel->geom_parcel->features[0] && @$parcel->geom_parcel->features[0]->geometry)
		{
			$geom = json_encode($parcel->geom_parcel->features[0]->geometry);
			$geomArr = @\DB::select("select ST_GeomFromGeoJSON('$geom') as geometry")[0];
			$auLevel = Aulevel::where('code',  $parcel->au3_code)->first();

			if(@$geomArr && @$geomArr->geometry)
			{
				$newParcel = new Parcel;
				$newParcel->cad_parcel_id = $parcel->parcel_id;
				$newParcel->address_parcel_no = $parcel->address_khashaa;
				$newParcel->address_streetname = $parcel->address_streetname;
				$newParcel->address_neighbourhood = $parcel->address_neighbourhood;
				$newParcel->geographic_name = $parcel->geographic_name;
				$newParcel->is_active = true;
				$newParcel->landuse_code = $parcel->landuse;
				$newParcel->landuse_desc = $parcel->description;
				$newParcel->description = $parcel->description;
				$newParcel->person_id = $company_person_id;
				$newParcel->admin_unit1 = $auLevel->parentLevel->parent_id;
				$newParcel->admin_unit2 = $auLevel->parentLevel->id;
				$newParcel->admin_unit3 = $auLevel->id;
				$newParcel->area_m2 = $parcel->area_m2;
				$newParcel->valid_from = $parcel->valid_from;
				$newParcel->valid_till = $parcel->valid_till;
				$newParcel->geometry = @$geomArr->geometry;
				$newParcel->parcel_image = @$parcel->parcel_image;

				$newParcel->save();
			}			
		}
		
	}

}