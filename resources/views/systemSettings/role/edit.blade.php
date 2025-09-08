<h3 class="p-2 pt-4 mb-2 rounded-t-lg items-center text-center text-xl font-medium text-white bg-gradient-to-r from-lime-700 to-lime-300">
    {{ trans('display.edit_role') }}
</h3>
<form class="space-y-3 form px-6 pb-6" action="#" id="kt_modal_edit_role_type_form" method="POST" action="javascript:;">
    <div class="flex justify-between gap-2">
        <div class="relative w-3/4">
            <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none w-full xl:w-auto">
                <svg class="w-5 h-5 text-gray-500" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"></path>
                </svg>
            </div>
        </div>
        <div class="relative w-1/4">
            <button type="submit" id="search-button-permission" class="bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center" data-kt-menu-dismiss="true" data-kt-permission-type-table-filter="filter">{{ trans('display.search') }}</button>
        </div>
    </div>
    <div class="fv-row">
        <label for="code" class="block mb-2 text-sm font-medium text-gray-900">{{ trans('display.general_code') }}</label>
        <input type="number" autocomplete="off" name="code" id="code" class="bg-gray-50 border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5" placeholder="Код" required="" value="">
    </div>
    <div class="fv-row">
        <label for="name" class="block mb-2 text-sm font-medium text-gray-900">{{ trans('display.general_name') }}</label>
        <input type="text" autocomplete="off" name="name" id="name" class="bg-gray-50 border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5" placeholder="нэр" required="" value="">
    </div>
    <div class="fv-row">
        <label for="description" class="block mb-2 text-sm font-medium text-gray-900">{{ trans('display.general_description') }}</label>
        <input type="text" autocomplete="off" name="description" id="description" class="bg-gray-50 border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5" placeholder="Тайлбар" required="" value="">
    </div>
    <div class="flex gap-2 items-center">
        <button type="reset" class=" w-1/2 text-lime-700 bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-sm px-5 py-2.5 text-center" id="close" data-kt-role-add-modal-action="cancel">
            <span class="indicator-label">{{ trans('display.cancel') }}</span>
        </button>
        <button type="submit" class="w-1/2 text-white bg-gradient-to-r from-lime-700 to-lime-300 shadow font-medium rounded-lg text-sm px-5 py-2.5 text-center" id="submit-button" data-kt--type-add-modal-action="submit">
            <span class="indicator-label">{{ trans('display.submit') }}</span>
        </button>
    </div>
</form>
<script>
    $('#name').on('input', function() {
        var inputValue = this.value;
        var mongolianPattern = /^[А-ЯӨҮа-яөү-]/;
        if (!mongolianPattern.test(inputValue)) {
            this.value = inputValue.replace(/[^А-ЯӨҮа-яөү-]/g, '');
        }
        this.value = this.value.charAt(0).toUpperCase() + this.value.slice(1).toLowerCase();
    });

    $('#description').on('input', function() {
        var inputValue = this.value;
        var mongolianPattern = /^[А-ЯӨҮа-яөү-]/;
        if (!mongolianPattern.test(inputValue)) {
            this.value = inputValue.replace(/[^А-ЯӨҮа-яөү-]/g, '');
        }
        this.value = this.value.charAt(0).toUpperCase() + this.value.slice(1).toLowerCase();
    });
</script>