<?php

namespace App\Http\Controllers\pasture;

use Illuminate\Routing\Controller;
use \View as View;
use \Validator as Validator;
use Illuminate\Http\Request;
use App\Models\pasture\ZonePasture;
use App\Repositories\pasture\zonePasture\ZonePastureRepository;

class ZonePastureController extends Controller
{
    public $restful = true;
    protected $view_path;

    public function __construct(ZonePastureRepository $zonePastureRepository)
    {
        $this->view_path = "zone_pasture";
        $this->zonePastureRepository = $zonePastureRepository;
    }

    public function index()
    {
        return View::make($this->view_path . '.index');
    }

    public function create()
    {
        return View::make($this->view_path . '.add');
    }

    public function editSeason(Request $request)
    {
        $seasonData = $this->zonePastureRepository->editCoeff($request->get("data"));

        $returnResponse = [
            "status" => $seasonData,
        ];
        return $returnResponse;
    }

    public function editUsesPercent(Request $request)
    {
        $seasonData = $this->zonePastureRepository->editUsesPercent($request->get("data"));
        $returnResponse = [
            "status" => $seasonData,
        ];
        return $returnResponse;
    }

    public function editUseStartEndDate(Request $request)
    {
        $seasonData = $this->zonePastureRepository->editUseStartEndDate($request->get("data"));
        $returnResponse = [
            "status" => $seasonData,
        ];
        return $returnResponse;
    }

    public function editSheepUnitCrop(Request $request)
    {
        $seasonData = $this->zonePastureRepository->editSheepUnitCrop($request->get("data"));
        $returnResponse = [
            "status" => $seasonData,
        ];
        return $returnResponse;
    }

    public function editLivestocksToSheepCoeff(Request $request)
    {
        $seasonData = $this->zonePastureRepository->editLivestocksToSheepCoeff($request->get("data"));
        $returnResponse = [
            "status" => $seasonData,
        ];
        return $returnResponse;
    }

    public function store(Request $request)
    {
        $input = $request->input();
        $success = false;

        $validator = Validator::make($input, ZonePasture::rules());
        if($validator->fails()){
            $success = false;
        }else{
            $zonePastureRepository = $this->zonePastureRepository->create($input);

            if($zonePastureRepository){
                $success = true;
            }
        }

        $returnResponse = array("status" => $success);
        return $returnResponse;
    }

    public function getSeasonCoeff(Request $request){
        return $this->zonePastureRepository->getSeasonCoeff($request);
    }

    public function getUsesPercent(Request $request){
        return $this->zonePastureRepository->getUsesPercent($request);
    }
    public function getUseStartEndDate(Request $request){
        return $this->zonePastureRepository->getUseStartEndDate($request);
    }

    public function getUseDays(Request $request){
        return $this->zonePastureRepository->getUseDays($request);
    }
    public function getSheepUnitCrop(Request $request){
        return $this->zonePastureRepository->getSheepUnitCrop($request);
    }
    public function getMonthlyCoeffValue(Request $request){
        return $this->zonePastureRepository->getMonthlyCoeffValue($request);
    }

    public function getLivestocksToSheepCoeff(Request $request) {
        return $this->zonePastureRepository->getLivestocksTosheepCoeff($request);
    }
}
