<?php

namespace parcel;

use parcel\ParcelNote as ParcelNote;
use parcel\ParcelNoteComment as ParcelNoteComment;
use parcel\Parcel;
use codelists\Aulevel;
use codelists\Codelists;
use parcel\ParcelNoteDoc as ParcelNoteDoc;
use agrDocument\Document as Document;
use Illuminate\Support\Facades\URL;
use \Session as Session;
use ConfigHelper;
use Config;
use DB;
use DataTables;
use Yajra\DataTables\Html\Builder;
use Illuminate\Support\Facades\Auth;

class EloquentParcelNoteRepository implements ParcelNoteRepository
{

	public function find($id)
	{
		return ParcelNote::find($id);
	}

	public function getNoteDocById($id)
	{
		$parcelNoteDoc = @DB::select("select apn.id, ad.id as doc_id, ad.name, apn.description, apn.parcel_id, ad.id doc_id, ad.file_url from agrgis.agr_parcel_note apn 
		left join agrgis.agr_note_document and2 on apn.id = and2.agr_note_id 
		left join agrgis.agr_document ad on and2.agr_document_id = ad.id
		where apn.id = $id");
		
		return $parcelNoteDoc;
	}

	public function getNoteDocDeleteByDocId($doc_id)
	{		
		$doc = Document::find($doc_id);
		if($doc)
		{
			$file_url = ($doc->file_url);
			if(is_file($file_url))
			{
				unlink($file_url); 
			}
			
			DB::table('agrgis.agr_note_document')->where('agr_document_id', $doc_id)->delete();
			DB::table('agrgis.agr_document')->where('id', $doc_id)->delete();
		}
	}

	public function all()
	{
		return ParcelNote::all();
	}

	public function create($input, $file)
	{
		//dd($input);
		$parcelNote = new ParcelNote;
		$season_id = Session::get('working_season');
		$parcelNote->season_id = $season_id->id;
		$parcelNote->description = @$input['description'];
		$parcelNote->note_type = @$input['note_type'];
		$parcelNote->x_coordinate = @$input['cordinate'];
		$parcelNote->y_coordinate = @$input['cordinatey'];
		$parcelNote->sent_date = @$input['send_date'];
		$parcelNote->save();

		if(@$file['files'])
        {	
			// dd($file);
			foreach ($file['files'] as $key => $value)
			{
				$fileNameWithExt = $value->getClientOriginalName();
				$fileName = pathinfo($fileNameWithExt, PATHINFO_FILENAME);
				$file_extension = $value->getClientOriginalExtension();
				
				$set_filename = "note_doc_" . $parcelNote->id."_".$key.".".$file_extension;
				$value->move('images/note_images', $set_filename);
				$doc_url = URL::to('images/note_images') . '/' . $set_filename;
				$file_url = 'images/note_images/'.$set_filename;

				$image = new Document;
				$image->name = $set_filename;
				$image->file_url = $doc_url;
				$image['file_url'] = $file_url;
				$image->save();

				$parcelNoteDocument= new ParcelNoteDoc;
				$parcelNoteDocument['agr_document_id'] = $image->id;
				$parcelNoteDocument['agr_note_id'] = $parcelNote->id;
				$parcelNoteDocument->save();
			}	
			
		}
		
		return $parcelNote;
	}
	public function update($id, $input, $file)
	{
		$parcelNote = ParcelNote::find($id);
		$parcelNote->note_type = @$input['note_type_code'];
		$parcelNote->description = @$input['edit_description'];
		$parcelNote->sent_date = @$input['send_date'];
		$parcelNote->x_coordinate = @$input['cordinate_x'];
		$parcelNote->y_coordinate = @$input['cordinate_y'];
		$parcelNote->save();
		
		if(@$file['files'])
		{
			foreach ($file['files'] as $key => $value)
			{							
				$fileNameWithExt = $value->getClientOriginalName();
				$fileName = pathinfo($fileNameWithExt, PATHINFO_FILENAME);
				$file_extension = $value->getClientOriginalExtension();
				
				$set_filename = "note_doc_" . $parcelNote->id."_".$key.".".$file_extension;
				$value->move('images/note_images', $set_filename);
				$doc_url = URL::to('images/note_images') . '/' . $set_filename;
				$file_url = 'images/note_images/'.$set_filename;

				$image = new Document;
				$image->name = $set_filename;
				$image->file_url = $doc_url;
				$image['file_url'] = $file_url;
				$image->save();

				$parcelNoteDocument= new ParcelNoteDoc;
				$parcelNoteDocument['agr_document_id'] = $image->id;
				$parcelNoteDocument['agr_note_id'] = $parcelNote->id;
				$parcelNoteDocument->save();
			}
		}

		return $parcelNote;
	}

	public function getDatatableList($searchData)
	{
		$parcelNote = ParcelNote::select('*');
		$qry = $parcelNote;
		$data = Datatables::make($qry)

			->filter(function ($qry) use ($searchData) {
				if (@$searchData->get('search_description') && $searchData->get('search_description') != null) {
					$qry->whereRaw('LOWER(agr_parcel_note.description) like ?', array('%' . mb_strtolower($searchData->get('search_description')) . '%'));
				}
				if (@$searchData->get('search_id') && $searchData->get('search_id') != null) {
					$qry->where('agr_parcel_note.id',  $searchData->get('search_id'));
				}
			})
			->editColumn('is_active', function ($parcelNote) {
				if ('is_active' == true) {
					return 'Тийм';
				} else {
					return 'Үгүй';
				}
			})
			->editColumn('culType', function ($parcelNote) {
				return @$parcelNote->Type->name;
			})
			->editColumn('parcel_id', function ($variety) {
				return @$variety->parcel->address_streetname;
			})
			->addColumn('action', function ($parcelNote) {
				$actionHtml = "";

				$actionHtml .= '<a href="#" onclick="editParcelNote(' . $parcelNote->id . ')" class="btn btn-icon  btn-sm me-1">
								  <img src="/images/logos/edit.png" class="h-4 w-4" alt="Avatar">
							</a>';
				$actionHtml .= '<a href="#" onclick="deleteParcelNote(' . $parcelNote->id . ')" class="btn btn-icon  btn-sm">

                                <img src="/images/logos/trash.png" class="h-4 w-4" alt="Avatar">
							</a>';
				return $actionHtml;
			})->rawColumns(['action',])
			->make(true);
		return $data;
	}

	public function delete($id)
	{
		$returnStatus = true;
    	$returnMessage = '';
		if(ParcelNote::find($id))
		{
			$pre_doc = @DB::select("select * from agrgis.agr_note_document atd 
			where atd.agr_note_id = $id");	
				
			if(count($pre_doc)>0){
				$doc_id = $pre_doc[0]->agr_document_id;
				
				@DB::select("delete from agrgis.agr_note_document where agr_note_id = $id");
				@DB::select("delete from agrgis.agr_document where id = $doc_id");
			}
			
			$parcelNote = ParcelNote::find($id);

			$parcelNote->delete();
			$returnStatus = true;
    		$returnMessage = 'Тэмдэглэл утгагдлаа';
		}
		else{
			$returnStatus = false;
    		$returnMessage = 'Устгах тэмдэглэл олдсонгүй';
		}
		return array('status' => $returnStatus, 'message' => $returnMessage);
	}

	public function getJsonDataById($id)
	{
		$parcelNote = @DB::select("select bu.*, public.st_asgeojson(geometry) as geom, cl.fill_color, cl.boundary_color from ghg_main.ghg_object_geom bu join ParcelNote.cl_ParcelNote cl on bu.object_purpose_type = cl.id where bu.id = $id")[0];

		return $parcelNote;
	}

	public function getNotesData()
	{
		$result = @DB::select("select dd.fill_color, dd.boundary_color, dd.image_url, '['|| st_x(st_transform(apn.geometry, 3857))|| ',' || st_y(st_transform(apn.geometry, 3857)) ||']' as geom_center, apn.id, apn.parcel_id, apn.note_date, apn.description note_desc, apn.note_type, dd.name note_type_desc, apn.x_coordinate, apn.y_coordinate, 
		ap.cad_parcel_id, ap.field_name, ap.address_streetname, st_asgeojson(apn.geometry) json_geometry, apn.geometry from agrgis.agr_parcel_note apn 
		left join agrgis.agr_parcel ap on apn.parcel_id = ap.id 
		join (select * from codelists.cl_codelists cc where cc.parent_id = ".Config::get('codelists.codelist')['note_type_parent_id'].") dd on apn.note_type = dd.id
		order by apn.created_at desc");

		return $result;
	}

}
