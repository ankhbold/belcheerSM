<h3 class="p-2 pt-4 rounded-t-lg items-center text-center text-xl font-medium text-white bg-gradient-to-r from-lime-700 to-lime-300">
    {{ trans('display.add_permission') }}
</h3>
<form action="#" method="POST" action="javascript:;" class="rounded-b-lg overflow-y-auto h-auto space-y-3 form px-6 pb-6 bg-gray-50 py-2" id="kt_modal_add_permission_type_form">
    <label for="code" class="block mb-2 text-sm font-medium text-gray-900">{{ trans('display.general_code') }}</label>
    <input type="number" autocomplete="off" name="code" id="code" class="bg-white shadow border-0 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5" placeholder="{{ trans('display.general_code') }}" required="" value="">
    </div>
    <div class="fv-row">
        <label for="name" class="block mb-2 text-sm font-medium text-gray-900">{{ trans('display.general_foreign_name') }}</label>
        <input type="text" autocomplete="off" name="name" id="name" class="bg-white shadow border-0 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5" placeholder="{{ trans('display.general_foreign_name') }}" required="" value="">
    </div>
    <div class="fv-row">
        <label for="name_mn" class="block mb-2 text-sm font-medium text-gray-900">{{ trans('display.general_name') }}</label>
        <input type="text" autocomplete="off" name="name_mn" id="name_mn" class="bg-white shadow border-0 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5" placeholder="{{ trans('display.general_name') }}" required="" value="">
    </div>

    <div class="flex gap-2 items-center">
        <button type="reset" class="w-1/2 text-lime-700 bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-sm px-5 py-2.5 text-center" id="close" data-kt-permission-add-modal-action="cancel">
            <span class="indicator-label">{{ trans('display.cancel') }}</span>
        </button>
        <button type="submit" class="w-1/2 text-white bg-gradient-to-r from-lime-700 to-lime-300 shadow font-medium rounded-lg text-sm px-5 py-2.5 text-center" id="submit-button" data-kt-permission-edit-modal-action="submit">
            <span class="indicator-label">{{ trans('display.submit') }}</span>
        </button>
    </div>
</form>
<script>
    $('#name_mn').on('input', function() {
        var inputValue = this.value;
        var mongolianPattern = /^[А-ЯӨҮа-яөү-]/;
        if (!mongolianPattern.test(inputValue)) {
            this.value = inputValue.replace(/[^А-ЯӨҮа-яөү-]/g, '');
        }
        this.value = this.value.charAt(0).toUpperCase() + this.value.slice(1).toLowerCase();
    });
</script>