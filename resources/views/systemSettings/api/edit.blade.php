<h3 class="p-2 pt-4 rounded-t-lg items-center text-center text-xl font-medium text-white bg-gradient-to-r from-lime-700 to-lime-300">
    {{ trans('display.general_edit') }}
</h3>
<form class="space-y-3 form px-6 py-4 bg-gray-50 rounded-b-lg" action="#" id="kt_modal_edit_api_form" method="POST" action="javascript:;">
    <div class="fv-row">
        <label for="api_url" class="block mb-1 text-sm font-normal text-gray-600">{{ trans('display.general_api_url') }}</label>
        <input type="text" autocomplete="off" name="api_url" id="api_url" class="bg-white border-0 shadow text-gray-900 text-sm rounded-lg focus:ring-lime-700 focus:border-lime-700 block w-full p-2.5"  required="" value="{{@$api->api_url}}">
    </div>
    <div class="flex gap-3 items-center">
        <div class="fv-row w-1/2">
            <label for="api_layer_type_id" class="block mb-1 text-sm font-normal text-gray-600">{{ trans('display.layer_type') }}</label>
            <select id="api_layer_type_id" required="" name="api_layer_type_id" class="bg-white border-0 shadow shadow text-gray-900 text-sm mb-1 rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5">
                @foreach ($layerTypes as $type)
                    <option value="{{ $type->layer_type_id }}" {{ @$parentId == $type->layer_type_id ? 'selected' : '' }}>
                        {{ $type->layer_name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="fv-row w-1/2">
            <label for="api_layer_name" class="block mb-1 text-sm font-normal text-gray-600">{{ trans('display.layer_type_name') }}</label>
            <select id="api_layer_name"  name="layer_type_id" class="bg-white border-0 shadow shadow text-gray-900 text-sm mb-1 rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5">
            <option value="{{ @$api->layer_type_id }}" selected>
                {{ @$api->layer_name }}
            </option>
            </select>
            <input id="layer_name" name="layer_name" class="hidden">
        </div>
    </div>
    <div class="flex gap-3 items-center">
        <div class="fv-row w-1/2">
            <label for="respondent_company" class="block mb-1 text-sm font-normal text-gray-600">{{ trans('display.respondent_company') }}</label>
            <input type="text" autocomplete="off" name="respondent_company" id="respondent_company" class="bg-white border-0 shadow text-gray-900 text-sm rounded-lg focus:ring-lime-700 focus:border-lime-700 block w-full p-2.5"  required="" value="{{@$$api->person_id}}">
            <input type="hidden" name="person_id" id="api_person_id" value="{{@$api->person_id}}">
        </div>
        <div class="fv-row w-1/2">
            <label for="api_username" class="block mb-1 text-sm font-normal text-gray-600">{{ trans('display.role_name') }}</label>
            <input type="text" autocomplete="off" name="username" id="api_username" class="bg-white border-0 shadow text-gray-900 text-sm rounded-lg focus:ring-lime-700 focus:border-lime-700 block w-full p-2.5"  required="" value="{{@$api->username}}">
        </div>
    </div>
    <div class="flex gap-3 items-center">
        <div class="fv-row w-1/2">
            <label for="test_params" class="block mb-1 text-sm font-normal text-gray-600">{{ trans('display.test_params') }}</label>
            <input type="text" autocomplete="off" name="test_params" id="test_params" class="bg-white border-0 shadow text-gray-900 text-sm rounded-lg focus:ring-lime-700 focus:border-lime-700 block w-full p-2.5"  value="{{@$api->test_params}}">
        </div>
        <div class="fv-row w-1/2">
            <label for="api_password" class="block mb-1 text-sm font-normal text-gray-600">{{ trans('display.general_password') }}</label>
            <input type="code" autocomplete="off" name="password" id="api_password" class="bg-white border-0 shadow text-gray-900 text-sm rounded-lg focus:ring-lime-700 focus:border-lime-700 block w-full p-2.5"   value="{{@$api->password}}">
        </div>
    </div>
    <div class="fv-row">
        <label for="api_description" class="block mb-1 text-sm font-normal text-gray-600">{{ trans('display.general_description') }}</label>
        <input type="text" autocomplete="off" name="description" id="api_description" class="bg-white border-0 shadow text-gray-900 text-sm rounded-lg focus:ring-lime-700 focus:border-lime-700 block w-full p-2.5"  value="{{@$api->description}}">
    </div>
    <div class="fv-row">
        <label for="is_wms" class="block mb-1 text-sm font-normal text-gray-600">{{ trans('display.general_is_active') }}</label>
        <input type="checkbox" name="is_wms" id="is_wms" class="w-5 h-5 bg-gray-50 border border-gray-300 text-lime-700 text-sm rounded-lg focus:ring-lime-700 focus:border-lime-700 block p-2.5" checked="{{@$api->is_wms}}" >
    </div>
    <div class="flex gap-2 items-center">
        <button type="reset" class=" w-1/2 text-lime-700 bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-sm px-5 py-2.5 text-center" id="reset-button" data-kt-api-edit-modal-action="cancel">
            <span class="indicator-label">{{ trans('display.cancel') }}</span>
        </button>
        <button type="submit" class="w-1/2 text-white bg-gradient-to-r from-lime-700 to-lime-300 shadow font-medium rounded-lg text-sm px-5 py-2.5 text-center" id="submit-button" data-kt--type-edit-modal-action="submit">
            <span class="indicator-label">{{ trans('display.submit') }}</span>
        </button>
    </div>
</form>
<script src="/js/plugins/jquery.inputmask/dist/jquery.inputmask.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/typeahead.js/0.11.1/typeahead.bundle.min.js"></script>
<script src="{{ asset('js/typeahead.js') }}"></script>
<script>
    
    $("#api_layer_type_id").on('change', function() {
        $("#api_layer_name").html('');
        var layerType = $(this).val();
        if (layerType) {
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                url: "/get-child-types/" + layerType,
                type: 'get',
                success: function(response) {
                    $("#api_layer_name").append(response);
                },
                error: function(xhr, textStatus, error) {
                    console.log(xhr.statusText);
                    console.log(textStatus);
                    console.log(error);
                },
                async: false,
            }).done(function(data) {});
        } else {
            $("#api_layer_name").val(null).trigger('change');
        }
    });
    $("#api_layer_name").on('change', function() {
        var selectedIndex = $(this)[0].selectedIndex;
        console.log($("#api_layer_name")[0].options[selectedIndex].text);
        $("#layer_name").val($("#api_layer_name")[0].options[selectedIndex].text);

    });
