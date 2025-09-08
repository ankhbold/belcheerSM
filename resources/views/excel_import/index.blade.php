<h3 class="p-2 pt-4 rounded-t-lg items-center text-center text-xl font-medium text-white bg-gradient-to-r from-lime-700 to-lime-300">
    {{ trans('display.general_add') }}
</h3>

<form id="kt_modal_excel_form" class="space-y-3 form px-6 py-4 bg-gray-50 rounded-b-lg">
    <div class="form-group cursor-pointer ">
        <label for="file" class="block mb-1 text-sm font-normal text-gray-600">Excel оруулах</label>
        <div class="bg-white border-0 text-gray-900 text-sm mb-1 rounded-lg focus:ring-lime-500 focus:border-lime-500 block h-16">
            <div class="relative">
                <input type="file" name="file" id="file" required accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel" class="absolute cursor-pointer w-full bg-white border-0 shadow shadow text-gray-900 text-sm mb-1 rounded-xl focus:ring-lime-500 focus:border-lime-500 block w-100% my-2">
                <label for="file" class="absolute cursor-pointer top-0 w-auto top-0 border-1 bg-gradient-to-r from-lime-700 to-lime-300 text-white bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-sm px-3 py-2.5 text-center my-2 mb-3">Excel оруулах</label>
            </div>
        </div>
    </div>

    <div class="flex gap-2 items-center">
        <button type="reset" class=" w-1/2 text-lime-700 bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-sm px-5 py-2.5 text-center" id="reset-button" data-kt-base-layers-excel-modal-action="cancel">
            <span class="indicator-label">{{ trans('display.cancel') }}</span>
        </button>
        <button type="submit" class="w-1/2 text-white bg-gradient-to-r from-lime-700 to-lime-300 shadow font-medium rounded-lg text-sm px-5 py-2.5 text-center" id="excel-submit-button" data-kt--type-excel-modal-action="submit">
            <span class="indicator-label">{{ trans('display.submit') }}</span>
        </button>
    </div>
</form>
<script src="/js/plugins/jquery.inputmask/dist/jquery.inputmask.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/typeahead.js/0.11.1/typeahead.bundle.min.js"></script>
<script src="{{ asset('js/typeahead.js') }}"></script>

