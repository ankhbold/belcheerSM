<h3 class="p-2 pt-4 rounded-t-lg text-center items-center text-xl font-medium text-white bg-gradient-to-r from-lime-700 to-lime-300">
    {{ trans('display.general_add') }}
</h3>
<form action="#" method="POST" class="overflow-y-auto h-auto space-y-3 form px-6 pb-4 bg-gray-50 py-2 rounded-xl" id="kt_modal_add_attribute_form">
    <label for="attribute_group_type" class="block text-sm mb-1 font-normal text-gray-600 mb-1">{{ trans('display.attribute_group_type') }}</label>
    <select id="attribute_group_type" required="" name="attribute_group_type" class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm mb-1 rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5" value="">
        <option value="" disable selected hidden>{{ trans('display.attribute_group_type') }}</option>
        @foreach ($number2 as $number2)
        <option value="{{ $number2->id }}">{{ $number2->group_name }}</option>
        @endforeach
    </select>
    <div class="text-sm text-red-500" id="attributeGroupTypeError" style="display: none;">
        {{ trans('display.general_required_message') }}
    </div>
    <div id="attribute_id" class="flex flex-col gap-2">
        <div class="fv-row flex flex-col items-center gap-2 w-full">
            <div class="relative w-full">
                <label for="attribute" class="block text-sm mb-1 font-normal text-gray-600">
                    {{ trans('display.attribute_code') }}
                </label>
                <input type="number" required="" name="attribute_code" id="attribute_code" autocomplete="off" placeholder="{{ trans('display.attribute_code') }}" class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm mb-1 rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5" value="">
                <div class="text-sm text-red-500" id="attributeCodeError" style="display: none;">
                    {{ trans('display.general_required_message') }}
                </div>
            </div>
        </div>
        <div class="fv-row flex flex-col items-center gap-2 w-full">
            <div class="relative w-full">
                <label for="attribute" class="block text-sm mb-1 font-normal text-gray-600">
                    {{ trans('display.attribute_short_name') }}
                </label>
                <input type="text" required="" name="attribute_short_name" id="attribute_short_name" autocomplete="off" placeholder="{{ trans('display.attribute_short_name') }}" class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm mb-1 rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5" value="">
                <div class="text-sm text-red-500" id="attributeShortError" style="display: none;">
                    {{ trans('display.general_required_message') }}
                </div>
            </div>
        </div>
        <div class="relative w-full">
            <label for="attribute_name" class="block text-sm mb-1 font-normal text-gray-600 mb-1">{{ trans('display.attribute_name') }}</label>
            <input type="text" required="" name="attribute_name" id="attribute_name" autocomplete="off" placeholder="{{ trans('display.attribute_name') }}" class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm mb-1 rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5" value="">
            <div class="text-sm text-red-500" id="attributeNameError" style="display: none;">
                {{ trans('display.general_required_message') }}
            </div>
        </div>
        <label for="attribute_data_type" class="block text-sm mb-1 font-normal text-gray-600 mb-1">{{ trans('display.attribute_data_type') }}</label>
        <select id="attribute_data_type" name="attribute_data_type" required class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm mb-1 rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5" value="">
            <option value="" disable selected hidden>{{ trans('display.attribute_data_type') }}</option>
            @foreach ($number1 as $number1)
            <option value="{{ $number1->id }}">{{ $number1->name }}</option>
            @endforeach
        </select>
        <div class="text-sm text-red-500" id="attributeDataTypeError" style="display: none;">
            {{ trans('display.general_required_message') }}
        </div>
    </div>
    <div id="additionalFields" style="display: none;">
        <div id="layer_parent" class="flex flex-col gap-2">
            <div class="relative w-full flex gap-4">
                <div class="flex flex-col w-1/2">
                    <label for="attribute_max_value" class="block text-sm mb-1 font-normal text-gray-600 mb-1">{{ trans('display.attribute_max_value') }}</label>
                    <input type="number" name="attribute_max_value" id="attribute_max_value" autocomplete="off" placeholder="{{ trans('display.attribute_max_value') }}" class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm mb-1 rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5" value="">
                    {{-- <div class="text-sm text-red-500" id="attributeMaxError" style="display: none;">{{ trans('display.general_required_message') }}
                </div> --}}
            </div>

            <div class="flex flex-col w-1/2">
                <label for="attribute_min_value" class="block text-sm mb-1 font-normal text-gray-600 mb-1">{{ trans('display.attribute_min_value') }}</label>
                <input type="number" name="attribute_min_value" id="attribute_min_value" autocomplete="off" placeholder="{{ trans('display.attribute_min_value') }}" class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm mb-1 rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5" value="">
                {{-- <div class="text-sm text-red-500" id="attributeMinError" style="display: none;">{{ trans('display.general_required_message') }}
            </div> --}}
        </div>
    </div>
    </div>

    <div class="relative w-full">
        <label for="attribute_description" class="block text-sm mb-1 font-normal text-gray-600 mb-1">{{ trans('display.attribute_description') }}</label>
        <input type="text" name="attribute_description" id="attribute_description" autocomplete="off" placeholder="{{ trans('display.attribute_description') }}" class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm mb-1 rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5" value="">
        {{-- <div class="text-sm text-red-500" id="attributeDesError" style="display: none;">{{ trans('display.general_required_message') }}
    </div> --}}
    </div>
    <div class="flex items-start mb-6 fv-row">
        <div class="flex items-center h-5">
            <label for="is_active" class="ml-2 text-sm font-medium text-gray-900 focus:ring-lime-700 focus:border-lime-700 bg-gray-50">{{ trans('display.validity') }}</label>
            <input id="is_active" name="is_active" type="checkbox" class="w-5 h-5 bg-gray-50 border border-gray-300 text-lime-700 text-sm rounded-lg focus:ring-lime-700 focus:border-lime-700 block w-full p-2.5" value="1" {{ @$attribute->is_active == true ? 'checked' : '' }}>
        </div>
    </div>
    {{-- <div class="relative w-full">
            <label for="attribute_date" class="block text-sm mb-1 font-normal text-gray-600 mb-1">{{trans('display.attribute_date')}}</label>
    <input type="date" name="attribute_date" id="attribute_date" autocomplete="off" placeholder="{{trans('display.attribute_date')}}" class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm mb-1 rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5" value="">
    <div class="text-sm text-red-500" id="attributeDateError" style="display: none;">{{ trans('display.general_required_message') }}</div>
    </div>
    <div class="relative w-full">
        <label for="attribute_datetime" class="block text-sm mb-1 font-normal text-gray-600 mb-1">{{trans('display.attribute_datetime')}}</label>
        <input type="datetime-local" name="attribute_datetime" id="attribute_datetime" autocomplete="off" placeholder="{{trans('display.attribute_datetime')}}" class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm mb-1 rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5" value="">
        <div class="text-sm text-red-500" id="attributeDatetimeError" style="display: none;">{{ trans('display.general_required_message') }}</div>
    </div> --}}
    </div>
    <div class="flex items-center gap-2 w-full pt-0">
        <button type="reset" class="w-1/2 text-lime-500 bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-sm mb-1 px-5 py-2.5 text-center" id="reset-button" data-kt--type-add-modal-action="cancel">
            <span class="indicator-label">{{ trans('display.cancel') }}</span>
        </button>
        <button type="submit" class="w-1/2 text-white bg-gradient-to-r from-lime-700 to-lime-300 shadow font-medium rounded-lg text-sm mb-1 px-5 py-2.5 text-center" id="submit-button" data-kt--type-add-modal-action="kt_modal_add_attribute_form">
            <span class="indicator-label">{{ trans('display.submit') }}</span>
        </button>
    </div>
