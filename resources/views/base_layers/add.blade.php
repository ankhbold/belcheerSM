<h3 class="p-2 pt-4 rounded-t-lg items-center text-center text-xl font-medium text-white bg-gradient-to-r from-lime-700 to-lime-300">
    {{ trans('display.general_add') }}
</h3>
<form class="space-y-3 form px-6 py-4 bg-gray-50 rounded-b-lg" id="kt_modal_add_api_form">
    <div class="form-group cursor-pointer">
        <label for="shapes" class="block mb-1 text-sm font-normal text-gray-600">{{ trans('display.shape_file_input_description') }}</label>
        <label for="shapes" class="bg-white hover:bg-lime-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center whitespace-nowrap cursor-pointer">Shape файлаас оруулах</label>
        <input type="file" name="shapes" id="shapes" multiple="multiple" class="form-control hidden">
        <input type="text" name="shape_validation" id="shape_validation" multiple="multiple" class="form-control hidden" required>
    </div>
    <div>
        <ul id="file_list"></ul>
    </div>
    <div class="fv-row">
        <label for="layer_type" class="block mb-1 text-sm font-normal text-gray-600"> Давхаргын төрөл </label>
        <select id="layer_type" name="layer_type" required class="bg-white border-0 shadow shadow text-gray-900 text-sm mb-1 rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5">
            <option value="">{{trans('display.select')}}</option>
        </select>
    </div>
    <div class="fv-row">
        <label for="classify" class="block mb-1 text-sm font-normal text-gray-600">{{ trans('display.layer_classify_name') }}</label>
        <select id="classify" required name="classify" class="bg-white border-0 shadow shadow text-gray-900 text-sm mb-1 rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5">
            <option value="" selected>{{trans('display.select')}}</option>
        </select>
    </div>
    <div class="fv-row">
        <label for="name" class="block mb-1 text-sm font-normal text-gray-600">{{ trans('display.general_name') }}</label>
        <input id="name" name="name" required class="bg-white border-0 shadow shadow text-gray-900 text-sm mb-1 rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5">
    </div>
    <div class="flex gap-2 items-center">
        <button type="reset" class=" w-1/2 text-lime-700 bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-sm px-5 py-2.5 text-center" id="reset-button" data-kt-base-layers-add-modal-action="cancel">
            <span class="indicator-label">{{ trans('display.cancel') }}</span>
        </button>
        <button type="submit" class="w-1/2 text-white bg-gradient-to-r from-lime-700 to-lime-300 shadow font-medium rounded-lg text-sm px-5 py-2.5 text-center" id="add-submit-button" data-kt--type-add-modal-action="submit">
            <span class="indicator-label">{{ trans('display.submit') }}</span>
        </button>
    </div>
</form>
<script src="/js/plugins/jquery.inputmask/dist/jquery.inputmask.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/typeahead.js/0.11.1/typeahead.bundle.min.js"></script>
<script src="{{ asset('js/typeahead.js') }}"></script>
<script>
    // Create select element
    var layer_type_select = $('#layer_type');
    var classify_select = $('#classify');
    $(document).ready(function() {
        $.ajax({
            headers: {'X-CSRF-TOKEN': csrfToken},
            url: '/base_layer/layer_types',
            type: 'POST',
            success: function(data) {
                if (data.length !== 0) {
                    data.forEach(el => {
                        var opt = document.createElement('option');
                        opt.value = el.layer_type_id;
                        opt.innerHTML = el.name;
                        layer_type_select.append(opt);
                    });
                }
            },
        });

        $.ajax({
            headers: {'X-CSRF-TOKEN': csrfToken},
            url: '/base_layer/layer_code_classify',
            type: 'POST',
            data: {
                layer_type_id: layer_type_select.val() ? layer_type_select.val() : ""
            },
            success: function(data) {
                if (data.length !== 0) {
                    data.forEach(el => {
                        var opt = document.createElement('option');
                        opt.value = el.layer_code_classify_id;
                        opt.innerHTML = el.name;
                        classify_select.append(opt);
                    });

                }
            }
        });
    });


    $("#shapes").change(function() {
        var output = document.getElementById("file_list");
        output.innerHTML = '';
        let files = this.files;
        let shape_validation = document.getElementById("shape_validation");
        var valid_file_count = 0;
        let fileNames = [];
        for (var i=0; i<files.length; i++) {
            var item = document.createElement("li");
            var fileExtension = files[i].name.split(".").pop();
            var fileName = files[i].name.split(".")[0];

            if (fileExtension === "shp" || fileExtension === "shx" || fileExtension === "dbf") {
                valid_file_count++;
                fileNames.push(fileName);
                file_name = "";
                item.innerHTML = '<span class="text-sm font-normal text-green-500">' + files[i].name + '</span>';
            } else {
                item.innerHTML = '<span class="text-sm font-normal text-red-500">' + files[i].name + '</span>';
            }
            output.appendChild(item);
            if(valid_file_count === 3 && fileNames.every(name => name === fileNames[0])) {
                shape_validation.value = "valid";
            } else {
                shape_validation.value = null;
            }
        }
    });

    layer_type_select.change(function () {

        $('#classify option').each(function() {
            if ( $(this).val() !== '' ) {
                $(this).remove();
            }
        });
        $.ajax({
            headers: {'X-CSRF-TOKEN': csrfToken},
            url: '/base_layer/layer_code_classify',
            type: 'POST',
            data: {
                layer_type_id: layer_type_select.val() ? layer_type_select.val() : ""
            },
            success: function(data) {
                if (data.length !== 0) {
                    if (data.length === 1) {
                        var option = document.createElement('option');
                        option.value = data[0].layer_code_classify_id;
                        option.innerHTML = data[0].name;
                        classify_select.append(option);
                        option.selected = true;

                    } else {
                        data.forEach(el => {
                            var option = document.createElement('option');
                            option.value = el.layer_code_classify_id;
                            option.innerHTML = el.name;
                            classify_select.append(option);
                        });
                    }
                }
            },
        });
    });
</script>
