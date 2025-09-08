<h3 class=" ff p-2 pt-4 mb-2 rounded-t-lg items-center text-center text-xl font-medium text-white bg-gradient-to-r from-lime-700 to-lime-300">Захиалгын байршил нэмэх</h3>
<form id="add_order_location_form" class="space-y-3 form px-6 pb-6" action="#" method="POST" action="javascript:;">
    <div class="fv-row">
        <label for="start_date" class="block mb-2 text-sm font-medium text-gray-900">Эхлэх огноо</label>
        <input type="date" name="start_date" id="start_date" value=""  placeholder="{{ trans('display.x_coordinate') }}" required="" autocomplete="off" class="bg-gray-50 border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5">
    </div>
    <div class="fv-row">
        <label for="end_date" class="block mb-2 text-sm font-medium text-gray-900">Дуусах огноо</label>
        <input type="date" name="end_date" id="end_date" required="" value="" placeholder="{{ trans('display.y_coordinate') }}" autocomplete="off" class="bg-gray-50 border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5">
    </div>
    <div class="fv-row"> 
        <label for="pasture_type" class="block mb-2 text-sm font-medium text-gray-900">Улирал</label>
        <select id="pasture_type" name="pasture_type" required="" class="block w-full p-1.5 px-3 text-sm text-gray-900 border-0 shadow rounded-lg bg-white focus:ring-lime-500 focus:border-lime-500">
            <option value="" disabled selected>{{ trans('display.select_season') }}</option>
            @foreach ($seasons as $season)
                <option value="{{ $season->id }}">{{ $season->name }}</option>
            @endforeach
        </select>
    </div>
    {{-- <div>
        <label class="block mb-2 text-sm font-medium text-gray-900">Захиалгын байршил</label>
        <div class="flex items-center mb-4">
            <input id="default-radio-1" type="radio" value="" name="default-radio" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 focus:ring-2">
            <label for="default-radio-1" class="ms-2 text-sm text-gray-700">Байршил цэгээр бүртгэх</label>
        </div>
        <div class="flex items-center">
            <input checked id="default-radio-2" type="radio" value="" name="default-radio" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 focus:ring-2">
            <label for="default-radio-2" class="ms-2 text-sm text-gray-700">Малчин өрх бүртгэх</label>
        </div>
    </div> --}}
    <div class="fv-row">
        <label for="description" class="block mb-2 text-sm font-medium text-gray-900">{{ trans('display.general_description') }}</label>
        <input  autocomplete="off" type="text" name="description" id="description" placeholder="{{ trans('display.general_description') }}" value="" autocomplete="off" class="bg-gray-50 border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5">
    </div>
    <div class="flex gap-2 items-center">
        <button type="reset" onclick="hideOther()" class=" w-1/2 text-lime-700 bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-sm px-5 py-2.5 text-center" id="reset-button" data-kt-household-add-modal-action="cancel">
            <span class="indicator-label">{{ trans('display.cancel') }}</span>
        </button>
        <button type="submit" class="w-1/2 text-white bg-gradient-to-r from-lime-700 to-lime-300 shadow font-medium rounded-lg text-sm px-5 py-2.5 text-center" id="submit-button" data-kt--type-add-modal-action="submit">
            <span class="indicator-label">{{ trans('display.submit') }}</span>
        </button>
    </div>
</form>