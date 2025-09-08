<?php

namespace App\Repositories\formula;

use App\Models\profCompany\ProfCompany;
use App\Models\baseLayers\BaseLayers;
use App\Repositories\formula\FormulaRepository;
use App\Models\formula\FormulaOperation as FormulaOperationModel;
use App\Models\formula\FormulaVariable as FormulaVariableModel;
use App\Models\formula\Formula;
use DataTables;
use Illuminate\Support\Facades\Auth;
use DB;

class EloquentFormulaRepository implements FormulaRepository
{
	public function find($id)
	{
		return Formula::find($id);
	}
	public function findOperate($id)
	{
		return FormulaOperationModel::find($id);
	}

	public function all()
	{
		return Formula::all();
	}

	public function findOperation($id)
	{
		return FormulaOperationModel::find($id);
	}

	public function create($input)
	{
		$formula = new Formula;
		$formula->name = @$input['name'];
		$formula->description = @$input['description'];
		$formula->is_active = @$input['is_active'];
		if (array_key_exists('is_active', $input)) {
			$formula->is_active = TRUE;
		} else {
			$formula->is_active = FALSE;
		}
		$formula->save();
		return $formula;
	}


	public function update($id, $input)
	{
		$formula = Formula::find($id);
		$formula->name = @$input['formula_name'];
		$formula->description = @$input['description'];
		$formula->is_active = @$input['is_active'] ? true : false;
		$formula->save();

		return $formula;
	}

	public function addOperation($input)
	{
		$formula = new FormulaOperationModel;
		$formula->operation_order = @$input['operation_order'];
		$formula->value_formula_id1 = @$input['value_formula_id1'];
		$formula->value_formula_id2 = @$input['value_formula_id2'];
		$formula->formula_id = @$input['formula_id'];
		$formula->operation_type = @$input['operation_type'];
		$formula->is_formula_value_id1 = false;
		$formula->is_formula_value_id2 = false;
		$formula->operation_type = @$input['operation_type'];
		$formula->save();
		return $formula;
	}

	public function updateOperation($id, $input)
	{
		// dd($input, $id);
		$formula = FormulaOperationModel::find($id);
		$formula->formula_id = @$input['formula_id'];
		$formula->operation_order = @$input['operation_order'];
		$formula->operation_type = @$input['operation_type'];
		$formula->is_formula_value_id1 = false;
		$formula->is_formula_value_id2 = false;
		$formula->save();
		return $formula;
	}

	public function getDatatableList($searchData)
	{
		$formula = Formula::select('*');
		$qry = $formula;
		$data = Datatables::make($qry)
			->filter(function ($qry) use ($searchData) {
				if ($searchData->has('name') && $searchData->get('name') !== null) {
					$qry->where('name', $searchData->get('name'));
				}
				if ($searchData->has('is_active') && $searchData->get('is_active') !== null) {
					$qry->where('is_active', $searchData->get('is_active'));
				}
				if ($searchData->has('description') && $searchData->get('description') !== null) {
					$qry->where('description', $searchData->get('description'));
				}
			})
			->editColumn('is_active', function ($formula) {

				if ($formula->is_active == true) {
					$returnValue = 'Тийм';
				} else {
					$returnValue = 'Үгүй';
				}
				return $returnValue;
			})
			->addColumn('action', function ($formula) {
				$actionHtml = "";
				$actionHtml .= '<a href="#" onclick="editFormula(' . $formula->id . ')" class="btn btn-icon btn-sm">
								<svg class="w-4 h-4 text-green-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
									<path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17v1a.97.97 0 0 1-.933 1H1.933A.97.97 0 0 1 1 18V5.828a2 2 0 0 1 .586-1.414l2.828-2.828A2 2 0 0 1 5.828 1h8.239A.97.97 0 0 1 15 2M6 1v4a1 1 0 0 1-1 1H1m13.14.772 2.745 2.746M18.1 5.612a2.086 2.086 0 0 1 0 2.953l-6.65 6.646-3.693.739.739-3.692 6.646-6.646a2.087 2.087 0 0 1 2.958 0Z"/>
								</svg>
								</a>';

				$actionHtml .= '<a href="#" onclick="deleteFormula(' . $formula->id . ')" class="btn btn-icon btn-sm">
								<span class="svg-icon svg-icon-3">
								<svg class="w-4 h-4 text-red-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 20">
								<path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M1 5h16M7 8v8m4-8v8M7 1h4a1 1 0 0 1 1 1v3H6V2a1 1 0 0 1 1-1ZM3 5h12v13a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V5Z"/>
								</svg>
								</span>
							</a>';
				return $actionHtml;
			})->rawColumns(['action', 'is_active'])

			->make(true);
		return $data;
	}
	public function getDatatableVariableList($searchData)
	{
		$formula = FormulaVariableModel::select('*');
		$qry = $formula;
		$data = Datatables::make($qry)
			->filter(function ($qry) use ($searchData) {
				if ($searchData->has('schema_name') && $searchData->get('schema_name') !== null) {
					$qry->where('schema_name', $searchData->get('schema_name'));
				}
				if ($searchData->has('table_name') && $searchData->get('table_name') !== null) {
					$qry->where('table_name', $searchData->get('table_name'));
				}
				if ($searchData->has('column_name') && $searchData->get('column_name') !== null) {
					$qry->where('column_name', $searchData->get('column_name'));
				}
				if ($searchData->has('description') && $searchData->get('description') !== null) {
					$qry->where('description', $searchData->get('description'));
				}
			})
			->addColumn('action', function ($formula) {
				$actionHtml = "";
				$actionHtml .= "";
				$actionHtml .= "";
				return $actionHtml;
			})->rawColumns(['action'])

			->make(true);
		return $data;
	}

