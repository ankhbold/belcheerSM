<?php namespace parcel;

interface ParcelNoteRepository {

    public function all();
    
    public function find($id);

    public function create($request, $file);

    public function update($id, $input, $file);

}