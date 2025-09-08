<?php

namespace App\Http\Controllers\formula;

use Illuminate\Routing\Controller;
use \View as View;
use \Validator as Validator;
use Illuminate\Http\Request;
use App\Repositories\formula\FormulaRepository as Formula;
use App\Models\formula\Formula as formulaModel;
use App\Models\pasture\CapacityLayerMap;
use App\Models\baseLayers\BaseLayers;
use App\Models\systemSettings\Codelist as Codelists;
use App\Models\formula\FormulaOperation as FormulaOperation;
use App\Models\formula\FormulaVariable as FormulaVariable;
use App\Repositories\pasture\CapacityLayerMapRepository as capacityLayerMapRepo;
use App\Repositories\baseLayers\BaseLayersRepository as baseLayersRepo;
use App\Repositories\systemSettings\codelist\EloquentCodelistRepository as CodelistRepo;
use Illuminate\Support\Facades\Auth;
use DB;
use \Response as Response;

class FormulaController extends Controller
{
    public $restful = true;
    protected $view_path;

    public function __construct(formula $formula, Codelists $codelist, FormulaOperation $operation, CodelistRepo $codelistRepo)
    {
        $this->view_path = "formula";
        $this->formula = $formula;
        $this->codelist = $codelist;
        $this->operation = $operation;
        $this->codelistRepo = $codelistRepo;
    }

    public function index()
    {
        return View::make($this->view_path . '.index');
    }

    public function create()
    {
        return View::make($this->view_path . '.add');
    }
    public function ordercreate()
    {
        $id = 1;
        $operation = $this->codelistRepo->findByParentId(1);
        $formulaOperation = $this->codelistRepo->findByParentId(12);
        $formulaValue = $this->formula->findOperation($id);
        $formulaVariable = FormulaVariable::all();
        $formula1 = $this->formula->formula1();
        $data['formula1'] = $formula1;
        $data['formulaValue'] = $formulaValue;
        $data['formulaVariable'] = $formulaVariable;
        $data['formulaOperation'] = $formulaOperation;
        $data['operation'] = $operation;
        return View::make($this->view_path . '.order_add', $data);
    }

    public function order(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, FormulaOperation::rules());
        if ($validator->fails()) {
            $response = array(
                'status' => 'error',
                'msg' => trans('messages.error_required_value_null')
            );
        } else {
            $this->formula->addOperation($input);
            $response = array(
                'status' => 'success',
                'msg' => trans('messages.success_save')
            );
        }
        return response()->json($response);
    }
    public function general()
    {
        return View::make($this->view_path . '.general');
    }
    public function edit($id)
    {
        $formula = $this->formula->findOperate($id);
        $formulaOperation = $this->codelistRepo->findByParentId(12);
        $formulaVariable = FormulaVariable::all();
        $formula_Operation = FormulaOperation::all();
        $data['formulaVariable'] = $formulaVariable;
        $data['$formula_Operation'] = $formula_Operation;
        $data['formula'] = $formula;
        $data['formulaOperation'] = $formulaOperation;

        return View::make($this->view_path . '.operation_edit', $data);
    }

    public function editDetails($id)
    {
        $formula = formulaModel::find($id);
        $data['formula'] = $formula;
        return View::make($this->view_path . '.tab', $data);
    }
    public function destroy($id)
    {
        $status = $this->formula->delete($id);
        return response()->json($status);
    }
    public function show($id)
    {
        return View::make($this->view_path . '.general');
    }
    public function OperationDestroy($id)
    {
        $status = $this->formula->deleteOperation($id);
        return response()->json($status);
    }

    public function store(Request $request)
    {
        $input = $request->input();
        $success = false;
        $validator = Validator::make($input, formulaModel::rules());
        if ($validator->fails()) {
            $success = false;
        } else {
            $formula = $this->formula->create($input);
            if ($formula) {
                $success = true;
            }
        }
        $returnResponse = array("status" => $success);
        return $returnResponse;
    }
    public function update(Request $request, $id)
    {
        $input = $request->input();
        $success = false;
        $validator = Validator::make($input, FormulaOperation::rules());
        if ($validator->fails()) {
            $success = false;
        } else {
            $formula = $this->formula->updateOperation($id, $input);
            if ($formula) {
                $success = true;
            }
        }

        $returnResponse = array("status" => $success);
        return $returnResponse;
    }

    public function getListData(Request $request)
    {
        return $this->formula->getDataTableList($request);
    }
    public function getListOrderData(Request $request)
    {
        return $this->formula->getDatatableListFormulaOperation($request);
    }
    public function getListVariableData(Request $request)
    {
        return $this->formula->getDatatableVariableList($request);
    }
}
