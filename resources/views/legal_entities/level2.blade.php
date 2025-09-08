<option value="" disabled selected hidden>Сум сонгох</option>
@foreach(@$adminField2 as $adminField2)
<option value="{{@$adminField2->id}} ">{{@$adminField2->name}}</option>
@endforeach