<?php

namespace App\Repositories\settings;

use App\Repositories\settings\AttributeRepository;
use App\Models\settings\Attribute;
use App\Models\settings\Attribute_group_map;
use App\Models\settings\Attribute_group as AttributeGroupModel;
use App\Models\systemSettings\Codelist;
use App\Models\settings\Attribute_group;
// use App\Repositories\settings\AttributeRepository;
use Illuminate\Http\Request;
use DataTables;
use DB;

class EloquentAttributeRepository implements AttributeRepository
{
    public function find($id)
    {
        $id = (int) $id;

        return Attribute::find($id);
    }
    public function searchAttributes($searchQuery)
    {
        $query = Attribute::query();

        if ($searchQuery) {
            $query->where('name', 'LIKE', "%{$searchQuery}%");
        } else {
            $query->whereNull('parent_id');
        }

        return $query;
    }

    public function all()
    {
        return Attribute::all();
    }

    public function findByShortName($shortName)
    {
        return Attribute::select("id", "short_name")->where('short_name', $shortName)->first();
    }

    public function findByDataType($data_type_id)
    {
        return Attribute::select("id", "name")->where('attribute_data_type', $data_type_id)->get();
    }

    public function create($input)
    {
        $attribute = new Attribute;
        $attribute->code = @$input['attribute_code'];
        $attribute->short_name = @$input['attribute_short_name'];
        $attribute->name = @$input['attribute_name'];
        $attribute->attribute_data_type = @$input['attribute_data_type'];
        $attribute->description = @$input['attribute_description'];
        $attribute->max_value = @$input['attribute_max_value'];
        $attribute->min_value = @$input['attribute_min_value'];
        $attribute->is_active = true;
        $attribute->save();

        if (array_key_exists('attribute_group_type', $input)) {
            $attributeGroupMap = new Attribute_group_map;
            $attributeGroupMap->attribute_id = $attribute->id; // Assuming 'id' is the primary key of Attribute
            $attributeGroupMap->attribute_group_id = $input['attribute_group_type']; // Assuming 'attribute_group_id' is the foreign key column in attribute_group_map
            // Add other fields as needed
            $attributeGroupMap->save();
        }

        return $attribute;
    }
    public function getNumber1()
    {
        $number1 = Codelist::where('parent_id', 9)->get();
        $data['number1'] = $number1;
        return $number1;
    }
    public function getNumber2()
    {
        $number2 = AttributeGroupModel::all();
        $data['number2'] = $number2;
        return $number2;
    }

    public function update(Request $request, $id)
    {
        $attribute = Attribute::find($id);

        if (!$attribute) {
            return response()->json(['status' => false, 'message' => 'Attribute not found'], 404);
        }

        $data = $request->only([
            'attribute_short_name',
            'attribute_name',
            'attribute_data_type',
            'attribute_description',
            'attribute_max_value',
            'attribute_min_value',
            'attribute_group_type',
        ]);

        $attribute->short_name = $data['attribute_short_name'] ?? null;
        $attribute->name = $data['attribute_name'] ?? null;
        $attribute->attribute_data_type = $data['attribute_data_type'] ?? null;
        $attribute->description = $data['attribute_description'] ?? null;
        $attribute->max_value = $data['attribute_max_value'] ?? null;
        $attribute->min_value = $data['attribute_min_value'] ?? null;
        $attribute->is_active = true;
        $attribute->save();

        $attributeGroupMap = Attribute_group_map::find($id);

        if (!$attributeGroupMap) {
            $attributeGroupMap = new Attribute_group_map();
        }

        $attributeGroupMap->attribute_id = $attribute->id;
        $attributeGroupMap->attribute_group_id = $data['attribute_group_type'];
        $attributeGroupMap->save();

        return true;
    }


