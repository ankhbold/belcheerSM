<h3 class="p-2 pt-4 rounded-t-lg text-center items-center text-xl font-medium text-white bg-gradient-to-r from-lime-700 to-lime-300">{{trans('display.general_add')}}</h3>
<form action="#" method="POST" class="rounded-xl pb-4 overflow-y-auto max-h-[500px] space-y-3 form px-6 bg-gray-50 py-2" id="kt_modal_add_layer_type_form">
    <div class="fv-row text-sm mb-1 flex gap-4 items-center" id="selection" onclick="layerTypeSelect()">
        <div class="flex items-center mr-4">
            <input id="add_layer" type="radio" name="layer" checked value="add_layer" class="w-4 h-4 text-lime-400 bg-gray-100 border-gray-300 focus:ring-lime-400">
            <label for="add_layer" class="ml-2 text-gray-600 text-sm mb-1 font-normal">{{ trans('display.add_layer_type') }}</label>
        </div>
        <div class="flex items-center mr-4">
            <input id="add_group" type="radio" name="layer" value="add_group" class="w-4 h-4 text-lime-400 bg-gray-100 border-gray-300 focus:ring-lime-400">
            <label for="add_group" class="ml-2 text-gray-600 text-sm mb-1 font-normal">{{ trans('display.add_layer_group') }}</label>
        </div>
    </div>
    <div id="layer_type" class="flex flex-col gap-2">
        <div class="fv-row flex flex-col items-center gap-2 w-full">
            <div class="relative w-full">
                <label for="layer_type" class="block text-sm mb-1 font-normal text-gray-600">
                    {{ trans('display.select_layer_type') }}
                </label>
                <select id="dynamic-select" name="dynamic_select" required=""
                    class="bg-white border-0 shadow text-gray-900 text-sm mb-1 rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5">
                    <option value="" disabled selected hidden>{{ trans('display.select_layer_type') }}</option>
                    @foreach ($layerTypes as $type)
                        <option value="{{ $type->id }}">{{ $type->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="select-container relative w-full">
                <div id="child-select-container" class="fv-row flex flex-col items-center gap-2 w-full">
                </div>
            </div>
            <input class="hidden" name="layer_type_id" id="layer_type_id">
        </div>
        <div class="relative w-full">
            <label for="layer_type_name" class="block text-sm mb-1 font-normal text-gray-600 mb-1">{{trans('display.layer_type_name')}}</label>
            <input type="text" name="layer_type_name" id="layer_type_name" value="" autocomplete="off" required="" placeholder="{{trans('display.layer_type_name')}}" class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm mb-1 rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5">
        </div>

        <div class="hidden">
            <div class="flex items-center gap-2">
                <div class="relative flex flex-col w-1/2 text-sm text-gray-600">
                    <label for="layer_fill_color">{{trans('display.fill_color')}}</label>
                    <input id="layer_fill_color" name="fill_color" type="color">
                </div>
                <div class="relative w-1/2 flex flex-col text-sm text-gray-600">
                    <label for="layer_boundary_color">{{trans('display.boundary_color')}}</label>
                    <input id="layer_boundary_color" name="boundary_color" type="color">
                </div>
            </div>
            <div class="flex items-center gap-2">
                <div class="relative w-1/2 text-sm text-gray-600">
                    <label for="layer_boundary_width" class="block text-sm mb-1 font-normal text-gray-600 mb-1">{{trans('display.boundary_width')}}</label>
                    <input type="number" name="boundary_width" id="layer_boundary_width" value="" autocomplete="off" placeholder="{{trans('display.boundary_width')}}" class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm mb-1 rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5">
                </div>
                <div class="relative w-1/2 text-sm text-gray-600">
                    <label for="layer_opacity" class="block text-sm mb-1 font-normal text-gray-600 mb-1">{{trans('display.opacity')}}</label>
                    <input type="number" name="opacity" id="layer_opacity" value="" autocomplete="off" placeholder="{{trans('display.opacity')}}" class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm mb-1 rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5">
                </div>
            </div>
            <div class="flex items-center gap-2">
                <div class="relative flex flex-col w-1/2 text-sm text-gray-600">
                    <label for="zoom_fill_color">{{trans('display.zoom_fill_color')}}</label>
                    <input id="zoom_fill_color" name="zoom_fill_color" type="color" value="#DE8F07">
                </div>
                <div class="relative w-1/2 flex flex-col text-sm text-gray-600">
                    <label for="zoom_stroke_color">{{trans('display.zoom_stroke_color')}}</label>
                    <input id="zoom_stroke_color" name="zoom_stroke_color" type="color">
                </div>
            </div>
            <div class="flex items-center gap-2"> 
                <div class="relative w-1/2 text-sm text-gray-600">
                    <label for="stroke_width" class="block text-sm mb-1 font-normal text-gray-600 mb-1">{{trans('display.stroke_width')}}</label>
                    <input type="number" name="stroke_width" id="stroke_width" value="" autocomplete="off" placeholder="{{trans('display.stroke_width')}}" class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm mb-1 rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5">
                </div>
                <div class="relative w-1/2 text-sm text-gray-600">
                    <label for="point_radius" class="block text-sm mb-1 font-normal text-gray-600 mb-1">{{trans('display.point_radius')}}</label>
                    <input type="number" name="point_radius" id="point_radius" value="" autocomplete="off" placeholder="{{trans('display.point_radius')}}" class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm mb-1 rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5">
                </div>
            </div>
            <div class="flex items-center gap-2">
                <div class="text-sm text-gray-600">
                    <label for="point_zoom_level" class="block text-sm mb-1 font-normal text-gray-600 mb-1">{{trans('display.point_zoom_level')}}</label>
                    <input type="number" name="point_zoom_level" id="point_zoom_level" value="" autocomplete="off" placeholder="{{trans('display.point_zoom_level')}}" class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm mb-1 rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5">
                </div>
                <div class="text-sm text-gray-600">
                    <label for="zoom_opacity" class="block text-sm mb-1 font-normal text-gray-600 mb-1">{{trans('display.zoom_opacity')}}</label>
                    <input type="number" name="zoom_opacity" id="zoom_opacity" value="" autocomplete="off" placeholder="{{trans('display.zoom_opacity')}}" class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm mb-1 rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5">
                </div>
            </div>
        </div>
    </div>
    <div id="layer_parent" class="flex flex-col gap-2">
        <div class="relative w-full">
            <label for="layer_group_name" class="block text-sm mb-1 font-normal text-gray-600 mb-1">{{ trans('display.group_name') }}</label>
            <input type="text" name="layer_group_name" id="layer_group_name" value="" autocomplete="off" required="" placeholder="{{ trans('display.group_name') }}" class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm mb-1 rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5">
        </div>
    </div>
    <div class="relative w-full">
        <label for="layer_image" class="block text-sm mb-1 font-normal text-gray-600 mb-1">{{trans('display.image')}}</label>
        <input class="rounded-lg bg-white w-full shadow" type="file" name="image64" id="layer_image" autocomplete="off" placeholder="{{ trans('display.group_name') }}" value="" accept="image/*">
    </div>
    <div class="flex items-center gap-2 w-full pt-0">
        <button type="reset" onclick="hide()" class="w-1/2 text-lime-500 bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-sm mb-1 px-5 py-2.5 text-center" id="reset-button" data-kt--type-add-modal-action="cancel">
            <span class="indicator-label">{{ trans('display.cancel') }}</span>
        </button>
        <button type="submit" class="w-1/2 text-white bg-gradient-to-r from-lime-700 to-lime-300 shadow font-medium rounded-lg text-sm mb-1 px-5 py-2.5 text-center" id="submit-button" data-kt--type-add-modal-action="kt_modal_add_layer_type_form">
            <span class="indicator-label">{{ trans('display.submit') }}</span>
        </button>
    </div>
</form>
<script src="/js/plugins/jquery.inputmask/dist/jquery.inputmask.bundle.min.js"></script>
<script>
    var lastSelectedChildId;
    $(document).ready(function() {
        $('#dynamic-select').on('change', function() {
            var selectedValue = $(this).val();
            $('#child-select-container').empty();
            if (selectedValue) {
                loadChildSelect(selectedValue, $('#child-select-container'), 1);
            }
        });

        function loadChildSelect(selectedValue, container, level) {
            lastSelectedChildId = selectedValue;
            $('#layer_type_id').val(lastSelectedChildId);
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
                            loadChildSelect($(this).val(), container, level + 1);
                        });
                    }
                },
                error: function(xhr, textStatus, error) {
                    console.log(xhr.statusText);
                    console.log(textStatus);
                    console.log(error);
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
    $('#layer_group_name').on('input', function() {
        var inputValue = this.value;
        var mongolianPattern = /^[А-ЯӨҮа-яөү-]/;
        if (!mongolianPattern.test(inputValue)) {
            this.value = inputValue.replace(/[^А-ЯӨҮа-яөү-]/g, '');
        }
        this.value = this.value.charAt(0).toUpperCase() + this.value.slice(1).toLowerCase();
    });

    $('#layer_type_name').on('input', function() {
        var inputValue = this.value;
        var mongolianPattern = /^[А-ЯӨҮа-яөү-]/;
        if (!mongolianPattern.test(inputValue)) {
            this.value = inputValue.replace(/[^А-ЯӨҮа-яөү-]/g, '');
        }
        this.value = this.value.charAt(0).toUpperCase() + this.value.slice(1).toLowerCase();
    });

    $("#selection").trigger('click');

    function layerTypeSelect() {
        var layer_group_name = document.getElementById("layer_group_name");
        var layer_type = document.getElementById("layer_type");
        var layer_type_name = document.getElementById("layer_type_name");
        var layer_fill_color = document.getElementById("layer_fill_color");
        var layer_boundary_color = document.getElementById("layer_boundary_color");
        var layer_boundary_width = document.getElementById("layer_boundary_width");
        var layer_opacity = document.getElementById("layer_opacity");
        var layer_image = document.getElementById("layer_image");
        var layer_type_id = document.getElementById("layer_type_id");
        var dynamic_select = document.getElementById("dynamic-select");

        var point_zoom_level = document.getElementById("point_zoom_level");
        var point_radius = document.getElementById("point_radius");
        var zoom_fill_color = document.getElementById("zoom_fill_color");
        var zoom_opacity = document.getElementById("zoom_opacity");
        var stroke_width = document.getElementById("stroke_width");
        var zoom_stroke_color = document.getElementById("zoom_stroke_color");

        if ($("#add_layer").is(":checked")) {
            $("#layer_type").show();
            $("#layer_parent").hide();

            layer_group_name.disabled = true;
            layer_type_name.disabled = false;
            layer_fill_color.disabled = false;
            layer_boundary_color.disabled = false;
            layer_boundary_width.disabled = false;
            layer_opacity.disabled = false;
            layer_image.disabled = false;
            layer_type_id.disabled = false;
            dynamic_select.disabled = false;
            point_zoom_level.disabled = false;
            point_radius.disabled = false;
            zoom_fill_color.disabled = false;
            zoom_opacity.disabled = false;
            stroke_width.disabled = false;
            zoom_stroke_color.disabled = false;
        } else if ($("#add_group").is(":checked")) {
            $("#layer_type").hide();
            $("#layer_parent").show();

            layer_group_name.disabled = false;
            layer_type_name.disabled = true;
            layer_fill_color.disabled = true;
            layer_boundary_color.disabled = true;
            layer_boundary_width.disabled = true;
            layer_opacity.disabled = true;
            layer_image.disabled = false;
            layer_type_id.disabled = true;
            dynamic_select.disabled = true;
            point_zoom_level.disabled = true;
            point_radius.disabled = true;
            zoom_fill_color.disabled = true;
            zoom_opacity.disabled = true;
            stroke_width.disabled = true;
            stroke_width.disabled = true;
        }
    }
</script>