<option></option>
@foreach($auLevel3 as $level)
<option value="{{$level->code}}">{{$level->legal_name}}</option>
@endforeach