<h3
    class="p-2 pt-4 mb-2 rounded-t-lg items-center text-center text-xl font-medium text-white bg-gradient-to-r from-lime-700 to-lime-300">
    {{ trans('display.general_formula') }}</h3>
<form class="space-y-3 form px-6 pb-6" action="#" id="kt_modal_add_formula_form" method="POST" action="javascript:;">
    <div class="fv-row">
        <label for="name"
            class="block mb-2 text-sm font-medium text-gray-900">{{ trans('display.formula_name') }}</label>
        <input type="text" autocomplete="off" name="name" id="name"
            class="bg-gray-50 border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-teal-500 focus:border-teal-500 block w-full p-2.5"
            placeholder={{ trans('display.formula_name') }} required="" value="">
    </div>
    <div class="fv-row">
        <label for="description"
            class="block mb-2 text-sm font-medium text-gray-900">{{ trans('display.description') }}</label>
        <input type="text" autocomplete="off" name="description" id="description"
            class="bg-gray-50 border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-teal-500 focus:border-teal-500 block w-full p-2.5"
            placeholder={{ trans('display.description') }} required="" value="">
    </div>
    <div class="ckbox ckbox-primary">
        <label for="is_active"
            class="block mb-2 text-sm font-medium text-gray-900">{{ trans('display.is_active') }}</label>
        <input type="checkbox" autocomplete="off" name="is_active" id="is_active"
            class="bg-gray-50 border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-teal-500 focus:border-teal-500 block w-full p-2.5"
            placeholder={{ trans('display.is_active') }}>
    </div>
    <div class="flex gap-2 items-center">
        <button type="reset"
            class=" w-1/2 text-lime-700 bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-sm px-5 py-2.5 text-center"
            id="reset-button" data-kt-formula-add-modal-action="cancel">
            <span class="indicator-label">{{ trans('display.cancel') }}</span>
        </button>
        <button type="submit"
            class="w-1/2 text-white bg-gradient-to-r from-lime-700 to-lime-300 shadow font-medium rounded-lg text-sm px-5 py-2.5 text-center"
            id="submit-button" data-kt--type-add-modal-action="submit">
            <span class="indicator-label">{{ trans('display.submit') }}</span>
        </button>
    </div>

</form>
<script src="{{ asset('js/typeahead.js') }}"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/typeahead.js/0.11.1/typeahead.bundle.min.js"></script>