	public function getDatatableListFormulaOperation($searchData)
	{
		$formula_id = $searchData['formula_id'];
		$result = DB::select("select pfo.id, pfo.operation_order, pfo.is_formula_value_id1,
		case 
			when pfo.is_formula_value_id1 is true then pfv.column_name
			when pfo.is_formula_value_id1 is false and pfo.value_parent_id1 is not null then pfo.value_parent_id1::text
			else pfo.value_parent_id2::text
		end as value_formula_id1, cc.name, 
		case 
			when pfo.is_formula_value_id2 is true then pfv1.column_name
			when pfo.is_formula_value_id2 is false and pfo.value_parent_id2 is not null then pfo.value_parent_id2::text
			else pfo.value_parent_id1::text
		end as value_formula_id2,
		pfo.description
		from pasture.ps_formula_operation pfo 
		left join pasture.ps_formula_variable pfv on pfo.value_formula_id1 = pfv.id 
		left join pasture.ps_formula_variable pfv1 on pfo.value_formula_id2 = pfv1.id 
		join codelists.cl_codelists cc on pfo.operation_type = cc.id 
		where pfo.formula_id = $formula_id
		order by pfo.operation_order ");

		$data = Datatables::make($result)
			->addColumn('action', function ($formula) {
				$actionHtml = "";
				$actionHtml .= '<a href="#" onclick="editFormulaOperation(' . $formula->id . ')" class="btn btn-icon btn-sm">
								<svg class="w-4 h-4 text-green-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
									<path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17v1a.97.97 0 0 1-.933 1H1.933A.97.97 0 0 1 1 18V5.828a2 2 0 0 1 .586-1.414l2.828-2.828A2 2 0 0 1 5.828 1h8.239A.97.97 0 0 1 15 2M6 1v4a1 1 0 0 1-1 1H1m13.14.772 2.745 2.746M18.1 5.612a2.086 2.086 0 0 1 0 2.953l-6.65 6.646-3.693.739.739-3.692 6.646-6.646a2.087 2.087 0 0 1 2.958 0Z"/>
								</svg>
								</a>';

				$actionHtml .= '<a href="#" onclick="deleteFormulaOperation(' . $formula->id . ')" class="btn btn-icon btn-sm">
								<span class="svg-icon svg-icon-3">
								<svg class="w-4 h-4 text-red-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 20">
								<path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M1 5h16M7 8v8m4-8v8M7 1h4a1 1 0 0 1 1 1v3H6V2a1 1 0 0 1 1-1ZM3 5h12v13a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V5Z"/>
								</svg>
								</span>
							</a>';
				return $actionHtml;
			})->rawColumns(['action'])

			->make(true);
		return $data;
	}
	public function delete($id)
	{
		$formula = Formula::find($id);
		return $formula->delete();
	}
	public function deleteOperation($id)
	{
		$formulaOperation = FormulaOperationModel::find($id);
		return $formulaOperation->delete();
	}
	public function formula1()
	{
		$formula1 = DB::select('SELECT pfo.id, pfo.operation_order, pf.name FROM pasture.ps_formula_operation pfo
            JOIN pasture.ps_formula pf ON pfo.formula_id = pf.id');
		return $formula1;
	}
}
