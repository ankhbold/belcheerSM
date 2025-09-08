<h3 class="p-2 pt-4 rounded-t-lg text-center items-center text-xl font-medium text-white bg-gradient-to-r from-lime-700 to-lime-300">{{trans('display.general_edit')}}</h3>
<form action="#" onsubmit="event.preventDefault();" enctype="multipart/form-data" class="overflow-y-auto h-auto space-y-3 form px-6 pb-4 bg-gray-50 py-2 rounded-b-lg" id="kt_modal_edit_layer_code_classify_form">
    <input type="text" class="hidden" name="layer_type" id="layer_type">
    <input type="text" class="hidden" name="id" value="{{$layerCodeClassify->id}}">
    <div class="hidden fv-row text-sm mb-1 flex gap-4 items-center" id="selection" onclick="layerCodeClassifyTypeSelect()">
        <div class="flex items-center mr-4">
            <input id="add_lc" type="radio" name="layer" {{ $radio_type == 0 ? 'checked' : '' }} checked value="add_lc"  class="w-4 h-4 text-lime-400 bg-gray-100 border-gray-300 focus:ring-lime-400">
            <label for="add_lc" class="ml-2 text-gray-600 text-sm mb-1 font-normal">Ангилал засварлах</label>
        </div>
        <div class="hidden flex items-center mr-4">
            <input id="add_lc_group" type="radio" name="layer" {{ $radio_type == 1 ? 'checked' : '' }} value="add_lc_group" class="w-4 h-4 text-lime-400 bg-gray-100 border-gray-300 focus:ring-lime-400">
            <label for="add_lc_group" class="ml-2 text-gray-600 text-sm mb-1 font-normal">Бүлэг засварлах</label>
        </div>
    </div>
    <div class="layer_classify flex flex-col gap-2">
        <div class="fv-row flex flex-col items-center gap-2 w-full">
            <div class="relative w-full">
                <label for="select_layer_classify_type" class="block text-sm mb-1 font-normal text-gray-600">
                    {{ trans('display.select_layer_classify') }}
                </label>
                @foreach ($hierarchy as $index => $layer)
                    <select disabled id="select_layer_classify_type-{{ $index + 1 }}" data-level="{{ $index + 1 }}"
                        class="bg-white border-0 shadow text-gray-900 text-sm mb-1 rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5">
                        @if ($index == 0)
                            @foreach ($layerCodeClassifies as $type)
                                <option value="{{ $type->id }}" {{ $type->id === $layer->id ? 'selected' : '' }}>
                                    {{ $type->name }}</option>
                            @endforeach
                        @else
                            @foreach ($hierarchy[$index - 1]->children as $child)
                                <option value="{{ $child->id }}" {{ $child->id === $layer->id ? 'selected' : '' }}>
                                    {{ $child->name }}</option>
                            @endforeach
                        @endif
                    </select>
                @endforeach
            </div>
            <div class="select-container relative w-full">
                <div id="child-select-container" class="fv-row flex flex-col items-center gap-2 w-full"></div>
            </div>
            <div class="layer_classify relative w-full">
                <label for="select_classify_name" class="block text-sm mb-1 font-normal text-gray-600 mb-1">{{ trans('display.layer_classify_name') }}</label>
                <input type="text" name="name" id="select_classify_name" value="{{ $layerCodeClassify->name}}" autocomplete="off" required="" placeholder="{{ trans('display.layer_classify_name')}}" class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5">
            </div>
        </div>
    </div>
    <div id="layer_classify_parent" class="flex flex-col gap-2">
        <div class="relative w-full">
            <label for="layer_classify_group_name" class="block text-sm mb-1 font-normal text-gray-600 mb-1">{{ trans('display.group_name') }}</label>
            <input type="text" name="name" id="layer_classify_group_name" value="{{ $layerCodeClassify->name}}" autocomplete="off" placeholder="{{ trans('display.group_name') }}" class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm mb-1 rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5">
        </div>
    </div>
    <div class="fv-row flex flex-col items-center gap-2 w-full">
        <div class="relative w-full">
            <label for="select_layer_type" class="block text-sm mb-1 font-normal text-gray-600">
                {{ trans('display.select_layer_type') }}
            </label>
            @foreach ($hierarchyLayerType as $index => $layer)
                <select id="select_layer_type-{{ $index + 1 }}" data-level="{{ $index + 1 }}"
                    class="bg-white border-0 shadow text-gray-900 text-sm mb-1 rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5">
                    @if ($index == 0)
                        @foreach ($layerTypes as $type)
                            <option value="{{ $type->id }}" {{ $type->id === $layer->id ? 'selected' : '' }}>
                                {{ $type->name }}</option>
                        @endforeach
                    @else
                        @foreach ($hierarchyLayerType[$index - 1]->children as $child)
                            <option value="{{ $child->id }}" {{ $child->id === $layer->id ? 'selected' : '' }}>
                                {{ $child->name }}</option>
                        @endforeach
                    @endif
                </select>
            @endforeach
            <div id="selectLayerTypeError" class="text-sm text-red-500 hidden">
                Давхаргын төрөл сонгоно уу.
            </div>
        </div>
        <div class="select-container relative w-full">
            <div id="child-select-type-container" class="fv-row flex flex-col items-center gap-2 w-full">
            </div>
        </div>
    </div>
    <div class="flex items-center mb-4">
        <input id="attribute_id" type="checkbox" name="attribute_id" value="{{ $is_attr ? $layerCodeClassify->attribute_id : '' }}" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded">
        <label for="attribute_id" class="ms-2 text-sm font-medium text-gray-900">{{ trans('display.attribute_add')}}</label>
    </div>
    <select id="attribute_values" class="hidden bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg  block w-full p-2.5">
    </select>
    <div id="layer_parent" class="flex flex-col gap-2">
        <div class="relative w-full">
            <label for="layer_classify_code" class="block text-sm mb-1 font-normal text-gray-600 mb-1">{{ trans('display.layer_classify_code')}}</label>
            <input type="text" name="code" id="layer_classify_code"  value="{{ $layerCodeClassify->code}}" required autocomplete="off" placeholder="{{ trans('display.layer_classify_code')}}" class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5">
        </div>
    </div>
    <div class="flex items-center gap-2 text-sm text-gray-600">
        <div class="relative flex flex-col w-1/2" style="position:relative;">
            <label for="layer_classify_fill_color" class="mb-1">{{trans('display.fill_color')}}</label>
            <input id="layer_classify_fill_color" value="{{ $layerCodeClassify->fill_color}}" name="fill_color" class="w-1/2 h-8 p-0.5 border rounded-md border-[#e2e8f0]" type="color" required autocomplete="layer_classify_fill_color">
        </div>
        <div class="relative flex flex-col w-1/2 text-sm text-gray-600">
            <label for="layer_classify_boundary_color" class="mb-1">{{trans('display.boundary_color')}}</label>
            <input id="layer_classify_boundary_color" value="{{ $layerCodeClassify->boundary_color}}" name="boundary_color" class="w-1/2 h-8 p-0.5 border rounded-md border-[#e2e8f0]" type="color" value="{{ old('title') }}" required="">
        </div>
    </div>
    <div class="flex items-center gap-2">
        <div class="relative w-1/2 text-sm text-gray-600">
            <label for="layer_classify_boundary_width" class="block text-sm mb-1 font-normal text-gray-600 mb-1">{{trans('display.boundary_width')}}</label>
            <input type="number" step="0.1" id="layer_classify_boundary_width" name="boundary_width" value="{{ $layerCodeClassify->boundary_width}}" autocomplete="off" placeholder="{{trans('display.boundary_width')}}" class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5">
        </div>
        <div class="relative w-1/2 text-sm text-gray-600">
            <label for="layer_classify_opacity" class="block text-sm mb-1 font-normal text-gray-600 mb-1">{{trans('display.opacity')}}</label>
            <input type="number" step="0.1" name="opacity" id="layer_classify_opacity" value="{{ $layerCodeClassify->opacity }}" autocomplete="off"  placeholder="{{trans('display.opacity')}}" class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm mb-1 rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5">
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
    //layer code classify select
    var lastSelectedLayerCodeValue = null;
    $(document).ready(function() {
        lastSelectedLayerCodeValue = $('[id^="select_layer_classify_type-"]:last').val();
        $('#select_classify_name').on('input', function() {
            var newName = $(this).val();
            var lastSelect = $('[id^="select_layer_classify_type-"]:last');
            var selectedOption = lastSelect.find('option:selected');
            selectedOption.text(newName);
        });

        $(document).on('change', '[id^="select_layer_classify_type-"]', function() {
            var selectedValue = $(this).val();
            var currentLevel = parseInt($(this).attr('data-level'));

            $('[id^="select_layer_classify_type-"]').each(function() {
                if (parseInt($(this).attr('data-level')) > currentLevel) {
                    $(this).remove();
                }
            });

            loadChildSelect(selectedValue, $('#child-select-container'), currentLevel + 1);

            var selectedText = $(this).find('option:selected').text();
            $('#select_classify_name').val(selectedText);

            lastSelectedLayerCodeValue = $('[id^="select_layer_classify_type-"]:last').val();
        });
    });

    function loadChildSelect(selectedValue, container, level) {
        $.ajax({
            url: '/get-child-codes/' + selectedValue,
            type: 'GET',
            success: function(data) {
                if (data.trim() !== '') {
                    var childSelect = $('<select disabled id="select_layer_classify_type-' + level + '" data-level="' +
                        level +
                        '" class="bg-white border-0 shadow text-gray-900 text-sm mb-1 rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5">' +
                        data + '</select>');
                    container.append(childSelect);
                }
            },
            error: function() {
                alert('Error occurred while fetching child types.');
            }
        });
    }

    //layer type select
    var isAttr = {{ $is_attr ? 'true' : 'false' }};
    var selectedLayerTypeIdForAttr = null;
    var selectedLayerTypeValue;

    $(document).ready(function() {
        initializeForm();
        $(document).off('change', '[id^="select_layer_type-"]').on('change', '[id^="select_layer_type-"]', function() {
            handleLayerTypeChange($(this));
            selectedLayerTypeIdForAttr = $(this).val(); 
            $('#layer_type').val(selectedLayerTypeIdForAttr);
            loadLayerAttributes();
        });

        $('#attribute_id').change(function() {
            loadLayerAttributes();
        });
    });

    function initializeForm() {
        lastSelectedLayerTypeValue = $('[id^="select_layer_type-"]:last').val();
        if (lastSelectedLayerTypeValue) {
            console.log("1");
            $('#layer_type').val(lastSelectedLayerTypeValue);
            loadLayerAttributes();
        }

        if (isAttr) {
            console.log("2"); //iishee oroogui
            $('#attribute_id').prop('checked', true);
            loadLayerAttributes();
        }
    }

    function handleLayerTypeChange(element) {
        console.log("5");
        var selectedValue = element.val();
        var currentLevel = parseInt(element.data('level'));

        $('[id^="select_layer_type-"]').each(function() {
            if (parseInt($(this).data('level')) > currentLevel) {
                $(this).remove();
            }
        });

        loadChildLayerTypeSelect(selectedValue, $('#child-select-type-container'), currentLevel + 1);
        lastSelectedLayerTypeValue = $('[id^="select_layer_type-"]:last').val();
        lastSelectedLayerTypeId = lastSelectedLayerTypeValue;
    }

    var last_attr_id;
    $('#attribute_values').on('change', function(){
        last_attr_id = $(this).val();
        $('#attribute_id').val(last_attr_id);
    })

    function loadLayerAttributes() {
        console.log(3);
        if ($('#attribute_id').is(':checked') && lastSelectedLayerTypeValue) {
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                url: '/get-layer-attribute', 
                type: 'POST', 
                data: {
                    parent_layer_type_id: selectedLayerTypeIdForAttr,
                    child_layer_type_id: lastSelectedLayerTypeValue,
                    attribute_id: $('#attribute_id').val()
                },
                success: function(response) {
                    var $attributeValues = $('#attribute_values');
                    if(response.success){
                        $attributeValues.empty();
                        $attributeValues.append('<option disabled selected>{{ trans('display.attribute_select')}}</option>');
                        response.data.forEach(function (item) {
                            if(item.attribute_id == response.attr_id){
                                $attributeValues.append(new Option(item.name, item.attribute_id, true, true));
                            } else {
                                $attributeValues.append(new Option(item.name, item.attribute_id));
                            }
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
            $('#attribute_values').addClass('hidden').empty();
        }
    }

    function loadChildLayerTypeSelect(selectedValue, container, level) {
        console.log("4");
        container.find('select').each(function() {
            if (parseInt($(this).data('level')) >= level) {
                $(this).remove();
            }
        });

        $.ajax({
            url: '/get-child-types/' + selectedValue,
            type: 'GET',
            success: function(data) {
                if (data.trim() !== '') {
                    container.find('select').each(function() {
                        if (parseInt($(this).data('level')) >= level) {
                            $(this).remove();
                        }
                    });
                    var childLayerTypeSelect = $('<select id="select_layer_type-' + level + '" data-level="' +
                        level +
                        '" class="bg-white border-0 shadow text-gray-900 text-sm mb-1 rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5">' +
                        data + '</select>');
                    container.append(childLayerTypeSelect);
                }
            },
            error: function() {
                alert('Error occurred while fetching child types.');
            }
        });    
    }

    //input mask
    $('#layer_classify_group_name').on('input', function() {
        var inputValue = this.value;
        var mongolianPattern = /^[А-ЯӨҮа-яөү-]/;
        if (!mongolianPattern.test(inputValue)) {
            this.value = inputValue.replace(/[^А-ЯӨҮа-яөү-]/g, '');
        }
        this.value = this.value.charAt(0).toUpperCase() + this.value.slice(1).toLowerCase();
    });

    // $('#layer_classify_code').on('input', function() {
    //     var inputValue = this.value;
    //     var mongolianPattern = /^[А-ЯӨҮа-яөү-]/;
    //     if (!mongolianPattern.test(inputValue)) {
    //         this.value = inputValue.replace(/[^А-ЯӨҮа-яөү-]/g, '');
    //     }
    //     this.value = this.value.charAt(0).toUpperCase() + this.value.slice(1).toLowerCase();
    // });

    $('#select_classify_name').on('input', function() {
        var inputValue = this.value;
        var mongolianPattern = /^[А-ЯӨҮа-яөү-]/;
        if (!mongolianPattern.test(inputValue)) {
            this.value = inputValue.replace(/[^А-ЯӨҮа-яөү-]/g, '');
        }
        this.value = this.value.charAt(0).toUpperCase() + this.value.slice(1).toLowerCase();
    });

    $("#selection").trigger('click');

    function layerCodeClassifyTypeSelect() {
        var select_layer_classify_type = document.getElementById("select_layer_classify_type-1");
        var select_layer_type = document.getElementById("select_layer_type");
        var layer_classify_code = document.getElementById("layer_classify_code");
        var layer_classify_group_name = document.getElementById("layer_classify_group_name");
        var select_classify_name = document.getElementById("select_classify_name");

        if ($("#add_lc").is(":checked")) {
            $(".layer_classify").show();
            $("#layer_classify_parent").hide();

            $('[id^="select_layer_classify_type-"]').each(function() {
                this.disabled = true;
            });
            layer_classify_group_name.disabled = true;
            select_classify_name.disabled = false;

        } else if ($("#add_lc_group").is(":checked")) {
            $(".layer_classify").hide();
            $("#layer_classify_parent").show();

            $('[id^="select_layer_classify_type-"]').each(function() {
                this.disabled = true; 
            });
            layer_classify_group_name.disabled = false;
            select_classify_name.disabled = true;
        }
    }

</script>