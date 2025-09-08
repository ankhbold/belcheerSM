<?php
namespace App\Repositories\pasture\zonePasture;

use App\Models\systemSettings\Codelist;
use App\Models\settings\LayerCodeClassify;
use App\Models\pasture\ZonePasture;
use App\Repositories\pasture\zonePasture\ZonePastureRepository;
use DataTables;
use DateTime;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class EloquentZonePastureRepository implements ZonePastureRepository
{
    public function find($id)
	{
		return ZonePasture::find($id);
	}


    public function create($input)
    {
        $zonePasture = new ZonePasture();
        $zonePasture->zone_type = @$input['zone_type'];
        $zonePasture->pasture_type = @$input['pasture_type'];
        $zonePasture->harvest_coeff_value = @$input['harvest_coeff_value'];
        $zonePasture->created_by = Auth::user()->id;
        $zonePasture->save();
        return $zonePasture;
    }

	public function all()
	{
		return ZonePasture::all();
	}
    public function editCoeff($data)
    {
        foreach ($data as $item) {
            $zonePasture = ZonePasture::query()->where('zone_type', $item['zoneType'])->where('pasture_type', $item['pastureType'])->first();
            $zonePasture->harvest_coeff_value = $item['value'];
            $zonePasture->save();
        }
        return "success";
    }

    public function editUsesPercent($data)
    {
        foreach ($data as $item) {
            $zonePasture = ZonePasture::query()->where('zone_type', $item['zoneType'])->where('pasture_type', $item['pastureType'])->first();
            $zonePasture->uses_percent = $item['value'];
            $zonePasture->save();
        }
        return "success";
    }

    public function editUseStartEndDate($data)
    {
        foreach ($data as $item) {
            $zonePasture = ZonePasture::query()->where('zone_type', $item['zoneType'])->where('pasture_type', $item['pastureType'])->first();
            $zonePasture->use_start_date = $item['start'];
            $zonePasture->use_end_date = $item['end'];
            $startDateTime = new DateTime($zonePasture->use_start_date);
            $endDateTime = new DateTime($zonePasture->use_end_date);

            $interval = $startDateTime->diff($endDateTime);

            $numberOfDays = $interval->days;

            if ($startDateTime>$endDateTime) {
                $numberOfDays = 365 - $numberOfDays;
            }

            $zonePasture->use_days = $numberOfDays + 1;

            $zonePasture->save();
        }
        return "success";
    }

    public function editSheepUnitCrop($data)
    {
        foreach ($data as $item) {
            $zonePasture = ZonePasture::query()->where('zone_type', $item['zoneType'])->where('pasture_type', $item['pastureType'])->first();
            $zonePasture->sheep_unit_crop = $item['value'];
            $zonePasture->save();
        }
        return "success";
    }
    public function editLivestocksToSheepCoeff($data)
    {
        foreach ($data as $item) {
            $codelist = Codelist::query()->where('id', $item['id'])->first();
            $codelist->inter_no = $item['value'];
            $codelist->save();
        }
        return "success";
    }

    public function getSeasonCoeff($searchData)
    {

        $edit_mode = $searchData->get('edit_mode');

        $query = DB::select("SELECT * FROM crosstab(
                      'SELECT zone_type, pasture_type, harvest_coeff_value
                       FROM pasture.ps_set_zone_pasture_type ORDER BY 1,2'
              ) AS ct(zone_type integer, winter numeric, spring numeric, summer numeric, fall numeric, summer_fall numeric, winter_spring numeric);");

        $data = DataTables::make($query)

            ->editColumn('zone_type', function ($zonePasture) {
                return DB::select("SELECT name
                    FROM codelists.cl_layer_code_classify where id = @$zonePasture->zone_type")[0]->name;
            })
            ->editColumn('winter', function ($zonePasture) use ($edit_mode) {
                $html = "";
                if($edit_mode == "true") {
                    $html .= '<input type="number" class="p-1" data-pasture-type="59" data-zone-type="' . $zonePasture->zone_type . '" value = "' . $zonePasture->winter . '">';
                } else {
                    $html = $zonePasture->winter;
                }
                return $html;
            })
            ->editColumn('summer', function ($zonePasture) use ($edit_mode) {
                $html = "";
                if($edit_mode == "true") {
                    $html .= '<input type="number" class="p-1" data-pasture-type="61" data-zone-type="' . $zonePasture->zone_type . '" value = "' . $zonePasture->summer . '">';
                } else {
                    $html = $zonePasture->summer;
                }
                return $html;
            })
            ->editColumn('spring', function ($zonePasture) use ($edit_mode) {
                $html = "";
                if($edit_mode == "true") {
                    $html .= '<input type="number" class="p-1" data-pasture-type="60" data-zone-type="' . $zonePasture->zone_type . '" value = "' . $zonePasture->spring . '">';

                } else {
                    $html = $zonePasture->spring;
                }
                return $html;
            })
            ->editColumn('summer_fall', function ($zonePasture) use ($edit_mode) {
                $html = "";
                if($edit_mode == "true") {
                    $html .= '<input type="number" class="p-1" data-pasture-type="63" data-zone-type="' . $zonePasture->zone_type . '" value = "' . $zonePasture->summer_fall . '">';

                } else {
                    $html = $zonePasture->summer_fall;
                }
                return $html;
            })
            ->editColumn('fall', function ($zonePasture) use ($edit_mode) {
                $html = "";
                if($edit_mode == "true") {
                    $html .= '<input type="number" class="p-1" data-pasture-type="62" data-zone-type="' . $zonePasture->zone_type . '" value = "' . $zonePasture->fall . '">';

                } else {
                    $html = $zonePasture->fall;
                }
                return $html;
            })
            ->editColumn('winter_spring', function ($zonePasture) use ($edit_mode) {
                $html = "";
                if($edit_mode == "true") {
                    $html .= '<input type="number" class="p-1" data-pasture-type="64" data-zone-type="' . $zonePasture->zone_type . '" value = "' . $zonePasture->winter_spring . '">';

                } else {
                    $html = $zonePasture->winter_spring;
                }
                return $html;
            })->rawColumns(['action','winter','summer', 'spring', 'fall', 'summer_fall', 'winter_spring'])
            ->make(true);

        return $data;
    }


    public function getUsesPercent($searchData)
    {

        $edit_mode = $searchData->get('edit_mode');

        $query = DB::select("SELECT * FROM crosstab(
                      'SELECT zone_type, pasture_type, uses_percent
                       FROM pasture.ps_set_zone_pasture_type ORDER BY 1,2'
              ) AS ct(zone_type integer, winter numeric, spring numeric, summer numeric, fall numeric, summer_fall numeric, winter_spring numeric);");

        $data = DataTables::make($query)

            ->editColumn('zone_type', function ($zonePasture) {
                return DB::select("SELECT name
                    FROM codelists.cl_layer_code_classify where id = @$zonePasture->zone_type")[0]->name;
            })
            ->editColumn('winter', function ($zonePasture) use ($edit_mode) {
                $html = "";
                if($edit_mode == "true") {
                    $html .= '<input type="number" class="p-1" data-pasture-type="59" data-zone-type="' . $zonePasture->zone_type . '" value = "' . $zonePasture->winter . '">';
                } else {
                    $html = $zonePasture->winter;
                }
                return $html;
            })
            ->editColumn('summer', function ($zonePasture) use ($edit_mode) {
                $html = "";
                if($edit_mode == "true") {
                    $html .= '<input type="number" class="p-1" data-pasture-type="61" data-zone-type="' . $zonePasture->zone_type . '" value = "' . $zonePasture->summer . '">';
                } else {
                    $html = $zonePasture->summer;
                }
                return $html;
            })
            ->editColumn('spring', function ($zonePasture) use ($edit_mode) {
                $html = "";
                if($edit_mode == "true") {
                    $html .= '<input type="number" class="p-1" data-pasture-type="60" data-zone-type="' . $zonePasture->zone_type . '" value = "' . $zonePasture->spring . '">';

                } else {
                    $html = $zonePasture->spring;
                }
                return $html;
            })
            ->editColumn('summer_fall', function ($zonePasture) use ($edit_mode) {
                $html = "";
                if($edit_mode == "true") {
                    $html .= '<input type="number" class="p-1" data-pasture-type="63" data-zone-type="' . $zonePasture->zone_type . '" value = "' . $zonePasture->summer_fall . '">';

                } else {
                    $html = $zonePasture->summer_fall;
                }
                return $html;
            })
            ->editColumn('fall', function ($zonePasture) use ($edit_mode) {
                $html = "";
                if($edit_mode == "true") {
                    $html .= '<input type="number" class="p-1" data-pasture-type="62" data-zone-type="' . $zonePasture->zone_type . '" value = "' . $zonePasture->fall . '">';

                } else {
                    $html = $zonePasture->fall;
                }
                return $html;
            })
            ->editColumn('winter_spring', function ($zonePasture) use ($edit_mode) {
                $html = "";
                if($edit_mode == "true") {
                    $html .= '<input type="number" class="p-1" data-pasture-type="64" data-zone-type="' . $zonePasture->zone_type . '" value = "' . $zonePasture->winter_spring . '">';

                } else {
                    $html = $zonePasture->winter_spring;
                }
                return $html;
            })->rawColumns(['winter','summer', 'spring', 'fall', 'summer_fall', 'winter_spring'])
            ->make(true);

        return $data;
    }


    public function getUseStartEndDate($searchData)
    {

        $edit_mode = $searchData->get('edit_mode');

        $query = DB::select("WITH ct1 AS (
                SELECT * FROM crosstab(
                                'SELECT zone_type, pasture_type, use_start_date
                                FROM pasture.ps_set_zone_pasture_type ORDER BY 1,2'
                              ) AS ct(zone_type integer, winter date, spring date, summer date, fall date, summer_fall date, winter_spring date)
            ),
                 ct2 AS (SELECT * FROM crosstab(
                                'SELECT zone_type, pasture_type, use_end_date
                                FROM pasture.ps_set_zone_pasture_type ORDER BY 1,2'
                          ) AS ct(zone_type integer, winter date, spring date,summer date, fall date, summer_fall date, winter_spring date))
             ,
             zone_names AS (
              SELECT id AS zone_type, name
              FROM codelists.cl_layer_code_classify
            )
            SELECT
                COALESCE(ct1.zone_type, ct2.zone_type) AS zone_type,
                ct1.winter, ct1.spring, ct1.summer, ct1.fall, ct1.summer_fall, ct1.winter_spring,
                ct2.winter AS winter_end,
                ct2.spring AS spring_end,
                ct2.summer AS summer_end,
                ct2.fall AS fall_end,
                ct2.summer_fall AS summer_fall_end,
                ct2.winter_spring AS winter_spring_end
                FROM ct1 FULL JOIN ct2 ON ct1.zone_type = ct2.zone_type;");

        $data = DataTables::make($query)


            ->editColumn('zone_type', function ($zonePasture) {
                return DB::select("SELECT name
                    FROM codelists.cl_layer_code_classify where id = @$zonePasture->zone_type")[0]->name;
            })
            ->editColumn('winter', function ($zonePasture) use ($edit_mode) {
                $html = "";
                if($edit_mode == "true") {
                    $html .= '<input type="date" class="p-1 text-sm"" data-start="true" data-pasture-type="59"  data-zone-type="' . $zonePasture->zone_type . '" value = "' . $zonePasture->winter . '">';
                } else {
                    $html = $zonePasture->winter;
                }
                return $html;
            })
            ->editColumn('summer', function ($zonePasture) use ($edit_mode) {
                $html = "";
                if($edit_mode == "true") {
                    $html .= '<input type="date" class="p-1 text-sm"" data-start="true" data-pasture-type="61" data-zone-type="' . $zonePasture->zone_type . '" value = "' . $zonePasture->summer . '">';
                } else {
                    $html = $zonePasture->summer;
                }
                return $html;
            })
            ->editColumn('spring', function ($zonePasture) use ($edit_mode) {
                $html = "";
                if($edit_mode == "true") {
                    $html .= '<input type="date" class="p-1 text-sm"" data-start="true" data-pasture-type="60" data-zone-type="' . $zonePasture->zone_type . '" value = "' . $zonePasture->spring . '">';

                } else {
                    $html = $zonePasture->spring;
                }
                return $html;
            })
            ->editColumn('fall', function ($zonePasture) use ($edit_mode) {
                $html = "";
                if($edit_mode == "true") {
                    $html .= '<input type="date" class="p-1 text-sm"" data-start="true" data-pasture-type="62" data-zone-type="' . $zonePasture->zone_type . '" value = "' . $zonePasture->fall . '">';

                } else {
                    $html = $zonePasture->fall;
                }
                return $html;
            })
            ->editColumn('winter_end', function ($zonePasture) use ($edit_mode) {
                $html = "";
                if($edit_mode == "true") {
                    $html .= '<input type="date" class="p-1 text-sm"" data-start="false" data-pasture-type="59" data-zone-type="' . $zonePasture->zone_type . '" value = "' . $zonePasture->winter_end . '">';
                } else {
                    $html = $zonePasture->winter_end;
                }
                return $html;
            })
            ->editColumn('summer_end', function ($zonePasture) use ($edit_mode) {
                $html = "";
                if($edit_mode == "true") {
                    $html .= '<input type="date" class="p-1 text-sm"" data-start="false" data-pasture-type="61" data-zone-type="' . $zonePasture->zone_type . '" value = "' . $zonePasture->summer_end . '">';
                } else {
                    $html = $zonePasture->summer_end;
                }
                return $html;
            })
            ->editColumn('spring_end', function ($zonePasture) use ($edit_mode) {
                $html = "";
                if($edit_mode == "true") {
                    $html .= '<input type="date" class="p-1 text-sm" data-start="false" data-pasture-type="60" data-zone-type="' . $zonePasture->zone_type . '" value = "' . $zonePasture->spring_end . '">';

                } else {
                    $html = $zonePasture->spring_end;
                }
                return $html;
            })
            ->editColumn('fall_end', function ($zonePasture) use ($edit_mode) {
                $html = "";
                if($edit_mode == "true") {
                    $html .= '<input type="date" class="p-1 text-sm"" data-start="false" data-pasture-type="62" data-zone-type="' . $zonePasture->zone_type . '" value = "' . $zonePasture->fall_end . '">';

                } else {
                    $html = $zonePasture->fall_end;
                }
                return $html;
            })
            ->editColumn('summer_days', function ($zonePasture) {
                $startDateTime = new DateTime($zonePasture->summer);
                $endDateTime = new DateTime($zonePasture->summer_end);

                $interval = $startDateTime->diff($endDateTime);

                $numberOfDays = $interval->days;

                $zonePasture->use_days = $numberOfDays + 1;

                return $numberOfDays + 1;
            })
            ->editColumn('winter_days', function ($zonePasture) {
                $startDateTime = new DateTime($zonePasture->winter);
                $endDateTime = new DateTime($zonePasture->winter_end);

                $interval = $startDateTime->diff($endDateTime);

                $numberOfDays = $interval->days;

                if ($startDateTime>$endDateTime) {
                    $numberOfDays = 365 - $numberOfDays;
                }

                $zonePasture->use_days = $numberOfDays + 1;

                return $numberOfDays + 1;
            })
            ->editColumn('fall_days', function ($zonePasture) {
                $startDateTime = new DateTime($zonePasture->fall);
                $endDateTime = new DateTime($zonePasture->fall_end);

                $interval = $startDateTime->diff($endDateTime);

                $numberOfDays = $interval->days;

                $zonePasture->use_days = $numberOfDays + 1;

                return $numberOfDays + 1;
            })
            ->editColumn('spring_days', function ($zonePasture) {
                $startDateTime = new DateTime($zonePasture->spring);
                $endDateTime = new DateTime($zonePasture->spring_end);

                $interval = $startDateTime->diff($endDateTime);

                $numberOfDays = $interval->days;

                return $numberOfDays + 1;

            })->rawColumns(['winter','summer', 'spring', 'fall', 'winter_end', 'summer_end', 'spring_end', 'fall_end'])
            ->make(true);

        return $data;
    }


    public function getUseDays()
    {
        $query = DB::select("SELECT * FROM crosstab(
                      'SELECT zone_type, pasture_type, use_days
                       FROM pasture.ps_set_zone_pasture_type ORDER BY 1,2'
              ) AS ct(zone_type integer, winter integer, spring integer, summer integer, fall integer, summer_fall integer, winter_spring integer);");

        $data = DataTables::make($query)

            ->editColumn('zone_type', function ($zonePasture) {
                return DB::select("SELECT name
                    FROM codelists.cl_layer_code_classify where id = @$zonePasture->zone_type")[0]->name;
            })

            ->addColumn('action', function ($OrderLocation) {
                $actionHtml = "";

                $actionHtml = "";

                $actionHtml .= '<a href="#" onclick="editOrderLocation(' . $OrderLocation->zone_type . ')" class="btn btn-icon btn-sm">
								<svg class="w-4 h-4 text-green-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
									<path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17v1a.97.97 0 0 1-.933 1H1.933A.97.97 0 0 1 1 18V5.828a2 2 0 0 1 .586-1.414l2.828-2.828A2 2 0 0 1 5.828 1h8.239A.97.97 0 0 1 15 2M6 1v4a1 1 0 0 1-1 1H1m13.14.772 2.745 2.746M18.1 5.612a2.086 2.086 0 0 1 0 2.953l-6.65 6.646-3.693.739.739-3.692 6.646-6.646a2.087 2.087 0 0 1 2.958 0Z"/>
								</svg>
							</a>';
                $actionHtml .= '<a href="#"  onclick="deleteOrderLocation(' . $OrderLocation->zone_type . ')" class="btn btn-icon btn-sm">
								<svg class="w-4 h-4 text-red-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 20">
									<path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M1 5h16M7 8v8m4-8v8M7 1h4a1 1 0 0 1 1 1v3H6V2a1 1 0 0 1 1-1ZM3 5h12v13a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V5Z"/>
								</svg>
							</a>';
                return $actionHtml;
            })->rawColumns(['action',])
            ->make(true);

        return $data;
    }


    public function getSheepUnitCrop($searchData)
    {
        $edit_mode = $searchData->get('edit_mode');

        $query = DB::select("SELECT * FROM crosstab(
                      'SELECT zone_type, pasture_type, sheep_unit_crop
                       FROM pasture.ps_set_zone_pasture_type ORDER BY 1,2'
              ) AS ct(zone_type integer, winter numeric, spring numeric, summer numeric, fall numeric, summer_fall numeric, winter_spring numeric);");

        $data = DataTables::make($query)

            ->editColumn('zone_type', function ($zonePasture) {
                return DB::select("SELECT name
                    FROM codelists.cl_layer_code_classify where id = @$zonePasture->zone_type")[0]->name;
            })
            ->editColumn('winter', function ($zonePasture) use ($edit_mode) {
                $html = "";
                if($edit_mode == "true") {
                    $html .= '<input type="number" class="p-1" data-pasture-type="59" data-zone-type="' . $zonePasture->zone_type . '" value = "' . $zonePasture->winter . '">';
                } else {
                    $html = $zonePasture->winter;
                }
                return $html;
            })
            ->editColumn('summer', function ($zonePasture) use ($edit_mode) {
                $html = "";
                if($edit_mode == "true") {
                    $html .= '<input type="number" class="p-1" data-pasture-type="61" data-zone-type="' . $zonePasture->zone_type . '" value = "' . $zonePasture->summer . '">';
                } else {
                    $html = $zonePasture->summer;
                }
                return $html;
            })
            ->editColumn('spring', function ($zonePasture) use ($edit_mode) {
                $html = "";
                if($edit_mode == "true") {
                    $html .= '<input type="number" class="p-1" data-pasture-type="60" data-zone-type="' . $zonePasture->zone_type . '" value = "' . $zonePasture->spring . '">';

                } else {
                    $html = $zonePasture->spring;
                }
                return $html;
            })
            ->editColumn('summer_fall', function ($zonePasture) use ($edit_mode) {
                $html = "";
                if($edit_mode == "true") {
                    $html .= '<input type="number" class="p-1" data-pasture-type="63" data-zone-type="' . $zonePasture->zone_type . '" value = "' . $zonePasture->summer_fall . '">';

                } else {
                    $html = $zonePasture->summer_fall;
                }
                return $html;
            })
            ->editColumn('fall', function ($zonePasture) use ($edit_mode) {
                $html = "";
                if($edit_mode == "true") {
                    $html .= '<input type="number" class="p-1" data-pasture-type="62" data-zone-type="' . $zonePasture->zone_type . '" value = "' . $zonePasture->fall . '">';

                } else {
                    $html = $zonePasture->fall;
                }
                return $html;
            })
            ->editColumn('winter_spring', function ($zonePasture) use ($edit_mode) {
                $html = "";
                if($edit_mode == "true") {
                    $html .= '<input type="number" class="p-1" data-pasture-type="64" data-zone-type="' . $zonePasture->zone_type . '" value = "' . $zonePasture->winter_spring . '">';

                } else {
                    $html = $zonePasture->winter_spring;
                }
                return $html;
            })->rawColumns(['winter','summer', 'spring', 'fall', 'summer_fall', 'winter_spring'])
            ->make(true);

        return $data;
    }


    public function getMonthlyCoeffValue($searchData)
    {
        $edit_mode = $searchData->get('edit_mode');

        $query = DB::select("SELECT * FROM crosstab(
                      'SELECT zone_type, pasture_type, harvest_coeff_value
                       FROM pasture.ps_set_zone_pasture_type ORDER BY 1,2 desc'
              ) AS ct(zone_type integer, august numeric, july numeric, june numeric);");

        $data = DataTables::make($query)

            ->editColumn('zone_type', function ($zonePasture) {
                return DB::select("SELECT name
                    FROM codelists.cl_layer_code_classify where id = @$zonePasture->zone_type")[0]->name;
            })
            ->editColumn('june', function ($zonePasture) use ($edit_mode) {
                $html = "";
                if($edit_mode == "true") {
                    $html .= '<input type="number" class="p-1" data-pasture-type="2521644" data-zone-type="' . $zonePasture->zone_type . '" value = "' . $zonePasture->june . '">';
                } else {
                    $html = $zonePasture->june;
                }
                return $html;
            })
            ->editColumn('july', function ($zonePasture) use ($edit_mode) {
                $html = "";
                if($edit_mode == "true") {
                    $html .= '<input type="number" class="p-1" data-pasture-type="2521646" data-zone-type="' . $zonePasture->zone_type . '" value = "' . $zonePasture->july . '">';
                } else {
                    $html = $zonePasture->july;
                }
                return $html;
            })
            ->editColumn('august', function ($zonePasture) use ($edit_mode) {
                $html = "";
                if($edit_mode == "true") {
                    $html .= '<input type="number" class="p-1" data-pasture-type="2521647" data-zone-type="' . $zonePasture->zone_type . '" value = "' . $zonePasture->august . '">';

                } else {
                    $html = $zonePasture->august;
                }
                return $html;
            })->rawColumns(['june','july','august'])
            ->make(true);

        return $data;
    }
    public function getLivestocksTosheepCoeff($searchData)
    {
        $edit_mode = $searchData->get('edit_mode');

        $query = DB::select("SELECT t.inter_no, t.name, t.id
                   FROM codelists.cl_codelists t
                   WHERE parent_id = 52");

        $data = DataTables::make($query)

            ->editColumn('inter_no', function ($zonePasture) use ($edit_mode) {
                $html = "";
                if($edit_mode == "true") {
                    $html .= '<input type="number" class="p-1" data-codelist="' . $zonePasture->id . '" value = "' . $zonePasture->inter_no . '">';
                } else {
                    $html = $zonePasture->inter_no;
                }
                return $html;
            })->rawColumns(['inter_no'])
            ->make(true);

        return $data;
    }


}
