<h3 class="p-2 pt-4 rounded-t-lg text-center items-center text-xl font-medium text-white bg-gradient-to-r from-lime-700 to-lime-300">
    {{trans('display.general_edit')}}</h3>
<form action="#" onsubmit="event.preventDefault();" enctype="multipart/form-data" class="overflow-y-auto h-auto space-y-3 form px-6 bg-gray-50 py-2" id="kt_modal_edit_attribute_group_form">
    <div id="attribute_group_id" class="flex flex-col gap-2">
        <div class="fv-row flex flex-col items-center gap-2 w-full">
            <div class="relative w-full">
                <label for="attribute" class="block text-sm mb-1 font-normal text-gray-600">
                    {{ trans('display.attribute_group_name') }}
                </label>
                <input type="text" name="attribute_group_name" id="attribute_group_name" autocomplete="off" requicyan="" placeholder="{{trans('display.attribute_group_name')}}" class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm mb-1 rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5" value="{{@$attribute_group->group_name}}">
                <div class="text-sm text-red-500" id="attributeGroupNameError" style="display: none;">{{ trans('display.general_required_message') }}</div>
            </div>
        </div>
        <div class="relative w-full">
            <label for="attribute_group_description" class="block text-sm mb-1 font-normal text-gray-600 mb-1">{{trans('display.attribute_group_description')}}</label>
            <input type="text" name="attribute_group_description" id="attribute_group_description" autocomplete="off" requicyan="" placeholder="{{trans('display.attribute_group_description')}}" class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm mb-1 rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5" value="{{@$attribute_group->description}}">
            <div class="text-sm text-red-500" id="attributeGroupDesError" style="display: none;">{{ trans('display.general_required_message') }}</div>
        </div>
        <div class="flex items-start mb-6 fv-row">
            <div class="flex items-center h-5">
                <input id="is_active" name="is_active" type="checkbox" class="w-5 h-5 bg-gray-50 border border-gray-300 text-lime-700 text-sm rounded-lg focus:ring-lime-700 focus:border-lime-700 block w-full p-2.5" required="" value="1" {{@$attribute_group->is_active == true ? 'checked': ''}}>
            </div>
            <label for="is_active" class="ml-2 text-sm font-medium text-gray-900 focus:ring-lime-700 focus:border-lime-700 bg-gray-50">{{trans('display.validity')}}</label>
        </div>
</form>
<div class="flex items-center gap-2 w-full p-4 pt-0">
    <button type="reset" class="w-1/2 text-lime-500 bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-sm mb-1 px-5 py-2.5 text-center" id="reset-button" data-kt--type-edit-modal-action="cancel">
        <span class="indicator-label">{{ trans('display.cancel') }}</span>
    </button>
    <button type="submit" onclick="edit_attribute_group()" class="w-1/2 text-white bg-gradient-to-r from-lime-700 to-lime-300 shadow font-medium rounded-lg text-sm mb-1 px-5 py-2.5 text-center" id="submit-button" data-kt--type-add-modal-action="kt_modal_add_attribute_group_form">
        <span class="indicator-label">{{ trans('display.submit') }}</span>
    </button>
</div>


<script>
    var csrfToken = "{{ csrf_token() }}";

</script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('#reset-button').click(function() {
            $('#close-button-attribute-group').click();
        });
    });

</script>
<script>
    document.getElementById('attribute_group_name').addEventListener('input', function() {
        validateInput('attribute_group_name', 'attributeGroupNameError');
    });
    document.getElementById('attribute_group_description').addEventListener('input', function() {
        validateInput('attribute_group_description', 'attributeGroupDesError');
    });

    document.getElementById('submit-button').addEventListener('click', function() {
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
    var csrfToken = "{{ csrf_token() }}";
    /*var attribute_group_id = {
        {
            @$attribute_group - > id
        }
    };*/

    function edit_attribute_group() {
        var attribute_group_name = $('#attribute_group_name').val();
        var attribute_group_description = $('#attribute_group_description').val();
        var is_active = $('#is_active').prop('checked') ? 1 : 0;

        $.ajax({
            headers: {
                'X-CSRF-TOKEN': csrfToken
            }
            , url: '/settings/attribute_group/update'
            , type: 'POST'
            , data: {
                id: attribute_group_id
                , attribute_group_name: attribute_group_name
                , attribute_group_description: attribute_group_description
                , is_active: is_active
            }
            , success: function(response) {
                if (response.status) {
                    $('#kt_modal_edit_attribute_group_form').find("#close-button-attribute-group").trigger('click');
                    successSaveMessage();
                    attributeGroupDatatable.draw();
                } else {
                    errorMessage();
                }
            }
        , });
    }

</script>
