<?php
namespace App\Repositories\rancherHousehold\livestock;

use App\Models\rancherHousehold\Livestock;
use App\Repositories\rancherHousehold\livestock\LivestockRepository;
use DataTables;
use DB;
use Illuminate\Support\Facades\Auth;

class EloquentLivestockRepository implements LivestockRepository
{
    public function find($id)
	{
		return Livestock::find($id);
	}

	public function all()
	{
		return Livestock::all();
	}

	public function create($input)
	{
		
		
    }

    public function delete($id)
	{
		
    }
	public function getLivestockByIdAndYear($id, $year)
	{
		return Livestock::where("person_group_id", $id)
						->where("current_year", $year)->get();
    }

	public function getFirstLivestockByPersonGroupId($id)
	{
		return Livestock::where('person_group_id', $id)->orderBy('current_year', 'desc')->first();
	}

	public function getYearsByPersonGroupId($id)
	{
		return Livestock::where('person_group_id', $id)->select('current_year')->groupBy('current_year')->orderBy('current_year', 'desc')->get();
	}

	public function livestockUpdateOrCreate($type, $id, $currentYear, $value)
	{
		Livestock::updateOrCreate(
			[
				'live_stock_type' => $type,
				'person_group_id' => $id,
				'current_year' => $currentYear
			],
			[
				'current_value' => $value,
				'current_year' => $currentYear
			]
		);
	}

}