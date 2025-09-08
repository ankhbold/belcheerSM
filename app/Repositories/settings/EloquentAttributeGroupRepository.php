<?php

namespace App\Repositories\settings;
use App\Models\settings\Attribute_group_map;

use App\Repositories\settings\AttributeGroupRepository;
use App\Models\settings\Attribute_group;
// use Illuminate\Http\Request;
use DataTables;
use DB;

class EloquentAttributeGroupRepository implements AttributeGroupRepository
{
	public function find($id)
	{
		$id = (int) $id;

		return Attribute_group::find($id);
	}

	public function all()
	{
		return Attribute_group::all();
	}
	public function searchAttributeGroup($searchQuery)
    {
        $query = Attribute_group::query();

        if ($searchQuery) {
            $query->where('name', 'LIKE', "%{$searchQuery}%");
        } else {
            $query->whereNull('parent_id');
        }

        return $query;
    }
	public function create($input)
	{
		$attribute_group = new Attribute_group;
			$attribute_group->parent_id = @$input['attribute_group_type'];
			$attribute_group->group_name = @$input['attribute_group_name'];
			$attribute_group->description = @$input['attribute_group_description'];
			$attribute_group->is_active = true;
			$attribute_group->save();

			$attributeGroupMap = new Attribute_group_map;
			$attributeGroupMap->attribute_group_id = $attribute_group->id; 
			$attributeGroupMap->save();
		return $attribute_group;
	}
	public function attributeGroups()
    {
		$attribute_groups = \DB::select("select *
        from codelists.cl_attribute_group clt 
        where clt.parent_id IS NULL
        order by clt.order_no");

        return $attribute_groups;
    }

	public function update(array $data, $id)
	{
		$attribute_group = Attribute_group::find($id);

		if (!$attribute_group) {
			return false;
		}

		$attribute_group->group_name = $data['attribute_group_name'] ?? null;
		$attribute_group->description = $data['attribute_group_description'] ?? null;
		$attribute_group->save();

		return true;
	}

	public function getDatatableList($searchData)
	{
		$attribute_groups = Attribute_group::all();
		$search_name = mb_strtolower($searchData->get('search_group_name'));
		$whereConditions = [];
		if (!empty($search_name)) {
			$whereConditions[] = "LOWER(cag.group_name) like '%" . $search_name . "%'";
		}
		$qry = $attribute_groups;
		$whereSql = $whereConditions ? 'WHERE ' . implode(' AND ', $whereConditions) : '';
		$qry = DB::select("
		select cag.* 
		from codelists.cl_attribute_group cag 			
		$whereSql
		");
		$data = Datatables::make($qry)



			->filter(function ($qry) use ($searchData) {
			})
			->editColumn('created_at', function ($attribute_groups) {
				return @$attribute_groups->created_at;
			})
			->editColumn('type_code', function ($attribute_groups) {
				return @$attribute_groups->type;
			})
			->editColumn('address', function ($attribute_groups) {
				return @$attribute_groups->address_street_name . ' ' . @$attribute_groups->address_neighbourhood . ' ' . @$attribute_groups->address_khashaa . ' ' . @$attribute_groups->address_building_no . ' ' . @$attribute_groups->address_apartment_no;
			})
			->editColumn('name', function ($attribute_groups) {
				return @$attribute_groups->name . ' ' . @$attribute_groups->first_name;
			})
			->editColumn('person_register', function ($attribute_groups) {
				return @$attribute_groups->person_register;
			})
			->editColumn('phone', function ($attribute_groups) {
				return @$attribute_groups->mobile_phone;
			})
			->addColumn('action', function ($attribute_groups) {
				$actionHtml = "";

				$actionHtml = "";

				$actionHtml .= '<a href="#" onclick="editAttributesGroup(' . $attribute_groups->id . ')" class="btn btn-icon btn-sm">
									<svg class="w-4 h-4 text-green-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
										<path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17v1a.97.97 0 0 1-.933 1H1.933A.97.97 0 0 1 1 18V5.828a2 2 0 0 1 .586-1.414l2.828-2.828A2 2 0 0 1 5.828 1h8.239A.97.97 0 0 1 15 2M6 1v4a1 1 0 0 1-1 1H1m13.14.772 2.745 2.746M18.1 5.612a2.086 2.086 0 0 1 0 2.953l-6.65 6.646-3.693.739.739-3.692 6.646-6.646a2.087 2.087 0 0 1 2.958 0Z"/>
									</svg>
								</a>';
				$actionHtml .= '<a href="#" onclick="deleteAttributes(' . $attribute_groups->id . ')" class="btn btn-icon btn-sm">
									<svg class="w-4 h-4 text-red-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 20">
										<path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M1 5h16M7 8v8m4-8v8M7 1h4a1 1 0 0 1 1 1v3H6V2a1 1 0 0 1 1-1ZM3 5h12v13a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V5Z"/>
									</svg>
								</a>';
				return $actionHtml;
			})->rawColumns(['action',])
			->make(true);
		return $data;
		
	}
	public function delete($id)
	{
		$attribute_group = Attribute_group::find($id);

		if (!$attribute_group) {
			return response()->json(['message' => 'Attribute group not found.'], 404);
		}
		$attribute_group->attributeGroupMaps()->delete();
		$attribute_group->delete();
		return response()->json(['message' => 'Attribute group deleted successfully.']);
	}
	
}
