<h3 class="p-2 pt-4 rounded-t-lg items-center text-center text-xl font-medium text-white bg-gradient-to-r from-lime-700 to-lime-300">
    {{ trans('display.general_edit') }}
</h3>
<form class="space-y-3 form px-6 py-4 bg-gray-50 rounded-b-lg" action="#" id="kt_modal_edit_api_form" method="POST" action="javascript:;">
    <div class="fv-row">
        <label for="api_url" class="block mb-1 text-sm font-normal text-gray-600">{{ trans('display.general_api_url') }}</label>
        <input type="text" autocomplete="off" name="api_url" id="api_url" class="bg-white border-0 shadow text-gray-900 text-sm rounded-lg focus:ring-lime-700 focus:border-lime-700 block w-full p-2.5"  required="" value="{{@$api->api_url}}">
    </div>
    <div class="flex gap-3 items-center">
        <div class="fv-row w-1/2">
            <label for="respondent_company" class="block mb-1 text-sm font-normal text-gray-600">{{ trans('display.respondent_company') }}</label>
            <input type="text" autocomplete="off" name="respondent_company" id="respondent_company" class="bg-white border-0 shadow text-gray-900 text-sm rounded-lg focus:ring-lime-700 focus:border-lime-700 block w-full p-2.5"  required="" value="{{@$orgName}}">
            <input type="hidden" name="person_id" id="api_person_id" value="{{@$seasonData->winter}}">
        </div>
        <div class="fv-row w-1/2">
            <label for="api_username" class="block mb-1 text-sm font-normal text-gray-600">{{ trans('display.role_name') }}</label>
            <input type="text" autocomplete="off" name="username" id="api_username" class="bg-white border-0 shadow text-gray-900 text-sm rounded-lg focus:ring-lime-700 focus:border-lime-700 block w-full p-2.5"  required="" value="{{@$api->username}}">
        </div>
    </div>
    <div class="flex gap-3 items-center">
        <div class="fv-row w-1/2">
            <label for="test_params" class="block mb-1 text-sm font-normal text-gray-600">{{ trans('display.test_params') }}</label>
            <input type="text" autocomplete="off" name="test_params" id="test_params" class="bg-white border-0 shadow text-gray-900 text-sm rounded-lg focus:ring-lime-700 focus:border-lime-700 block w-full p-2.5" required="" value="{{@$api->test_params}}">
        </div>
        <div class="fv-row w-1/2">
            <label for="api_password" class="block mb-1 text-sm font-normal text-gray-600">{{ trans('display.general_password') }}</label>
            <input type="code" autocomplete="off" name="password" id="api_password" class="bg-white border-0 shadow text-gray-900 text-sm rounded-lg focus:ring-lime-700 focus:border-lime-700 block w-full p-2.5"  required="" value="{{@$api->password}}">
        </div>
    </div>
    <div class="fv-row">
        <label for="api_description" class="block mb-1 text-sm font-normal text-gray-600">{{ trans('display.general_description') }}</label>
        <input type="text" autocomplete="off" name="description" id="api_description" class="bg-white border-0 shadow text-gray-900 text-sm rounded-lg focus:ring-lime-700 focus:border-lime-700 block w-full p-2.5"  required="" value="{{@$api->description}}">
    </div>
    <div class="fv-row">
        <label for="is_wms" class="block mb-1 text-sm font-normal text-gray-600">{{ trans('display.general_is_active') }}</label>
        <input type="checkbox" name="is_wms" id="is_wms" class="w-5 h-5 bg-gray-50 border border-gray-300 text-lime-700 text-sm rounded-lg focus:ring-lime-700 focus:border-lime-700 block p-2.5" checked="" required="" value="1">
    </div>
    <div class="flex gap-2 items-center">
        <button type="reset" class=" w-1/2 text-lime-700 bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-sm px-5 py-2.5 text-center" id="reset-button" data-kt-api-edit-modal-action="cancel">
            <span class="indicator-label">{{ trans('display.cancel') }}</span>
        </button>
        <button type="submit" class="w-1/2 text-white bg-gradient-to-r from-lime-700 to-lime-300 shadow font-medium rounded-lg text-sm px-5 py-2.5 text-center" id="submit-button" data-kt-season-type-edit-modal-action="submit">
            <span class="indicator-label">{{ trans('display.submit') }}</span>
        </button>
    </div>
</form>
<script src="/js/plugins/jquery.inputmask/dist/jquery.inputmask.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/typeahead.js/0.11.1/typeahead.bundle.min.js"></script>
<script src="{{ asset('js/typeahead.js') }}"></script>
<script>

</script>
