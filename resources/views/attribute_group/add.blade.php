<h3 class="p-2 pt-4 rounded-t-lg text-center items-center text-xl font-medium text-white bg-gradient-to-r from-lime-700 to-lime-300">{{trans('display.general_add')}}</h3>
<form action="#" onsubmit="event.preventDefault(); save_attribute_group();" enctype="multipart/form-data" class="overflow-y-auto h-auto space-y-3 form px-6 bg-gray-50 py-2" id="kt_modal_add_attribute_group_form">
    <div id="attribute_id" class="flex flex-col gap-2">
        <div class="fv-row flex flex-col items-center gap-2 w-full">
            <div class="relative w-full">
                <label for="attribute" class="block text-sm mb-1 font-normal text-gray-600">
                    {{ trans('display.attribute_group_code') }}
                </label>
                <input type="number" name="attribute_group_code" id="attribute_group_code" autocomplete="off" required="" placeholder="{{ trans('display.attribute_group_code') }}" class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm mb-1 rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5" value="">
                <div class="text-sm text-red-500" id="attributeGroupCodeError" style="display: none;">{{ trans('display.general_required_message') }}</div>
            </div>
        </div>
        <div class="fv-row flex flex-col items-center gap-2 w-full">
            <div class="relative w-full">
                <label for="attribute" class="block text-sm mb-1 font-normal text-gray-600">
                    {{ trans('display.attribute_group_name') }}
                </label>
                <input type="text" name="attribute_group_name" id="attribute_group_name" autocomplete="off" requicyan="" required="" placeholder="{{trans('display.attribute_group_name')}}" class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm mb-1 rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5" value="">
                <div class="text-sm text-red-500" id="attributeGroupNameError" style="display: none;">{{ trans('display.general_required_message') }}</div>
            </div>
        </div>
    </div>
    <div class="relative w-full">
        <label for="attribute_group_description" class="block text-sm mb-1 font-normal text-gray-600 mb-1">{{trans('display.attribute_group_description')}}</label>
        <input type="text" name="attribute_group_description" id="attribute_group_description" autocomplete="off" requicyan="" required="" placeholder="{{trans('display.attribute_group_description')}}" class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm mb-1 rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5" value="">
        <div class="text-sm text-red-500" id="attributeGroupDesError" style="display: none;">{{ trans('display.general_required_message') }}</div>
    </div>
    <div class="flex items-start mb-6 fv-row">
        <div class="flex items-center h-5">
            <input id="is_active" name="is_active" type="checkbox" class="w-5 h-5 bg-gray-50 border border-gray-300 text-lime-700 text-sm rounded-lg focus:ring-lime-700 focus:border-lime-700 block w-full p-2.5" required="" value="1" {{@$attribute->is_active == true ? 'checked': ''}}>
        </div>
        <label for="is_active" class="ml-2 text-sm font-medium text-gray-900 focus:ring-lime-700 focus:border-lime-700 bg-gray-50">{{trans('display.validity')}}</label>
    </div>
</form>

<div class="flex items-center gap-2 w-full p-4 pt-0 bg-gray-50 rounded-b-lg">
    <button type="reset" class="w-1/2 text-lime-500 bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-sm mb-1 px-5 py-2.5 text-center" id="reset-button" data-kt--type-add-modal-action="cancel">
        <span class="indicator-label">{{ trans('display.cancel') }}</span>
    </button>
    <button type="submit" onclick="save_attribute_group()" class="w-1/2 text-white bg-gradient-to-r from-lime-700 to-lime-300 shadow font-medium rounded-lg text-sm mb-1 px-5 py-2.5 text-center" id="submit-button" data-kt--type-add-modal-action="kt_modal_add_attribute_group_form">
        <span class="indicator-label">{{ trans('display.submit') }}</span>
    </button>
</div>

<script>
    var csrfToken = "{{ csrf_token() }}";

</script>

<script src="/js/plugins/jquery.inputmask/dist/jquery.inputmask.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
{{-- <script src="https://cdn.jsdelivr.net/jquery.validation/1.19.3/jquery.validate.min.js"></script> --}}

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script>
    $(document).ready(function() {
        $('#attribute_group_type').change(function() {
            var selectedId = $(this).val();
            console.log('Selected ID:', selectedId);
        });
    });
</script>
<script>
    document.getElementById('attribute_group_code').addEventListener('input', function() {
        validateInput('attribute_group_code', 'attributeGroupCodeError');
    });

    document.getElementById('attribute_group_name').addEventListener('input', function() {
        validateInput('attribute_group_name', 'attributeGroupNameError');
    });

    document.getElementById('attribute_group_description').addEventListener('input', function() {
        validateInput('attribute_group_description', 'attributeGroupDesError');
    });

    document.getElementById('submit-button').addEventListener('click', function() {
        validateInput('attribute_group_code', 'attributeGroupCodeError');
        validateInput('attribute_group_name', 'attributeGroupNameError');
        validateInput('attribute_group_description', 'attributeGroupDesError');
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
<script>
    function save_attribute_group() {
        console.log('asass');
        var formData = new FormData(document.getElementById('kt_modal_add_attribute_group_form'));
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': csrfToken
            }
            , url: '/settings/attribute_group/save'
            , type: 'POST'
            , data: formData
            , contentType: false
            , processData: false
            , success: function(response) {
                $('#kt_modal_add_attribute_group_type').find("#close-button-attribute-group").trigger('click');
                successSaveMessage();
                attributeGroupDatatable.draw(); // Assuming employeeDatatable is defined elsewhere
            }
            , error: function(xhr, textStatus, error) {
                console.log(xhr.statusText);
                console.log(textStatus);
                console.log(error);
            }
            , async: false
        });
    }

</script>
