<h3 class="p-2 pt-4 mb-2 rounded-t-lg items-center text-center text-xl font-medium text-white bg-gradient-to-r from-lime-700 to-lime-300">
    {{ trans('display.edit_permission') }}
</h3>
<form class="space-y-3 form pb-4 px-6" action="#" id="kt_modal_edit_permission" method="POST" action="javascript:;">
    <div class="fv-row">
        <label for="code" class="block mb-2 text-sm font-medium text-gray-900">{{ trans('display.general_code') }}</label>
        <input type="number" autocomplete="off" name="code" id="code" class="bg-gray-50 border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5" required="" value="{{ @$permission->code }}">
    </div>
    <div class="fv-row">
        <label for="name" class="block mb-2 text-sm font-medium text-gray-900">{{ trans('display.general_foreign_name') }}</label>
        <input type="text" autocomplete="off" name="name" id="name" class="bg-gray-50 border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5" required="" value="{{ @$permission->name }}">
    </div>
    <div class="fv-row">
        <label for="code" class="block mb-2 text-sm font-medium text-gray-900">{{ trans('display.general_name') }}</label>
        <input type="text" autocomplete="off" name="name_mn" id="name_mn" class="bg-gray-50 border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5" required="" value="{{ @$permission->name_mn }}">
    </div>

    <div class="flex gap-2 items-center">
        <button type="reset" class="w-1/2 text-lime-700 bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-sm px-5 py-2.5 text-center" id="close" data-kt-permission-type-edit-modal-action="cancel">
            <span class="indicator-label">{{ trans('display.cancel') }}</span>
        </button>
        <button type="submit" class="w-1/2 text-white bg-gradient-to-r from-lime-700 to-lime-300 shadow font-medium rounded-lg text-sm px-5 py-2.5 text-center" id="submit-button" data-kt--type-edit-modal-action="submit">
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