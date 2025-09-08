<h3 class="p-2 pt-4 rounded-t-lg text-center items-center text-xl font-medium text-white bg-gradient-to-r from-lime-700 to-lime-300">{{trans('display.general_add')}}</h3>
<form action="#"  method="POST" class="space-y-3 form px-6 pb-4" id="kt_modal_add_layer_code_classify_form">
    <div class="fv-row text-sm mb-1 mt-2 flex gap-4 items-center" id="selection" onclick="layerCodeClassifyTypeSelect()">
        <div class="flex items-center mr-4">
            <input id="add_lc" type="radio" name="layer" checked value="add_lc" class="w-4 h-4 text-lime-400 bg-gray-100 border-gray-300 focus:ring-lime-400">
            <label for="add_lc" class="ml-2 text-gray-600 text-sm mb-1 font-normal">{{trans('display.add_layer_type')}}</label>
        </div>
        <div class="flex items-center mr-4">
            <input id="add_lc_group" type="radio" name="layer" value="add_lc_group" class="w-4 h-4 text-lime-400 bg-gray-100 border-gray-300 focus:ring-lime-400">
            <label for="add_lc_group"
                class="ml-2 text-gray-600 text-sm mb-1 font-normal">{{ trans('display.add_layer_group') }}</label>
        </div>
    </div>
    {{-- davhargiin angilal nemeh --}}
    <div class="layer_classify flex flex-col">
        <div class="relative w-full">
            <label for="input_layer_classify_type" class="block text-sm mb-1 font-normal text-gray-600">
                Давхаргын ангилалын бүлэг сонгох
            </label>
            <input list="layer_classify_options" id="input_layer_classify_type" name="input_layer_classify_type" required class="bg-white border-0 shadow text-gray-900 text-sm mb-1 rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5" placeholder="Давхаргын ангилалын бүлэг сонгох" />
            <datalist id="layer_classify_options">
                @foreach ($layerCodeClassifies as $type)
                <option value="({{$type->code}}) {{ $type->name }}" data-id="{{$type->id}}"></option>
                @endforeach
            </datalist>
            <input id="select_layer_classify_type" class="hidden" value="">
        </div>
        <div class="select-container relative w-full">
            <div id="child-select-container" class="fv-row flex flex-col items-center gap-2 w-full">
            </div>
        </div>
    </div>
    <div class="hidden layer_type_in_classify relative w-full">
        <select disabled class="hidden bg-white border-0 shadow text-gray-900 text-sm mb-1 rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5">
            <option id="layer_type_of_classify"></option>
        </select>
    </div>
    {{-- input for id --}}
    <input class="hidden" id="parent_id" name="parent_id">

    {{-- buleg nemeh --}}
    <div id="layer_classify_parent" class="flex flex-col gap-2">
        <div class="relative w-full">
            <label for="layer_classify_group_name" class="block text-sm mb-1 font-normal text-gray-600 mb-1">{{ trans('display.group_name') }}</label>
            <input type="text" name="name" id="layer_classify_group_name" value="" required="" autocomplete="off" placeholder="{{ trans('display.group_name') }}" class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm mb-1 rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5">
        </div>
    </div>
    {{-- <div class="layer_type_in_group fv-row flex flex-col items-center gap-2 w-full">
        <div class="relative w-full">
            <label for="select_layer_type" class="block text-sm mb-1 font-normal text-gray-600">
                {{ trans('display.layer_type') }}
            </label>
            <select id="select_layer_type" name="select_layer_type" disabled
                class="bg-white border-0 shadow text-gray-900 text-sm mb-1 rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5">
                <option value="" disabled selected hidden>{{ trans('display.select_layer_type') }}</option>
                @foreach ($layerTypes as $type)
                    <option value="{{ $type->id }}">{{ $type->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="select-container relative w-full">
            <div id="child-select-type-container" class="fv-row flex flex-col items-center gap-2 w-full">

            </div>
        </div>
    </div> --}}
    {{-- common forms --}}
    <div class="layer_classify relative w-full">
        <label for="select_classify_name" class="block text-sm mb-1 font-normal text-gray-600 mb-1">{{ trans('display.layer_classify_name')}}</label>
        <input type="text" name="name" id="select_classify_name"  value="{{ old('title') }}" autocomplete="off" required="" placeholder="{{ trans('display.general_name')}}" class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5">
    </div>
    <div id="layer_parent" class="flex flex-col gap-2">
        <div class="relative w-full">
            <label for="layer_classify_code" class="block text-sm mb-1 font-normal text-gray-600 mb-1">{{ trans('display.layer_classify_code')}}</label>
            <input type="text" name="code" id="layer_classify_code" value="{{ old('title') }}" required autocomplete="off" placeholder="{{ trans('display.general_code')}}" class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5">
        </div>
    </div>
    <div class="layer_type_in_group fv-row flex flex-col items-center gap-2 w-full">
        <div class="relative w-full">
            <label for="select_layer_type" class="block text-sm mb-1 font-normal text-gray-600">
                {{ trans('display.layer_type') }}
            </label>
            <select id="select_layer_type" disabled
                class="bg-white border-0 shadow text-gray-900 text-sm mb-1 rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5">
                <option value="" disabled selected hidden>{{ trans('display.select_layer_type') }}</option>
                @foreach ($layerTypes as $type)
                    <option value="{{ $type->id }}">{{ $type->name }}</option>
                @endforeach
            </select>
            <div id="selectLayerTypeError" class="text-sm text-red-500 hidden">
                Давхаргын төрөл сонгоно уу.
            </div>
        </div>
        <div class="select-container relative w-full">
            <div id="child-select-type-container" class="fv-row flex flex-col items-center gap-2 w-full">
            </div>
        </div>
        <input class="hidden" name="layer_type" id="layer_type" >
    </div>
    <div class="flex items-center mb-4">
        <input id="attribute_id" type="checkbox" name="attribute_id" value="" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded">
        <label for="attribute_id" class="ms-2 text-sm font-medium text-gray-900">{{ trans('display.attribute_add')}}</label>
    </div>
    <select id="attribute_values" class="hidden bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg  block w-full p-2.5">
    </select>
    <div class="flex items-center gap-2 text-sm text-gray-600">
        <div class="relative flex flex-col w-1/2" style="position:relative;">
            <label for="layer_classify_fill_color" class="mb-1">{{trans('display.fill_color')}}</label>
            <input id="layer_classify_fill_color" name="fill_color" class="w-1/2 h-8 p-0.5 border rounded-md border-[#e2e8f0]" type="color" required autocomplete="layer_classify_fill_color">
        </div>
        <div class="relative flex flex-col w-1/2 text-sm text-gray-600">
            <label for="layer_classify_boundary_color" class="mb-1">{{trans('display.boundary_color')}}</label>
            <input id="layer_classify_boundary_color" name="boundary_color" class="w-1/2 h-8 p-0.5 border rounded-md border-[#e2e8f0]" type="color" value="{{ old('title') }}">
        </div>
    </div>
    <div class="flex items-center gap-2">
        <div class="relative w-1/2 text-sm text-gray-600">            
            <label for="layer_classify_boundary_width" class="block text-sm mb-1 font-normal text-gray-600 mb-1">{{trans('display.boundary_width')}}</label>
            <input type="number" step="0.1" name="boundary_width" id="layer_classify_boundary_width" autocomplete="off" placeholder="{{trans('display.boundary_width')}}" class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5" value="{{ old('title') }}" autocomplete="layer_classify_boundary_width">
        </div>
        <div class="relative w-1/2 text-sm text-gray-600">
            <label for="layer_classify_opacity" class="block text-sm mb-1 font-normal text-gray-600 mb-1">{{trans('display.opacity')}}</label>
            <input type="number" step="0.1" name="opacity" id="layer_classify_opacity" autocomplete="off" placeholder="{{trans('display.opacity')}}" class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm mb-1 rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5" value="">
        </div>
    </div>
    <div class="flex items-center gap-2 w-full pt-0">
        <button type="reset" class="w-1/2 text-lime-700 bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-sm px-5 py-2.5 text-center" id="reset-button" data-kt--type-add-modal-action="cancel">
            <span class="indicator-label">{{ trans('display.cancel') }}</span>
        </button>
        <button type="submit" class="w-1/2 text-white bg-gradient-to-r from-lime-700 to-lime-300 shadow font-medium rounded-lg text-sm px-5 py-2.5 text-center" id="submit-button" data-kt--type-add-modal-action="kt_modal_add_layer_code_classify_form">
            <span class="indicator-label">{{ trans('display.submit') }}</span>
        </button>
    </div>
</form>
<script>
    $(document).ready(function() {
        $('#attribute_id').change(function() {
            if (!$('#select_layer_type').val() && $(this).is(':checked')) {
                $('#selectLayerTypeError').show();
            } else {
                $('#selectLayerTypeError').hide();
            }
        });

        $('#select_layer_type').change(function() {
            if ($('#select_layer_type').val()) {
                $('#selectLayerTypeError').hide();
            }
        });
    });

    var selectedLayerTypeIdForAttr = null;
    function loadLayerAttributes() {
        if ($('#attribute_id').is(':checked') && $('#select_layer_type').val()) {
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                url: '/get-layer-attribute', 
                type: 'POST', 
                data: {
                    parent_layer_type_id: selectedLayerTypeIdForAttr,
                    child_layer_type_id: lastSelectedLayerTypeId,
                    attribute_id: $('#attribute_id').val()
                },
                success: function(response) {
                    var $attributeValues = $('#attribute_values');
                    if(response.success){
                        $attributeValues.empty(); // Clear all existing options before adding new ones
                        $attributeValues.append('<option disabled selected>{{ trans('display.attribute_select')}}</option>');
                        response.data.forEach(function (item) {
                            $attributeValues.append(new Option(item.name, item.attribute_id));
                        }); 
                        
                        $attributeValues.removeClass('hidden');
                    } else {
                        $('#attribute_id').val(null);
                        $attributeValues.empty();
                        $attributeValues.append(new Option(response.message));
                        $attributeValues.removeClass('hidden');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                }
            });
        } else {
            $('#attribute_values').addClass('hidden');
            $('#attribute_id').prop('checked', false);
        }
    }

    $(document).ready(function() {
        $('#select_layer_type').change(function() {
            selectedLayerTypeIdForAttr = $(this).val(); 
            lastSelectedLayerTypeId = null;
            loadLayerAttributes();
        });

        $('#attribute_id').change(function() {
            loadLayerAttributes();
        });        
    });

    //select layer code classify
    var lastSelectedCodeClassifyId = null;
    var lastSelectedLayerTypeId = null;

    $(document).ready(function() {
        document.getElementById('input_layer_classify_type').addEventListener('input', function(e) {
            var inputVal = e.target.value;
            var option = document.querySelector('#layer_classify_options option[value="' + inputVal + '"]');
            var id = option ? option.getAttribute('data-id') : null;

            if(id) {
                var selectedValue = id;
                $('#select_layer_classify_type').val(selectedValue);
                removeLowerLevels($('#child-select-container'), 0);  
                $('#child-select-container').show();
                loadChildSelect(selectedValue, $('#child-select-container'), 1);
                loadLayerType(selectedValue, $('#layer_type_of_classify'));
            }
        });

        function loadChildSelect(selectedValue, container, level) {
            lastSelectedCodeClassifyId = selectedValue;
            $('#parent_id').val(lastSelectedCodeClassifyId);
            $.ajax({
                url: '/get-child-codes/' + selectedValue,
                type: 'GET',
                success: function(data) {
                    if (data.trim() !== '') {  
                        var childSelect = $(
                            '<select data-level="' + level + '" class="bg-white border-0 shadow text-gray-900 text-sm mb-1 rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5">'
                        );
                        childSelect.html(data);
                        container.append(childSelect);
                        childSelect.on('change', function() {
                            removeLowerLevels(container, level);  
                            loadChildSelect($(this).val(), container, level + 1); 
                        });
                    }
                },
                error: function() {
                    alert('Error occurred while fetching child codes.');
                }
            });
        }

        function removeLowerLevels(container, level) {
            container.find('select').each(function() {
                if ($(this).data('level') > level) {
                    $(this).remove();
                }
            });
        }

        function loadLayerType(selectedValue, container){
            $.ajax({
                url: '/get-layer-type/' + selectedValue,
                type: 'GET',
                success: function(data) {
                    if (data.trim() !== '') {  
                        container.html(data);    
                    }
                },
                error: function() {
                    alert('Error occurred while fetching child codes.');
                }
            });
        }
    });

    $(document).ready(function() {
        $('#select_layer_type').on('change', function() {
            var selectedValue = $(this).val();
            $('#child-select-type-container').empty();  
            if (selectedValue) {
                loadLayerTypeChildSelect(selectedValue, $('#child-select-type-container'), 1);  
            }

        });

        function loadLayerTypeChildSelect(selectedValue, container, level) {
            lastSelectedLayerTypeId = selectedValue;
            loadLayerAttributes();
            $('#layer_type').val(lastSelectedLayerTypeId);
            $.ajax({
                url: '/get-child-types/' + selectedValue,
                type: 'GET',
                success: function(data) {
                    if (data.trim() !== '') {  
                        var childSelect = $(
                            '<select class="bg-white border-0 shadow text-gray-900 text-sm mb-1 rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5" data-level="' + level + '" class="bg-white border-0 shadow text-gray-900 text-sm mb-1 rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5">'
                        );
                        childSelect.html(data);
                        container.append(childSelect);
                        childSelect.on('change', function() {
                            removeLowerLevels(container, level);  
                            loadLayerTypeChildSelect($(this).val(), container, level + 1); 
                        });
                    }
                },
                error: function() {
                    alert('Error occurred while fetching child types.');
                }
            });
        }

        function removeLowerLevels(container, level) {
            container.find('select').each(function() {
                if ($(this).data('level') > level) {
                    $(this).remove();
                }
            });
        }
    });

    //input mask
    $('#layer_classify_group_name').on('input', function() {
        var inputValue = this.value;
        var mongolianPattern = /^[А-ЯӨҮа-яөү-]/;
        if (!mongolianPattern.test(inputValue)) {
            this.value = inputValue.replace(/[^А-ЯӨҮа-яөү-]/g, '');
        }
        this.value = this.value.charAt(0).toUpperCase() + this.value.slice(1).toLowerCase();
    });

    $('#layer_classify_code').on('input', function() {
        // This pattern allows Mongolian characters, numbers, spaces, and specific symbols: . , - ( )
        var validPattern = /^[А-ЯӨҮа-яөү0-9 \-.,()]+$/;

        var inputValue = this.value;
        if (!validPattern.test(inputValue)) {
            // If the input contains invalid characters, remove them.
            this.value = inputValue.replace(/[^А-ЯӨҮа-яөү0-9 \-.,()]/g, '');
        }
    });

    $('#select_classify_name').on('input', function() {
        var inputValue = this.value;
        var mongolianPattern = /^[А-ЯӨҮа-яөү-]/;
        if (!mongolianPattern.test(inputValue)) {
            this.value = inputValue.replace(/[^А-ЯӨҮа-яөү-]/g, '');
        }
        this.value = this.value.charAt(0).toUpperCase() + this.value.slice(1).toLowerCase();
    });

    $("#selection").trigger('click');

    function clearChildSelectTypeContainer() {
        $('#child-select-type-container').empty();
    }

    function layerCodeClassifyTypeSelect() {
        var select_layer_classify_type = document.getElementById("select_layer_classify_type");
        var layer_classify_code = document.getElementById("layer_classify_code");
        var select_layer_type = document.getElementById("select_layer_type");
        var select_classify_name = document.getElementById("select_classify_name");
        var input_layer_classify_type = document.getElementById("input_layer_classify_type");
        var parent_id = document.getElementById("parent_id");
        var layer_classify_group_name = document.getElementById("layer_classify_group_name");
        var lc_boundary_color = document.getElementById("layer_classify_boundary_color");
        var lc_boundary_width = document.getElementById("layer_classify_boundary_width");
        var lc_fill_color = document.getElementById("layer_classify_fill_color");
        var lc_opacity = document.getElementById("layer_classify_opacity");
       
        if ($("#add_lc").is(":checked") || $("#add_lc_group").is(":checked")) {
            if ($('#attribute_id').is(':checked')) {
                $('#attribute_values').addClass('hidden');
                $('#attribute_id').prop('checked', false); 
            }
            clearChildSelectTypeContainer();
        }

        if ($("#add_lc").is(":checked")) {
            $(".layer_classify").show();
            $("#layer_classify_parent").hide();
            $(".layer_type_in_classify").show();
            $(".layer_type_in_group").show();

            select_layer_classify_type.disabled = false;
            select_layer_type.disabled = false;
            layer_classify_group_name.disabled = true;
            select_classify_name.disabled = false;
            input_layer_classify_type.disabled = false;
            parent_id.disabled = false;

            // Reset values
            layer_classify_group_name.value = '';
            select_classify_name.value = '';
            input_layer_classify_type.value = '';
            layer_classify_code.value = '';
            lc_boundary_color.value = '';
            lc_boundary_width.value = '';
            lc_fill_color.value = '';
            lc_opacity.value = '';

            parent_id.value = '';
            // Reset select to first option or empty option if it exists
            select_layer_classify_type.selectedIndex = select_layer_classify_type.querySelector('option[value=""]') ? 0 : -1;
            select_layer_type.selectedIndex = select_layer_type.querySelector('option[value=""]') ? 0 : -1;

            if ($('#attribute_id').is(':checked')) {
                $('#attribute_values').addClass('hidden');
                $('#attribute_id').val('');
                $('#attribute_id').click();
            }
        clearChildSelectTypeContainer();
        } else if ($("#add_lc_group").is(":checked")) {
            $(".layer_classify").hide();
            $("#layer_classify_parent").show();
            $(".layer_type_in_classify").hide();
            $(".layer_type_in_group").show();

            select_layer_classify_type.disabled = true;
            select_layer_type.disabled = false;
            layer_classify_group_name.disabled = false;
            select_classify_name.disabled = true;
            input_layer_classify_type.disabled = true;

            parent_id.disabled = true;
            // Reset values
            select_classify_name.value = '';
            input_layer_classify_type.value = '';
            layer_classify_code.value = '';
            lc_boundary_color.value = '';
            lc_boundary_width.value = '';
            lc_fill_color.value = '';
            lc_opacity.value = '';

            select_layer_classify_type.selectedIndex = select_layer_classify_type.querySelector('option[value=""]') ? 0 : -1;
            select_layer_type.selectedIndex = select_layer_type.querySelector('option[value=""]') ? 0 : -1;
            if ($('#attribute_id').is(':checked')) {
                $('#attribute_values').addClass('hidden');
                $('#attribute_id').val('');
                $('#attribute_id').click();
            }
            clearChildSelectTypeContainer();
        }
    }

    //attribute
    $(document).ready(function() {
        $('#attribute_values').change(function() {
            var selectedOptionId = $(this).children("option:selected").val();
            $('#attribute_id').val(selectedOptionId);
        });
    });
</script>