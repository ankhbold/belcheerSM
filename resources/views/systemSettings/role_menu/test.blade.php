<h3
    class="p-2 pt-4 mb-2 rounded-t-lg items-center text-center text-xl font-medium text-white bg-gradient-to-r from-lime-700 to-lime-300">
    {{ trans('display.general_add') }}</h3>
<form class="space-y-3 form px-6 pb-6" action="#" id="kt_modal_edit_role_permission_type_form" method="POST"
    action="javascript:;">
    <div class="flex items-center border-b border-lime-500 justify-center">
        <label for="menu_id" class="block mb-2 text-md font-semibold text-gray-900">Системийн үйлдэл</label>
    </div>
    <div class="flex flex-col items-start mb-6 fv-row">
        <ul id="checkbox-list" class="w-full text-sm font-medium text-gray-900 bg-white">
            @foreach ($role_permission as $permission)
                <li class="w-full border-b border-gray-200 hover:bg-gray-100">
                    <div class="flex items-center p-2">
                        <input id="{{ 'checkbox-' . $permission->permission_id }}" type="checkbox"
                            value="{{ $permission->permission_id }}" {{ @$permission->is_checked ? 'checked' : '' }}
                            class="w-4 h-4 text-lime-500 bg-gray-100 border-gray-300 rounded focus:ring-lime-500 focus:ring-2">
                        <label for="{{ 'checkbox-' . $permission->permission_id }}"
                            class="w-full py-1 ms-2 text-sm font-medium text-gray-900">{{ $permission->name_mn }}</label>
                    </div>
                </li>
            @endforeach
        </ul>
    </div>
    <div class="flex gap-2 items-center">
        <button type="reset"
            class=" w-1/2 text-lime-700 bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-sm px-5 py-2.5 text-center"
            id="close" data-kt-role-menu-add-modal-action="cancel">
            <span class="indicator-label">{{ trans('display.cancel') }}</span>
        </button>
        <button type="submit"
            class="w-1/2 text-white bg-gradient-to-r from-lime-700 to-lime-300 shadow font-medium rounded-lg text-sm px-5 py-2.5 text-center"
            id="submit-button" data-kt-role-menu-add-modal-action="submit">
            <span class="indicator-label">{{ trans('display.submit') }}</span>
        </button>
    </div>
</form>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('#role_menu_type').on('change', function() {
            var selectedOption = $(this).val();
            var selectedOptionText = $(this).find('option:selected').text();
            var checkbox = $('<label><input type="checkbox" name="selected_menus[]" value="' +
                selectedOption + '"> ' + selectedOptionText + '</label><br>');
            $('#checkboxes').append(checkbox);
            $(this).val('');
        });
    });
</script>
