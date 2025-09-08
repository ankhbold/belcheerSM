<link href="https://cdn.jsdelivr.net/npm/tom-select/dist/css/tom-select.css" rel="stylesheet" />
<script src="https://cdn.tailwindcss.com"></script>
<div class="flex items-center gap-2 w-full">
    <div class="relative fv-row w-1/2">
        <label for="last-name" class="block mb-2 text-sm font-medium text-gray-900">{{trans('display.general_first_name')}}</label>
        <input type="text" autocomplete="off" id="last-name" name="lastname" readonly class="bg-white shadow border-0 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5" value="{{$staff_info->name}}" placeholder="Овог" />
    </div>
    <div class="relative fv-row w-1/2 ml-2">
        <label for="first-name" class="block mb-2 text-sm font-medium text-gray-900">{{trans('display.general_name')}}</label>
        <input type="text" autocomplete="off" id="first-name" name="firstname" readonly class="block pr-2 py-2.5 pl-4 text-sm text-gray-900 rounded-lg bg-white shadow border-0 focus:ring-lime-500 focus:border-lime-500" value="{{$staff_info->first_name}}" placeholder="Нэр" />
    </div>
</div>
<div class="w-full">
    <label for="mobile-name" class="block mt-2 mb-2 text-sm font-medium text-gray-900">{{trans('display.general_phone_number')}}</label>
    <input type="number" autocomplete="off" id="mobile-phone" name="phone" class="bg-white shadow border-0 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5" value="{{@$staff_info->mobile_phone}}" maxlength="8" title="Утасны дугаараа шалгана уу!" placeholder="Утасны дугаар" />
</div>
 <?php if ($staff_user_info == null) : ?> 
<div class="w-full">
    <label class="inline-block text-sm text-gray-600">{{trans('display.Select_User_Rights')}}</label>
    <div class="relative flex w-full">
        <select id="roles_id" name="roles_id" class="bg-white shadow border-0 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 focus:border-0 block w-full p-2.5" required="" value="">
            <option value="" disabled selected hidden>{{trans('display.Choose_the_right')}}</option>
            @foreach ($roles as $role)
            <option value="{{ $role->role_id }}">{{ $role->name }}</option>
            @endforeach       
        </select>
    </div>

</div>
   
<div class="w-full">
    <label for="e-mail" class="block mt-2 mb-2 text-sm font-medium text-gray-900">{{trans('display.Email')}}</label>
    <input type="text" autocomplete="off" id="e-mail" name="email" class="bg-white shadow border-0 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5" value="" required="" placeholder="Цахим шуудан" />
</div>

<div class="w-full">
    <label for="name" class="block mt-2 mb-2 text-sm font-medium text-gray-900">{{trans('display.Login_name')}}</label>
    <input type="text" autocomplete="off" id="create-username" name="username" class="bg-white shadow border-0 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5" value="" placeholder="Системд нэвтрэх нэр" />
</div>
<div class="w-full">
    <label for="name" class="block mt-2 mb-2 mt-2 text-sm font-medium text-gray-900">{{trans('display.general_password')}}</label>
    <input type="password" autocomplete="off" name="password" id="password" class=" bg-white shadow border-0 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5" placeholder="Нууц үг" value="" minlength="6" title="6-аас дээш тэмдэгт ашиглана уу!">
</div>
<div class="w-full">
    <label for="name" onkeyup="passwordValidate()" class="block mt-2 mb-2 mt-2 text-sm font-medium text-gray-900">{{trans('display.Repeat_password')}}</label>
    <input type="password" autocomplete="off" id="password-confirm" name="password-confirm" class="bg-white shadow border-0 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5" placeholder="Нууц үг давтах" value="" />
</div>
<?php endif; ?>
<script src="https://cdn.jsdelivr.net/npm/tom-select/dist/js/tom-select.complete.min.js"></script>
{{-- <script src="https://cdn.jsdelivr.net/npm/tom-select@1.7.0/dist/js/tom-select.js"></script> --}}
<!-- Your HTML code -->


<script>
    document.getElementById('roles_id').addEventListener('change', function() {
        var selectedValue = this.value;
        console.log(selectedValue);
    });
</script>
