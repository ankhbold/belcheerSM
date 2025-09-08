<?php

namespace App\Http\Controllers;

//repo
use App\Repositories\map\MapRepository as mapRepo;

//model
use App\Models\settings\LayerType as LayerType;
use App\Models\systemSettings\Menu as Menu;

use Illuminate\Http\Request;
use \Response as Response;
use Illuminate\Routing\Controller as BaseController;
// use \Illuminate\Support\Facades\DB;
use \Session;

class WebController extends BaseController
{
    public function __construct(mapRepo $mapRepo)
    {
        $this->mapRepo = $mapRepo;
    }
    public function refreshLayers() {
        Session::forget('layers');
        return redirect()->action('WebController@home');
    }

    public function home(Request $request)
    {
        $menus = null;
        $user = null;
        $layers = null;
        $data = [];
        $this->refreshLayers();
        if (Session::has('layers') && sizeof(Session::get('layers')) > 0) {
            $layers = Session::get('layers');
        } else {
            $result = $this->mapRepo->getLayers();
            $layers = $result['data']['layers'];
            Session::put('layers', @$layers);
        }

        if (session('user') != null) {
            $user_id = session('user')['id'];
            $user =  session('user');

            // if (Session::has('menus') && sizeof(Session::get('menus')) > 0) {
            //     $menus = Session::get('menus');
            // } else {
            $params = [
                "user_id" => $user_id,
            ];
            $result = $this->mapRepo->getMenus($params);
            $menus = $result['data']['menus'];
            Session::put('menus', @$menus);
            // }
        }
        $data['user'] = $user;
        $data['layers'] = $layers;
        $data['menus'] = $menus;

        return view('home', $data);
    }

    public function getGeomInfo(Request $request)
    {
        $input = $request->input();
        $returnStatus = true;
        $returnMessage = 'Амжилттай';
        $data = [];

        $result = $this->mapRepo->getGeomInfo($input);

        $data = $result['data'];

        return response()->json(array('status' => $returnStatus, 'message' => $returnMessage, 'data' => $data));
    }

    public function getLayerStyles(Request $request)
    {
        $input = $request->input();
        $returnStatus = true;
        $returnMessage = 'Амжилттай';
        $data = [];

        $result = $this->mapRepo->getLayerStyles($input);

        return response()->json($result);
    }
}