</form>
<script>
    $('#attribute_short_name').on('input', function() {
        var inputValue = this.value;
        inputValue = inputValue.replace(/^[^a-zа-яөү]/i, '').charAt(0).toLowerCase() + inputValue.slice(1);
        var mongolianPattern = /^[а-яөүa-z][А-ЯӨҮа-яөүA-Za-z0-9_-]*[А-ЯӨҮа-яөүA-Za-z]$/;
        if (inputValue.length > 10) {
            inputValue = inputValue.substring(0, 10);
        }
        if (!mongolianPattern.test(inputValue)) {
            this.value = inputValue.replace(/[^\p{Script=Mongolian}A-Za-z0-9_-]/gu, '');
        } else {
            this.value = inputValue;
        }
    });
</script>
<script>
    $('#attribute_data_type').on('change', function() {
        var selectedOption = $(this).find(':selected');

        if (selectedOption.val() !== "") {
            $('#additionalFields').show();
            var selectedOptionId = selectedOption.val();
            if (selectedOptionId === '901' || selectedOptionId === '911') {
                $('#attribute_max_value').closest('.flex').hide();
                $('#attribute_min_value').closest('.flex').hide();
                $('#is_active').closest('.flex').hide();
                $('#attribute_date').closest('.flex').hide();
                $('#attribute_date_time').closest('.flex').hide();
                $('#attribute_description').closest('.relative').show();
            } else if (selectedOptionId === '902' || selectedOptionId === '903' || selectedOptionId === '906' ||
                selectedOptionId === '907' || selectedOptionId === '908') {
                $('#attribute_max_value').closest('.flex').show();
                $('#attribute_min_value').closest('.flex').show();
                $('#attribute_date').closest('.flex').hide();
                $('#attribute_date_time').closest('.flex').hide();
                $('#attribute_description').closest('.relative').hide();
                $('#is_active').closest('.flex').hide();
            } else if (selectedOptionId === '905') {
                $('#attribute_max_value').closest('.flex').hide();
                $('#attribute_min_value').closest('.flex').hide();
                $('#attribute_date').closest('.flex').hide();
                $('#attribute_date_time').closest('.flex').hide();
                $('#attribute_description').closest('.relative').hide();
                $('#is_active').closest('.flex').show();
            } else if (selectedOptionId === '912') {
                $('#attribute_max_value').closest('.flex').hide();
                $('#attribute_min_value').closest('.flex').hide();
                $('#attribute_date').closest('.relative').show();
                $('#attribute_date_time').closest('.flex').hide();
                $('#attribute_description').closest('.relative').hide();
                $('#is_active').closest('.flex').hide();
            } else if (selectedOptionId === '913') {
                $('#attribute_max_value').closest('.flex').hide();
                $('#attribute_min_value').closest('.flex').hide();
                $('#attribute_date').closest('.flex').hide();
                $('#attribute_date_time').closest('.relative').show();
                $('#attribute_description').closest('.flex').hide();
                $('#is_active').closest('.flex').hide();
            } else {
                $('#attribute_max_value').closest('.flex').show();
                $('#attribute_min_value').closest('.flex').show();
                $('#attribute_description').closest('.relative').show();
                $('#attribute_date').closest('.flex').show();
                $('#attribute_date_time').closest('.flex').show();
                $('#is_active').closest('.flex').show();
            }
            var maxValue = selectedOption.data('max-value');
            var minValue = selectedOption.data('min-value');
            var description = selectedOption.data('description');
            var is_active = selectedOption.data('is_active');
            var date = selectedOption.data('attribute_date');
            var date_time = selectedOption.data('attribute_date_time');

            $('#attribute_max_value').val(maxValue);
            $('#attribute_min_value').val(minValue);
            $('#attribute_description').val(description);
            $('#attribute_date').val(date);
            $('#attribute_date_time').val(date_time);
            $('#is_active').prop('checked', is_active);
        } else {
            $('#additionalFields').hide();
        }
    });
</script>