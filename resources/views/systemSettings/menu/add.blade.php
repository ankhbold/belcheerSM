<h3 class="p-2 pt-4 rounded-t-lg items-center text-center text-xl font-medium text-white bg-gradient-to-r from-lime-700 to-lime-300">
    {{ trans('display.general_add') }}
</h3>
<form action="#" method="POST" action="javascript:;" class="overflow-y-auto h-auto space-y-3 form px-6 pb-4 bg-gray-50 py-2 rounded-b-lg" id="kt_modal_add_menu_type_form">
    <div class="fv-row">
        <label for="code" class="block mb-2 text-sm font-medium text-gray-900">{{ trans('display.general_code') }}</label>
        <input type="number" autocomplete="off" name="code" id="code" class="bg-gray-50 border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5" required="" value="{{ @$menu->code }}">
    </div>
    <div class="fv-row">
        <label for="name" class="block mb-2 text-sm font-medium text-gray-900">{{ trans('display.general_foreign_name') }}</label>
        <input type="text" autocomplete="off" name="name" id="name" class="bg-gray-50 border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5" required="" value="{{ @$menu->name }}">
    </div>
    <div class="fv-row">
        <label for="menu_url" class="block mb-2 text-sm font-medium text-gray-900">{{ trans('display.general_url') }}</label>
        <input type="text" autocomplete="off" name="menu_url" id="menu_url" class="bg-gray-50 border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5" required="" value="{{ @$menu->menu_url }}">
    </div>
    <div class="fv-row">
        <label for="menu_icon" class="block mb-2 text-sm font-medium text-gray-900">{{ trans('display.image') }}</label>
        <input type="file" autocomplete="off" name="menu_icon" id="menu_icon" class="bg-gray-50 border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5" required="" value="{{ @$menu->menu_icon }}">
    </div>
    <div class="flex gap-2 items-center">
        <button type="reset" class="w-1/2 text-lime-700 bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-sm px-5 py-2.5 text-center" id="close" data-kt-menu-edit-modal-action="cancel">
            <span class="indicator-label">{{ trans('display.cancel') }}</span>
        </button>
        <button type="submit" class="w-1/2 text-white bg-gradient-to-r from-lime-700 to-lime-300 shadow font-medium rounded-lg text-sm px-5 py-2.5 text-center" id="submit-button" data-kt--type-edit-modal-action="submit">
            <span class="indicator-label">{{ trans('display.submit') }}</span>
        </button>
    </div>
</form>