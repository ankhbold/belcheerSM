<?php

namespace App\Http\Controllers\waterLand;

use DB;
use Illuminate\Routing\Controller as BaseController;
use \View as View;
use Illuminate\Http\Request;
use App\Models\baseLayers\BaseLayers as BaseLayersModel;
use Illuminate\Http\JsonResponse;
use App\Repositories\waterLand\WaterLandRepository as waterLand;
use App\Repositories\baseLayers\BaseLayersRepository as BaseLayersRepository;
use \Response as Response;
use \Validator as Validator;


class WaterLandController extends BaseController
{
    public $restful = true;
    protected $view_path;

    public function __construct(waterLand $waterLand, baseLayersRepository $baseLayersRepository)
    {
        $this->view_path = "waterLand";
        $this->waterLand = $waterLand;
        $this->baseLayersRepository = $baseLayersRepository;
    }

    public function index(Request $request)
    {
        $searchQuery = $request->input('search');
        $waterLand = $this->waterLand->searchWaterLand($searchQuery);

        return view($this->view_path . '.index', compact('waterLand'));
    }

    public function create()
    {

        $geo_type =$this->waterLand->geoType();
        $data['geo_type'] = $geo_type;

        return View::make($this->view_path . '.add', $data);
    }

    public function store(Request $request)
    {
        $input = $request->input();
        $success = false;
        $returnResponse = null;
        $validator = Validator::make($input, BaseLayersModel::rules());
        $waterLand = $this->waterLand->create($input);

        return response()->json($returnResponse);
    }
    
    public function getGeometryById($id)
    {
        return $this->baseLayersRepository->getGeometryById($id);
    }

    public function edit($id)
    {
        $waterLand = $this->waterLand->find($id);
        $geo_type = $this->waterLand->geoType();
        $data['geo_types'] = $geo_type;
        $data['id'] = $id;
        if (!$waterLand) {
            abort(404);
        }

        return view($this->view_path . '.edit', compact('waterLand'), $data);
    }


    public function editStore(Request $request)
    {
        $input = $request->input();
        $rules = [
        ];

        $validator = Validator::make($input, $rules);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => 'Validation failed'], 422);
        }
        $id = $request->input('id');

        $success = $this->waterLand->update($request, $id);

        $returnResponse = ['status' => $success];

        return response()->json($returnResponse);
    }

    public function destroy($id)
    {
        $status = $this->waterLand->delete($id);

        return response()->json($status);
    }

    public function getListData(Request $request)
    {
        return $this->waterLand->getDatatableList($request);
    }
    public function show($id)
    {
        $waterLand = $this->waterLand->find($id);
        $data['view_path'] = $this->view_path;
        $data['waterLand'] = $waterLand;

        return View::make($this->view_path.'.index', $data);
    }
}
