<?php
namespace App\Repositories\legalEntities;

use App\Models\legal_entities\LegalEntities as legalEntities;
use App\Repositories\legalEntities\LegalEntitiesRepository;
use App\Models\profCompany\ProfCompany as ProfCompany;
use ConfigHelper;
use DB;
use DataTables;
use Yajra\DataTables\Html\Builder;
use Illuminate\Support\Facades\Auth;

class EloquentLegalEntitiesRepository implements LegalEntitiesRepository
{

	public function find($id)
	{
		return legalEntities::find($id);
	}

	public function all()
	{
		return legalEntities::all();
	}

	public function create($input)
	{
		$legalEntities = new LegalEntities;
		if (@$input['legal'] == 'person_type') {
			$legalEntities->type = @$input['type'];
			$legalEntities->first_name = @$input['first_name'];
			$legalEntities->name = @$input['name'];
			$legalEntities->person_register = @$input['person_register'];
			$legalEntities->gender = @$input['gender'];
			$legalEntities->date_of_birth = @$input['date'];
			$legalEntities->email_address = @$input['e_mail'];
			$legalEntities->mobile_phone = @$input['phone'];
			// $legalEntities->valid_from = @$input['address'];
			$legalEntities->address_au_level1 = @$input['admin_unit1'];
			$legalEntities->address_au_level2 = @$input['admin_unit2'];
			$legalEntities->address_au_level3 = @$input['admin_unit3'];
			$legalEntities->address_street_name = @$input['street_name'];
			// $legalEntities->address_building_no = @$input['building_no'];
			$legalEntities->address_apartment_no = @$input['apartment_number'];
			$legalEntities->address_entrance_no = @$input['entrance_number'];
			$legalEntities->address_khaskhaa = @$input['khaskhaa'];
			$legalEntities->address_town_or_local_name = @$input['town_local_name'];
			$legalEntities->country = @$input['countries'];
			$legalEntities->created_by = Auth::user()->id;
		} else if (@$input['legal'] == 'company_type') {
			$legalEntities->type = @$input['company_type'];
			$legalEntities->name = @$input['company_name'];
			$legalEntities->person_register = @$input['company_register'];
			$legalEntities->email_address = @$input['company_email'];
			$legalEntities->website = @$input['company_website'];
			$legalEntities->mobile_phone = @$input['company_phone'];
			$legalEntities->contact_surname = @$input['contact_person_surname'];
			$legalEntities->contact_first_name = @$input['contact_person_firstname'];
			$legalEntities->contact_position = @$input['contact_person_position'];
			$legalEntities->bank = @$input['company_bank'];
			$legalEntities->bank_account_no = @$input['bank_account_number'];
			$legalEntities->created_by = Auth::user()->id;
		}

		$legalEntities->save();

		return $legalEntities;
	}

	public function update($id, $input)
	{

		$legalEntities = legalEntities::find($id);
		if (@$input['legal'] == 'person_type') {
			$legalEntities->type = @$input['type'];
			$legalEntities->first_name = @$input['first_name'];
			$legalEntities->name = @$input['name'];
			$legalEntities->person_register = @$input['person_register'];
			$legalEntities->gender = @$input['gender'];
			$legalEntities->date_of_birth = @$input['date'];
			$legalEntities->email_address = @$input['e_mail'];
			$legalEntities->mobile_phone = @$input['phone'];
			// $legalEntities->valid_from = @$input['address'];
			$legalEntities->address_au_level1 = @$input['admin_unit1'];
			$legalEntities->address_au_level2 = @$input['admin_unit2'];
			$legalEntities->address_au_level3 = @$input['admin_unit3'];
			$legalEntities->address_street_name = @$input['street_name'];
			// $legalEntities->address_building_no = @$input['building_no'];
			$legalEntities->address_apartment_no = @$input['apartment_number'];
			$legalEntities->address_entrance_no = @$input['entrance_number'];
			$legalEntities->address_khaskhaa = @$input['khaskhaa'];
			$legalEntities->address_town_or_local_name = @$input['town_local_name'];
			$legalEntities->country = @$input['countries'];
			$legalEntities->updated_by = Auth::user()->id;
		} else if (@$input['legal'] == 'company_type') {
			$legalEntities->type = @$input['company_type'];
			$legalEntities->name = @$input['company_name'];
			$legalEntities->person_register = @$input['company_register'];
			$legalEntities->email_address = @$input['company_email'];
			$legalEntities->website = @$input['company_website'];
			$legalEntities->mobile_phone = @$input['company_phone'];
			$legalEntities->contact_surname = @$input['contact_person_surname'];
			$legalEntities->contact_first_name = @$input['contact_person_firstname'];
			$legalEntities->contact_position = @$input['contact_person_position'];
			$legalEntities->bank = @$input['company_bank'];
			$legalEntities->bank_account_no = @$input['bank_account_number'];
			$legalEntities->updated_by = Auth::user()->id;

		}

		$legalEntities->save();

		return $legalEntities;
	}