</script>
<script>
    $(document).ready(function() {
        var searchValue = new Bloodhound({
            datumTokenizer: Bloodhound.tokenizers.whitespace,
            queryTokenizer: Bloodhound.tokenizers.whitespace,
            remote: {
                url: '/household/search?query=%QUERY',
                wildcard: '%QUERY'
            }
        });
        var selectedIndex = $("#api_layer_name")[0].selectedIndex;
        $("#layer_name").val($("#api_layer_name")[0].options[selectedIndex].text);


        $('#respondent_company').typeahead({
            hint: true,
            highlight: true,
            minLength: 2
        }, {
            source: searchValue.ttAdapter(),
            display: function(data) {
                return data.person_register + ': ' + data.name;
            },
            templates: {
                empty: [
                    `<div class="px-2 py-1 text-xs text-gray-700 bg-gray-100 rounded-lg" role="alert">
                    <span class="font-medium">{!! trans(' display.search_no_result ') !!}</span>
                    </div>`
                    // '<div class="list-group-item"></div>'
                ],
                suggestion: function(data) {
                    if (data.first_name !== null) {
                        return '<div class="px-2 py-2 text-xs text-gray-700 bg-gray-100 rounded-md hover:bg-gray-200" role="alert">' +
                            '<span class="font-medium">' + data.person_register + ': ' + data.name +
                            '</span>' +
                            '</div>'
                    } else {
                        return '<div class="p-4 text-xs text-gray-700 bg-gray-100 rounded-lg">' +
                            data.person_register + ': ' + data.name + '</div>'
                    }
                }
            }
        }).on('typeahead:selected', function(evt, data, name) {
            $("#api_person_id").val(data.person_id);
        }).on('typeahead:change', function(evt, data) {
            if (data === '') {
                $("#api_person_id").val('');
            }
        });
    });
</script>