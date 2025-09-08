<h3 class="p-2 pt-4 rounded-t-lg items-center text-center text-xl font-medium text-white bg-gradient-to-r from-lime-700 to-lime-300">{{ trans('display.edit_permission') }}</h3>
<form class="space-y-3 form pb-4 px-6" action="#" id="kt_modal_edit_capacityLayerMap_type_form" method="POST"
    action="javascript:;">
    <div class="fv-row">
        <label for="code" class="block mb-2 text-sm font-medium text-gray-900">STart</label>
        <input type="date" name="date" id="date" required="" value="{{ @$capacityLayerMapRepo->use_start_date }}" class="bg-gray-50 border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5" autocomplete="off">
    </div>
    <div class="fv-row">
        <label for="name" class="block mb-2 text-sm font-medium text-gray-900">END</label>
        <input type="text" name="name" id="name" required="" value="{{ @$capacityLayerMapRepo->use_end_date }}" class="bg-gray-50 border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5" autocomplete="off">
    </div>
    <div class="fv-row">
        <label for="code" class="block mb-2 text-sm font-medium text-gray-900">Day</label>
        <input type="text" name="name_mn" id="name_mn" required="" value="{{ @$capacityLayerMapRepo->day_count }}" class="bg-gray-50 border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5" autocomplete="off">
    </div>
    <div class="fv-row">
        <label for="code" class="block mb-2 text-sm font-medium text-gray-900">Pasture</label>
        <input type="text" autocomplete="off" name="name_mn" id="name_mn" required="" value="{{ @$capacityLayerMapRepo->pasture_type }}" class="bg-gray-50 border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5" autocomplete="off">
    </div>
    <div class="fv-row">
        <label for="code" class="block mb-2 text-sm font-medium text-gray-900">description</label>
        <input type="text" name="name_mn" id="name_mn" required="" value="{{ @$capacityLayerMapRepo->description }}" class="bg-gray-50 border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5" autocomplete="off">
    </div>
    <div class="flex gap-2 items-center">
        <button type="reset" class="w-1/2 text-lime-700 bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-sm px-5 py-2.5 text-center" id="reset-button" data-kt-permission-edit-modal-action="cancel">
            <span class="indicator-label">{{ trans('display.cancel') }}</span>
        </button>
        <button type="submit" class="w-1/2 text-white bg-gradient-to-r from-lime-700 to-lime-300 shadow font-medium rounded-lg text-sm px-5 py-2.5 text-center" id="submit-button" data-kt--type-edit-modal-action="submit">
            <span class="indicator-label">{{ trans('display.submit') }}</span>
        </button>
    </div>
</form>
