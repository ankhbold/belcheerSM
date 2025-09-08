<?php namespace parcel;

interface ParcelRepository {

    public function all();
    
    public function find($id);
}