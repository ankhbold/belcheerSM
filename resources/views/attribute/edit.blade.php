<h3 class="p-2 pt-4 rounded-t-lg text-center items-center text-xl font-medium text-white bg-gradient-to-r from-lime-700 to-lime-300">
    {{trans('display.general_edit')}}</h3>
<form action="#" onsubmit="event.preventDefault(); editAttributes();" enctype="multipart/form-data" class="overflow-y-auto h-auto space-y-3 form px-6 bg-gray-50 py-2 rounded-xl" id="kt_modal_edit_attribute_form">
    <div id="attribute_id" class="flex flex-col gap-2">
        <label for="attribute_group_type" class="block text-sm mb-1 font-normal text-gray-600 mb-1">{{trans('display.attribute_group_type')}}</label>
        <select id="attribute_group_type" name="attribute_group_type" class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm mb-1 rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5" required="">
            <option value="" disabled selected hidden>{{trans('display.attribute_group_type')}}</option>
            @foreach ($attribute_groups as $attribute_group)
            <option value="{{ $attribute_group->id }}" {{ $attribute_group->id == @$attribute->id ? 'selected' : '' }}>
                {{ $attribute_group->group_name }}
            </option>
            @endforeach
        </select>
        <div class="text-sm text-red-500" id="attributeGroupTypeError" style="display: none;">{{ trans('display.general_required_message') }}</div>
    </div>
    <div class="fv-row flex flex-col items-center gap-2 w-full">
        <div class="relative w-full">
            <label for="attribute_short_name" class="block text-sm mb-1 font-normal text-gray-600">
                {{ trans('display.attribute_short_name') }}
            </label>
            <input type="text" name="attribute_short_name" id="attribute_short_name" autocomplete="off" required="" placeholder="{{trans('display.attribute_short_name')}}" class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm mb-1 rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5" value="{{@$attribute->short_name}}">
            <div class="text-sm text-red-500" id="attributeShortError" style="display: none;">{{ trans('display.general_required_message') }}</div>
        </div>
    </div>
    <div class="relative w-full">
        <label for="attribute_name" class="block text-sm mb-1 font-normal text-gray-600 mb-1">{{trans('display.attribute_name')}}</label>
        <input type="text" name="attribute_name" id="attribute_name" autocomplete="off" required="" placeholder="{{trans('display.attribute_name')}}" class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm mb-1 rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5" value="{{@$attribute->name}}">
        <div class="text-sm text-red-500" id="attributeNameError" style="display: none;">{{ trans('display.general_required_message') }}</div>
    </div>
    <label for="attribute_data_type" class="block text-sm mb-1 font-normal text-gray-600 mb-1">{{trans('display.attribute_data_type')}}</label>
    <select id="attribute_data_type" name="attribute_data_type" class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm mb-1 rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5" required="">
        <option value="" disabled selected hidden>{{trans('display.attribute_data_type')}}</option>
        @foreach ($number1 as $type)
        <option value="{{ $type->id }}" data-max-value="{{ $type->max_value }}" data-min-value="{{ $type->min_value }}" data-description="{{ $type->attribute_description }}" data-is_active="{{ $type->is_active }}" data-attribute_date="{{ $type->attribute_date }}" data-attribute_date_time="{{ $type->attribute_date_time }}" {{ $type->id == @$attribute->attribute_data_type ? 'selected' : '' }}>
            {{ $type->name }}
        </option>
        @endforeach
    </select>
    <div class="text-sm text-red-500" id="attributeDataTypeError" style="display: none;">{{ trans('display.general_required_message') }}</div>
    <div id="additionalFields" style="display: none;">
        <div id="layer_parent" class="flex flex-col gap-2">
            <div class="relative w-full flex gap-4">
                <div class="flex flex-col w-1/2">
                    <label for="attribute_max_value" class="block text-sm mb-1 font-normal text-gray-600 mb-1">{{ trans('display.attribute_max_value') }}</label>
                    <input type="number" name="attribute_max_value" id="attribute_max_value" autocomplete="off" placeholder="{{ trans('display.attribute_max_value') }}" class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm mb-1 rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5" value="{{@$attribute->max_value}}">
                    <div class="text-sm text-red-500" id="attributeMaxError" style="display: none;">{{ trans('display.general_required_message') }}</div>
                </div>
                <div class="flex flex-col w-1/2">
                    <label for="attribute_min_value" class="block text-sm mb-1 font-normal text-gray-600 mb-1">{{ trans('display.attribute_min_value') }}</label>
                    <input type="number" name="attribute_min_value" id="attribute_min_value" autocomplete="off" placeholder="{{ trans('display.attribute_min_value') }}" class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm mb-1 rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5" value="{{@$attribute->min_value}}">
                    <div class="text-sm text-red-500" id="attributeMinError" style="display: none;">{{ trans('display.general_required_message') }}</div>
                </div>
            </div>
        </div>
        <div class="relative w-full">
            <label for="attribute_description" class="block text-sm mb-1 font-normal text-gray-600 mb-1">{{trans('display.attribute_description')}}</label>
            <input type="text" name="attribute_description" id="attribute_description" autocomplete="off" placeholder="{{trans('display.attribute_description')}}" class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm mb-1 rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5" value="{{@$attribute->description}}">
            <div class="text-sm text-red-500" id="attributeDesError" style="display: none;">{{ trans('display.general_required_message') }}</div>
        </div>
        <div class="flex items-start mb-6 fv-row">
            <div class="flex items-center h-5">
                <label for="is_active" class="ml-2 text-sm font-medium text-gray-900 focus:ring-lime-700 focus:border-lime-700 bg-gray-50">{{trans('display.validity')}}</label>
                <input id="is_active" name="is_active" type="checkbox" class="w-5 h-5 bg-gray-50 border border-gray-300 text-lime-700 text-sm rounded-lg focus:ring-lime-700 focus:border-lime-700 block w-full p-2.5" required="" value="1" {{@$attribute->is_active == true ? 'checked': ''}}>
            </div>
        </div>
    </div>
    <div class="flex items-center gap-2 w-full py-4 pt-0">
        <button type="reset" class="w-1/2 text-lime-500 bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-sm mb-1 px-5 py-2.5 text-center" id="reset-button" data-kt--type-edit-modal-action="cancel">
            <span class="indicator-label">{{ trans('display.cancel') }}</span>
        </button>
        <button type="submit" onclick="editAttributes()" class="w-1/2 text-white bg-gradient-to-r from-lime-700 to-lime-300 shadow font-medium rounded-lg text-sm mb-1 px-5 py-2.5 text-center" id="submit-button" data-kt--type-add-modal-action="kt_modal_add_layer_type_form">
            <span class="indicator-label">{{ trans('display.submit') }}</span>
        </button>
    </div>
