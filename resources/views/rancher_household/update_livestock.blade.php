<h3 class="p-2 pt-4 rounded-t-lg items-center text-center text-xl font-medium text-white bg-gradient-to-r from-lime-700 to-lime-300">{{ trans('display.household_livestock_number') }}</h3>
<form class="space-y-3 form px-6 pb-6 pt-2" action="#" id="kt_modal_update_livestock_form" method="POST" action="javascript:;">
    <div class="fv-row flex flex-row gap-2">
        <label for="livestock_horse" class="block text-sm font-medium text-gray-900 w-1/2">{{ trans('display.horse') }}</label>
        <input type="number" autocomplete="off" name="livestock_horse" id="livestock_horse" class="livestock-input bg-white shadow border-0 w-1/2 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2" placeholder="Тоо/ш" required="" value="{{ is_null($horse) ? 0 : $horse }}">
    </div>
    <div class="fv-row flex flex-row gap-2">
        <label for="livestock_cattle" class="block text-sm font-medium text-gray-900 w-1/2">{{ trans('display.cow') }}</label>
        <input type="number" autocomplete="off" name="livestock_cattle" id="livestock_cattle" class="livestock-input bg-white shadow border-0 w-1/2 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2" placeholder="Тоо/ш" required="" value="{{ is_null($cattle) ? 0 : $cattle }}">
    </div>
    <div class="fv-row flex flex-row gap-2">
        <label for="livestock_camel" class="block text-sm font-medium text-gray-900 w-1/2">{{ trans('display.camel') }}</label>
        <input type="number" autocomplete="off" name="livestock_camel" id="livestock_camel" class="livestock-input bg-white shadow border-0 w-1/2 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2" placeholder="Тоо/ш" required="" value="{{ is_null($camel) ? 0 : $camel }}">
    </div>
    <div class="fv-row flex flex-row gap-2">
        <label for="livestock_sheep" class="block text-sm font-medium text-gray-900 w-1/2">{{ trans('display.sheep') }}</label>
        <input type="number" autocomplete="off" name="livestock_sheep" id="livestock_sheep" class="livestock-input bg-white shadow border-0 w-1/2 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2" placeholder="Тоо/ш" required="" value="{{ is_null($sheep) ? 0 : $sheep }}">
    </div>
    <div class="fv-row flex flex-row gap-2">
        <label for="livestock_goat" class="block text-sm font-medium text-gray-900 w-1/2">{{ trans('display.goat') }}</label>
        <input type="number" autocomplete="off" name="livestock_goat" id="livestock_goat" class="livestock-input bg-white shadow border-0 w-1/2 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2" placeholder="Тоо/ш" required="" value="{{ is_null($goat) ? 0 : $goat }}">
    </div>
    <div class="flex gap-2 items-center">
        <button type="reset" class=" w-1/2 text-lime-700 bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-sm px-5 py-2.5 text-center" id="close" data-kt-household-add-modal-action="cancel">
            <span class="indicator-label">{{ trans('display.cancel') }}</span>
        </button>
        <button type="submit" class="w-1/2 text-white bg-gradient-to-r from-lime-700 to-lime-300 shadow font-medium rounded-lg text-sm px-5 py-2.5 text-center" id="submit-button" data-kt--type-add-modal-action="submit">
            <span class="indicator-label">{{ trans('display.submit') }}</span>
        </button>
    </div>
</form>
<script>
    $(document).ready(function() {
        $('.livestock-input').on('focus', function() {
            if ($(this).val() == '0') {
                $(this).val('');
            }
        });

        $('.livestock-input').on('blur', function() {
            if ($(this).val() === '') {
                $(this).val('0');
            }
        });
    });
</script>