    public function getDatatableList($searchData)
    {
        $search_name = mb_strtolower($searchData->get('search_attribute_name'));
        $search_registr = mb_strtolower($searchData->get('search_registr'));
        $whereConditions = [];
        if (!empty($search_name)) {
            array_push($whereConditions, "LOWER(ca.name) like '%" . $search_name . "%'");
        }
        $search_type = mb_strtolower($search_name);

        // Check if $search_type is not empty before adding the condition
        if (!empty($search_type)) {
            array_push($whereConditions, "LOWER(cag.group_name) like '%" . $search_type . "%'");
        }
        if (!empty($search_registr)) {
            array_push($whereConditions, "LOWER(cag.group_name) = '" . $search_registr . "'");
        }
        $search_type = mb_strtolower($search_name);
        $whereSql = $whereConditions ? 'WHERE ' . implode(' AND ', $whereConditions) : '';
        $qry = DB::select("SELECT ca.id as id, ca.name, ca.short_name, ca.description, ca.max_value, ca.min_value, ca.is_active, ca.code, cag.group_name, cc.name as attr_type
		FROM codelists.cl_attribute ca
		LEFT JOIN codelists.cl_attribute_group_map cagm
		  ON cagm.attribute_id = ca.id
		LEFT JOIN codelists.cl_attribute_group cag
		  ON cag.id = cagm.attribute_group_id
 		left join codelists.cl_codelists cc on ca.attribute_data_type = cc.id
		  		$whereSql
		");
        $data = Datatables::make($qry)



            ->filter(function ($qry) use ($searchData) {
                if (@$searchData->get('attributes_search') && $searchData->get('attributes_search') != null) {
                    $qry->whereRaw('LOWER(bs_person.name) like ?', array('%' . mb_strtolower($searchData->get('attributes_search')) . '%'));
                }
                if (@$searchData->get('attributes_code') && $searchData->get('attributes_code') != null) {
                    $qry->whereRaw('LOWER(bs_person.person_register) like ?', array(mb_strtolower($searchData->get('attributes_code')) . '%'));
                }
            })
            // ->filter(function ($qry) use ($searchData) {
            // 	if (@$searchData->get('search_registr') && $searchData->get('search_registr') != null) {
            // 		$qry->whereRaw('cl_attribute_group.group_name = ?', $searchData->get('search_registr'));
            // 	}
            // })
            ->editColumn('created_at', function ($attributes) {
                return @$attributes->created_at;
            })
            ->editColumn('type', function ($attributes) {
                return @$attributes->personType->name;
            })
            // ->editColumn('attribute_data_type', function ($attributes) {
            //     // dd($attributes->getType);
            //     return @$attributes->getType->name;
            // })
            ->editColumn('type_code', function ($attributes) {
                return @$attributes->type;
            })
            ->editColumn('address', function ($attributes) {
                return @$attributes->address_street_name . ' ' . @$attributes->address_neighbourhood . ' ' . @$attributes->address_khashaa . ' ' . @$attributes->address_building_no . ' ' . @$attributes->address_apartment_no;
            })
            ->editColumn('name', function ($attributes) {
                return @$attributes->name . ' ' . @$attributes->first_name;
            })
            ->editColumn('person_register', function ($attributes) {
                return @$attributes->person_register;
            })
            ->editColumn('phone', function ($attributes) {
                return @$attributes->mobile_phone;
            })
            ->addColumn('action', function ($attributes) {
                $actionHtml = "";

                $actionHtml = "";

                $actionHtml .= '<a href="#" onclick="editAttributes(' . $attributes->id . ')" class="btn btn-icon btn-sm">
									<svg class="w-4 h-4 text-green-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
										<path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17v1a.97.97 0 0 1-.933 1H1.933A.97.97 0 0 1 1 18V5.828a2 2 0 0 1 .586-1.414l2.828-2.828A2 2 0 0 1 5.828 1h8.239A.97.97 0 0 1 15 2M6 1v4a1 1 0 0 1-1 1H1m13.14.772 2.745 2.746M18.1 5.612a2.086 2.086 0 0 1 0 2.953l-6.65 6.646-3.693.739.739-3.692 6.646-6.646a2.087 2.087 0 0 1 2.958 0Z"/>
									</svg>
								</a>';
                $actionHtml .= '<a href="#" onclick="deleteAttributes(' . $attributes->id . ')" class="btn btn-icon btn-sm">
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
        $attribute = Attribute::find($id);

        if (!$attribute) {
            return response()->json(['message' => 'Attribute not found.'], 404);
        }
        $attribute->attributeGroupMaps()->delete();
        $attribute->delete();

        return response()->json(['message' => 'Attribute deleted successfully.']);
    }
    public function getAttributeGroupName()
    {

        $query = DB::select('SELECT group_name FROM codelists.cl_attribute_group;');

        return $query;
    }

    public function attribute_groups($id)
    {

        $attribute_groups = DB::select("select * from codelists.cl_attribute_group cag
        join codelists.cl_attribute_group_map cagm on cagm.attribute_group_id = cag.id
        where cagm.attribute_id =$id;");

        return $attribute_groups;
    }
}