</form>



<script>
    var csrfToken = "{{ csrf_token() }}";

</script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    var csrfToken = "{{ csrf_token() }}";

</script>
<script>
    document.getElementById('attribute_group_type').addEventListener('change', function() {
        validateDropdown('attribute_group_type', 'attributeGroupTypeError');
    });
    document.getElementById('attribute_name').addEventListener('input', function() {
        validateInput('attribute_name', 'attributeNameError');
    });

    /*document.getElementById('attribute_code').addEventListener('input', function() {
        validateInput('attribute_code', 'attributeCodeError');
    });*/

    document.getElementById('attribute_short_name').addEventListener('input', function() {
        validateInput('attribute_short_name', 'attributeShortError');
    });
    document.getElementById('attribute_group_type').addEventListener('change', function() {
        validateDropdown('attribute_group_type', 'attributeDataTypeError');
    });
    document.getElementById('attribute_max_value').addEventListener('input', function() {
        validateInput('attribute_max_value', 'attributeMaxError');
    });

    document.getElementById('attribute_min_value').addEventListener('input', function() {
        validateInput('attribute_min_value', 'attributeMinError');
    });

    document.getElementById('attribute_description').addEventListener('input', function() {
        validateInput('attribute_description', 'attributeDesError');
    });
    document.getElementById('submit-button').addEventListener('click', function() {
        validateDropdown('attribute_group_type', 'attributeGroupTypeError');
        validateInput('attribute_name', 'attributeNameError');
        validateInput('attribute_code', 'attributeCodeError');
        validateInput('attribute_short_name', 'attributeShortError');
        validateDropdown('attribute_data_type', 'attributeDataTypeError');
        validateInput('attribute_max_value', 'attributeMaxError');
        validateInput('attribute_min_value', 'attributeMinError');
        validateInput('attribute_description', 'attributeDesError');
    });

    function validateInput(inputId, errorId) {
        var inputValue = document.getElementById(inputId).value;
        var errorElement = document.getElementById(errorId);
        var inputElement = document.getElementById(inputId);

        if (inputValue.trim() === '') {
            errorElement.style.display = 'block';
            inputElement.style.outline = '1px solid red';
        } else {
            errorElement.style.display = 'none';
            inputElement.style.outline = '';
        }
    }