	public function getDatatableList($searchData)
	{
		$user = auth()->user();
		$register = mb_strtolower($user->register, 'UTF-8');
	
		$legalEntities = legalEntities::select('*');
	
		if ($user->role != 1) {
			// Админ биш бол зөвхөн өөрийн регистртэй таарсан мэдээллийг харуулна
			$legalEntities->whereRaw('LOWER(person_register) = ?', [$register]);
		}
		
		$qry = $legalEntities;

		$data = Datatables::make($qry)
			->filter(function ($qry) use ($searchData) {
				if (@$searchData->get('legalEntities_search') && $searchData->get('legalEntities_search') != null) {
					$qry->whereRaw('LOWER(bs_person.name) ilike ?', array('%' . mb_strtolower($searchData->get('legalEntities_search')) . '%'));
				}
				if (@$searchData->get('legalEntities_code') && $searchData->get('legalEntities_code') != null) {
					$searchTerm = '%' . mb_strtolower($searchData->get('legalEntities_code')) . '%';
					$qry->whereRaw('LOWER(bs_person.person_register) ILIKE ?', [$searchTerm]);
				}
				if (@$searchData->get('legalEntities_type') && $searchData->get('legalEntities_type') != null) {
					$legalEntitiesType = $searchData->get('legalEntities_type');
					if ($legalEntitiesType == 1) {
						$qry->whereBetween('bs_person.type', [2702, 2704]);
					} elseif ($legalEntitiesType == 2) {
						$qry->whereBetween('bs_person.type', [2003, 2007]);
					}
				}
			})
			->editColumn('created_at', function ($legalEntities) {
				return @$legalEntities->created_at;
			})
			->editColumn('type', function ($legalEntities) {
				return @$legalEntities->personType->name;
			})
			->editColumn('type_code', function ($legalEntities) {
				return @$legalEntities->type;
			})
			->editColumn('address', function ($legalEntities) {
				return @$legalEntities->address_street_name . ' ' . @$legalEntities->address_neighbourhood . ' ' . @$legalEntities->address_khashaa . ' ' . @$legalEntities->address_building_no . ' ' . @$legalEntities->address_apartment_no;
			})
			->editColumn('name', function ($legalEntities) {
				return @$legalEntities->name . ' ' . @$legalEntities->first_name;
			})
			->editColumn('person_register', function ($legalEntities) {
				return @$legalEntities->person_register;
			})
			->editColumn('phone', function ($legalEntities) {
				return @$legalEntities->mobile_phone;
			})
			->addColumn('action', function ($legalEntities) {
				$actionHtml = "";

				$actionHtml = "";

				$actionHtml .= '<a href="#" onclick="editLegalEntitiesType(' . $legalEntities->person_id . ')" class="btn btn-icon btn-sm">
									<svg class="w-4 h-4 text-green-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
										<path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17v1a.97.97 0 0 1-.933 1H1.933A.97.97 0 0 1 1 18V5.828a2 2 0 0 1 .586-1.414l2.828-2.828A2 2 0 0 1 5.828 1h8.239A.97.97 0 0 1 15 2M6 1v4a1 1 0 0 1-1 1H1m13.14.772 2.745 2.746M18.1 5.612a2.086 2.086 0 0 1 0 2.953l-6.65 6.646-3.693.739.739-3.692 6.646-6.646a2.087 2.087 0 0 1 2.958 0Z"/>
									</svg>
								</a>';
				$actionHtml .= '<a href="#" onclick="deleteLegalEntitiesType(' . $legalEntities->person_id . ')" class="btn btn-icon btn-sm">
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
		$legalEntities = legalEntities::find($id);

		return $legalEntities->delete();
	}

	public function personSearch($input)
	{
		$profCompannies = ProfCompany::all();
		
		$qry = legalEntities::selectRaw("person_id, type, person_register, first_name as first_name, email_address, mobile_phone, name as name")->whereNotIn('person_id', $profCompannies->pluck('prof_company_id')->toArray());
		$qry->whereRaw("LOWER(person_register) like ?", array('%' . mb_strtolower($input['query']) . '%'));
		$qry->orWhereRaw("LOWER(name) like ?", array('%' . mb_strtolower($input['query']) . '%'));
		$qry->orderBy('name', 'asc');

		return $qry->get();
	}

	public function searchByRegister($query)
	{
		return LegalEntities::where('person_register', 'LIKE', '%' . $query . '%')->get();
	}
	
	public function legalEntitiesByProfCompanyId($prof_company_id)
    {
		$legalEntities = LegalEntities::where('person_id', $prof_company_id)->first();

        return $legalEntities;
    }
	
}