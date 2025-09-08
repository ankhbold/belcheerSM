<h3
    class="p-2 pt-4 mb-2 rounded-t-lg items-center text-center text-xl font-medium text-white bg-gradient-to-r from-lime-700 to-lime-300">
    {{ trans('display.general_add') }}</h3>
<form class="space-y-3 form px-6 pb-6" action="#" id="kt_modal_add_role_menu" method="POST" action="javascript:;">
    <div class="fv-row">
        <label for="role_id"
            class="block mb-2 text-sm font-medium text-gray-900">{{ trans('display.general_role') }}</label>
        <select aria-label="Select a Timezone" data-control="select2"
            data-placeholder="{{ trans('display.general_role') }}"
            class="bg-gray-50 border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-teal-500 focus:border-teal-500 block w-full p-2.5"
            id="role_id" name="role_id">
            @foreach ($roles as $type)
                <option value="{{ $type->role_id }}" >{{ $type->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="fv-row">
        <label for="menu_id"
            class="block mb-2 text-sm font-medium text-gray-900">{{ trans('display.general_menu') }}</label>
        <select aria-label="Select a Timezone" data-control="select2"
            data-placeholder="{{ trans('display.general_menu') }}"
            class="bg-gray-50 border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-teal-500 focus:border-teal-500 block w-full p-2.5"
            id="menu_id" name="menu_id">
            @foreach ($role_menu as $type)
                <option value="{{ $type->menu_id }}">{{ trans('menu.' . $type->name) }}</option>
            @endforeach
        </select>
    </div>
    <div class="flex gap-2 items-center">
        <button type="reset"
            class=" w-1/2 text-lime-700 bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-sm px-5 py-2.5 text-center"
            id="close" data-kt-permission-add-modal-action="cancel">
            <span class="indicator-label">{{ trans('display.cancel') }}</span>
        </button>
        <button type="submit"
            class="w-1/2 text-white bg-gradient-to-r from-lime-700 to-lime-300 shadow font-medium rounded-lg text-sm px-5 py-2.5 text-center"
            id="submit-button" data-kt--type-add-modal-action="submit">
            <span class="indicator-label">{{ trans('display.submit') }}</span>
        </button>
    </div>
</form>