</script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
</script>
<script>
    var now = new Date();
    var formattedDate = now.toISOString().slice(0, 16);
    $('#attribute_date_time').val(formattedDate);

</script>
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script>
    $(document).ready(function() {
        var initiallySelectedOption = $('#attribute_data_type').find(':selected');
        //console.log('Initially Selected Option ID:', initiallySelectedOption.val());
        updateAdditionalFields(initiallySelectedOption);
        $('#attribute_data_type').on('change', function() {
            var selectedOption = $(this).find(':selected');
            console.log('Selected Option ID:', selectedOption.val());
            updateAdditionalFields(selectedOption);
        });

        function updateAdditionalFields(selectedOption) {
            if (selectedOption.val() !== "") {
                $('#additionalFields').show();
                var selectedOptionId = selectedOption.val();
                if (selectedOptionId === '901' || selectedOptionId === '911') {
                    hideAllFields();
                    $('#attribute_description').closest('.relative').show();
                } else if (selectedOptionId === '902' || selectedOptionId === '903' || selectedOptionId === '906' || selectedOptionId === '907' || selectedOptionId === '908') {
                    hideAllFields();
                    $('#attribute_max_value').closest('.flex').show();
                    $('#attribute_min_value').closest('.flex').show();
                } else if (selectedOptionId === '905') {
                    hideAllFields();
                    $('#is_active').closest('.flex').show();
                } else if (selectedOptionId === '912') {
                    hideAllFields();
                    $('#attribute_date').closest('.relative').show();
                } else if (selectedOptionId === '913') {
                    hideAllFields();
                    $('#attribute_date_time').closest('.flex').show();
                } else {
                    showAllFields();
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
        }

        function hideAllFields() {
            $('#attribute_max_value').closest('.flex').hide();
            $('#attribute_min_value').closest('.flex').hide();
            $('#is_active').closest('.flex').hide();
            $('#attribute_date').closest('.flex').hide();
            $('#attribute_date_time').closest('.flex').hide();
            $('#attribute_description').closest('.relative').hide();
        }

        function showAllFields() {
            $('#attribute_max_value').closest('.flex').show();
            $('#attribute_min_value').closest('.flex').show();
            $('#attribute_description').closest('.relative').show();
            $('#attribute_date').closest('.flex').show();
            $('#attribute_date_time').closest('.flex').show();
            $('#is_active').closest('.flex').show();
        }
    });

</script>
<script>
    function editAttributes() {
       /* var attribute_id = {
            {
                @$attribute - > id
            }
        };*/

        var attribute_group_type = $('#attribute_group_type').val();
        var attribute_short_name = $('#attribute_short_name').val();
        var attribute_name = $('#attribute_name').val();
        var attribute_data_type = $('#attribute_data_type').val();
        var attribute_max_value = $('#attribute_max_value').val();
        var attribute_min_value = $('#attribute_min_value').val();
        var attribute_description = $('#attribute_description').val();
        var is_active = $('#is_active').prop('checked') ? 1 : 0;

        $.ajax({
            url: '/settings/attribute/update'
            , type: 'POST'
            , data: {
                id: attribute_id
                , attribute_group_type: attribute_group_type
                , attribute_short_name: attribute_short_name
                , attribute_name: attribute_name
                , attribute_data_type: attribute_data_type
                , attribute_max_value: attribute_max_value
                , attribute_min_value: attribute_min_value
                , attribute_description: attribute_description
                , is_active: is_active
            }
            , headers: {
                'X-CSRF-TOKEN': csrfToken
            }
            , success: function(response) {
                if (response.status) {
                    $('#kt_modal_edit_attribute_form').find("#close-button-layer").trigger('click');
                    successSaveMessage();
                    attributeDatatable.draw();
                } else {
                    errorSaveMessage();
                }
            }
            , error: function(xhr, status, error) {
                console.error(xhr.responseText);
                errorSaveMessage();
            }
        });
    }

</script>
<script>
    $(document).ready(function() {
        $('#reset-button').click(function() {
            $('#close-button-attribute').click();
        });
    });

</script>
