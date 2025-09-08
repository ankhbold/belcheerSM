<?php

namespace App\Http\Controllers\baseLayers;

use Illuminate\Routing\Controller;
use \View as View;
use \Validator as Validator;
use Illuminate\Http\Request;
use App\Repositories\baseLayers\BaseLayersRepository as BaseLayersRepository;
use App\Models\baseLayers\BaseLayers as BaseLayerModel;
use App\Models\settings\LayerCodeClassify;

class BaseLayersController extends Controller
{
    public $restful = true;
    protected $view_path;

    public function __construct(BaseLayersRepository $baseLayersRepository)
    {
        $this->view_path = "base_layers";
        $this->baseLayersRepository = $baseLayersRepository;
    }

    public function index()
    {
        return View::make($this->view_path . '.index');
    }

    public function create()
    {
        return View::make($this->view_path . '.add');
    }

    public function getListData(Request $request){
        return $this->baseLayersRepository->getDataTableList($request);
    }

    public function getLayerTypes(Request $request){
        return $this->baseLayersRepository->getLayerTypes();
    }
    public function getLayerCodeClassify(Request $request){
        if ($request->layer_type_id != '') {
            return $this->baseLayersRepository->getLayerCodeClassify($request->layer_type_id);
        }
        return $this->baseLayersRepository->getLayerCodeClassify(0);
    }
    public function getStatByAimag(Request $request){
        return $this->baseLayersRepository->getStatByAimag($request);
    }
    public function getStatBySum(Request $request, $id){
        return $this->baseLayersRepository->getStatBySum($id);
    }
    
    public function getGeometryById($id)
    {
        return $this->baseLayersRepository->getGeometryJSONById($id);
    }

    public function getLegendStyle($id)
    {
        $layers = LayerCodeClassify::where('layer_type_id', $id)
            ->where('is_active', true) 
            ->get(['id', 'layer_type_id', 'fill_color', 'boundary_color', 'boundary_width', 'opacity', 'name']);

        if ($layers->isNotEmpty()) {
            $styles = $layers->map(function ($layer) {
                return [
                    'id' => $layer->id,
                    'layer_type_id' => $layer->layer_type_id,
                    'fill_color' => $layer->fill_color,
                    'boundary_color' => $layer->boundary_color,
                    'boundary_width' => $layer->boundary_width,
                    'opacity' => $layer->opacity,
                    'name' => $layer->name,
                ];
            });

            return response()->json([
                'success' => true,
                'layer_id' => $id,
                'styles' => $styles,
            ]);
        }

        return response()->json(['success' => false, 'message' => 'No styles found for the specified layer type.']);
    }

}
