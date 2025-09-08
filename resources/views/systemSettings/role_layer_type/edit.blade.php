<h3 class="p-2 pt-4 mb-2 rounded-t-lg items-center text-center text-xl font-medium text-white bg-gradient-to-r from-lime-700 to-lime-300">
    {{ trans('display.edit_permission') }}
</h3>
<form class="space-y-3 form pb-4 px-6" action="#" id="kt_modal_edit_role_layer_type_type_form" method="POST" action="javascript:;">
    <div class="fv-row">
        <label for="layer_type_id" class="block mb-2 text-sm font-medium text-gray-900">{{ trans('display.general_code') }}</label>
        <input type="number" autocomplete="off" name="layer_type_id" id="layer_type_id" class="bg-gray-50 border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5" required="" value="{{ @$layer_type->layer_type_id }}">
    </div>
    <div class="fv-row">
        <label for="role_id" class="block mb-2 text-sm font-medium text-gray-900">{{ trans('display.general_foreign_name') }}</label>
        <input type="number" autocomplete="off" name="role_id" id="role_id" class="bg-gray-50 border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5" required="" value="{{ @$layer_type->role_id }}">
    </div>
    <div class="flex gap-2 items-center">
        <button type="reset" class="w-1/2 text-lime-700 bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-sm px-5 py-2.5 text-center" id="close" data-kt-permission-edit-modal-action="cancel">
            <span class="indicator-label">{{ trans('display.cancel') }}</span>
        </button>
        <button type="submit" class="w-1/2 text-white bg-gradient-to-r from-lime-700 to-lime-300 shadow font-medium rounded-lg text-sm px-5 py-2.5 text-center" id="submit-button" data-kt--type-edit-modal-action="submit">
            <span class="indicator-label">{{ trans('display.submit') }}</span>
        </button>
    </div>
</form>