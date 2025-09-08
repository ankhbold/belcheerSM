<?php

namespace App\Repositories\systemSettings\codelist;

use App\Repositories\systemSettings\codelist\CodelistRepository;
use App\Models\systemSettings\Codelist;
use DataTables;
use DB;
use Config;


class EloquentCodelistRepository implements CodelistRepository
{
	public function find($id)
	{
		return Codelist::find($id);
	}

	public function all()
	{
		return Codelist::all();
	}

	public function create($input)
	{
		$codelist = new Codelist();
		$codelist->code = @$input['code'];
		$codelist->name = @$input['name'];
		$codelist->parent_id = @$input['parent_id'];
		$codelist->name_en = @$input['name_en'];
		$codelist->is_active = @$input['is_active'];
		if (array_key_exists('is_active', $input)) {
			$codelist->is_active = TRUE;
		} else {
			$codelist->is_active = FALSE;
		}

		$codelist->save();

		return $codelist;
	}

	public function update($id, $input)
	{
		$codelist = Codelist::find($id);
		$codelist->code = @$input['code'];
		$codelist->name = @$input['name'];
		$codelist->name_en = @$input['name_en'];
		$codelist->is_active = @$input['is_active'];
		$codelist->parent_id = NULL;
		if (array_key_exists('is_active', $input)) {
			$codelist->is_active = TRUE;
		} else {
			$codelist->is_active = FALSE;
		}
		$codelist->save();

		return $codelist;
	}

	public function delete($id)
	{
		$codelist = Codelist::find($id);
		return $codelist->delete();
	}

	public function findByParentId($parent_id)
	{
		return Codelist::where('parent_id', $parent_id)
			->orderBy('order_no')
			->get();
	}

	public function getParentCodelist()
	{
		return DB::select("select cc.id, cc.name, cc.code
        from codelists.cl_codelists cc 
        where cc.parent_id IS NULL");
	}

	public function getChildIdsByParentId($id)
	{
		return Codelist::where('parent_id', $id)->pluck('id')->toArray();
	}

	public function getCodelistByParentId($id)
	{
		return Codelist::where('parent_id', $id)->get();
	}

	public function deleteByParentId($parent_id)
	{
		return Codelist::where('parent_id', $parent_id)->delete();
	}

	public function hasChildCodelist($parent_id)
	{
		return Codelist::where('parent_id', $parent_id)->exists();
	}
	

	public function getChildrenWithCodelist($parent_id)
	{
		return Codelist::where('parent_id', $parent_id)->with('codelist')->get();
	}
	
	public function getDatatableList($searchData)
	{
		$searchValue = $searchData->get('codelist_search');

		$query = Codelist::query();
		if (!empty($searchValue)) {
			$query->where(function ($subQuery) use ($searchValue) {
				$subQuery->where('code', 'like', '%' . $searchValue . '%')
					->orWhere('name', 'like', '%' . $searchValue . '%')
					->orWhere('name_en', 'like', '%' . $searchValue . '%')
					->orWhere('description', 'like', '%' . $searchValue . '%')
					->orWhere('is_active', 'like', '%' . $searchValue . '%');
			});
		}
		$data = DataTables::of($query)

			->editColumn('created_at', function ($codelist) {
				return @$codelist->created_at;
			})
			->editColumn('is_active', function ($formula) {

				if ($formula->is_active == true) {
					$returnValue = 'Тийм';
				} else {
					$returnValue = 'Үгүй';
				}
				return $returnValue;
			})
			->addColumn('hasChildren', function ($codelist) {
				return $codelist->children()->exists();
			})
			->addColumn('action', function ($codelist) {
				$actionHtml = "";

				$actionHtml = "";

				$actionHtml .= '<a href="#" onclick="editCodelist(' . $codelist->id . ')" class="btn btn-icon btn-sm">
								<svg class="w-4 h-4 text-green-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
									<path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17v1a.97.97 0 0 1-.933 1H1.933A.97.97 0 0 1 1 18V5.828a2 2 0 0 1 .586-1.414l2.828-2.828A2 2 0 0 1 5.828 1h8.239A.97.97 0 0 1 15 2M6 1v4a1 1 0 0 1-1 1H1m13.14.772 2.745 2.746M18.1 5.612a2.086 2.086 0 0 1 0 2.953l-6.65 6.646-3.693.739.739-3.692 6.646-6.646a2.087 2.087 0 0 1 2.958 0Z"/>
								</svg>
							</a>';
				$actionHtml .= '<a href="#" onclick="deletecodelist(' . $codelist->id . ')" class="btn btn-icon btn-sm">
								<svg class="w-4 h-4 text-red-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 20">
									<path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M1 5h16M7 8v8m4-8v8M7 1h4a1 1 0 0 1 1 1v3H6V2a1 1 0 0 1 1-1ZM3 5h12v13a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V5Z"/>
								</svg>
							</a>';
				return $actionHtml;
			})->rawColumns(['action',])
			->make(true);

		return $data;
	}

	public function getCountries()
	{
		return Codelist::where('parent_id', Config::get('codelists.codelist')['countries'])
			->select('id', 'name')
			->orderBy('name')
			->get();
	}

	public function getBanks()
	{
		return Codelist::where('parent_id', Config::get('codelists.codelist')['bank_list'])
			->select('id', 'name')
			->orderBy('name')
			->get();
	}

	public function getLegalEntityPersonTypes()
	{
		return CodeList::select(['id', 'name', 'code'])
			->whereBetween('id', [Config::get('codelists.codelist')['mgl_erh_zuin_chadamjtai_irgen'], Config::get('codelists.codelist')['foreign_person']])
			->get();
	}
	public function getLegalEntityCompanyTypes()
	{
		return CodeList::select(['id', 'name', 'code'])
			->whereBetween('id', [Config::get('codelists.codelist')['mgl_huuliin_etgeed'], Config::get('codelists.codelist')['gadaad_horongo_oruulalttai_huuliin_etgeed']])
			->get();
	}
}