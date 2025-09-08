<h3 class="p-2 pt-4 rounded-t-lg items-center text-center text-xl font-medium text-white bg-gradient-to-r from-lime-700 to-lime-300">Малчин өрх нэмэх</h3>
<form class="space-y-3 form px-6 pb-6 pt-2" id="kt_modal_add_rancher_household" method="POST" action="#" tabindex="-1" aria-hidden="true">
    <div class="fv-row">
        <label for="pasture_type_name" class="block mb-1 text-sm font-medium text-gray-900">Улирал</label>
        <input type="text" name="pasture_type_name" id="pasture_type_name" value="{{ $pasture_type_name->name}}" placeholder="Улирал" required="" class="bg-gray-50 border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full px-3 px-2"  readonly autocomplete="off">
    </div>
    <div class="fv-row">
        <label for="boss_register" class="block mb-1 text-sm font-medium text-gray-900">Малчин өрхийн тэргүүн</label>
        <input type="text" name="boss_register" id="boss_register" value=""  placeholder="Регистрийн дугаараар хайх" required="" class="bg-gray-50 border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full px-3 px-2" autocomplete="off">
        <input id="boss_id" name="boss_id" type="text" class="hidden" value="">
        <input id="capacity_layer_map_id" name="capacity_layer_map_id" type="text" class="hidden" value="{{ $id}}">
        <input id="pasture_type" name="pasture_type" type="text" class="hidden" value="{{ $pasture_type}}">
    </div>
    <div class="fv-row">
        <label for="person_name" class="block mb-1 text-sm font-medium text-gray-900">{{ trans('display.general_name') }}</label>
        <input type="text" name="person_name" id="person_name" value="" placeholder="{{ trans('display.general_name') }}" required="" class="bg-gray-50 border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full px-3 px-2" readonly autocomplete="off">
    </div>
    <div class="flex gap-2 items-center">
        <button type="reset" onclick="hideOther()" class=" w-1/2 text-lime-700 bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-sm px-5 py-2.5 text-center" id="reset-button" data-kt-household-add-modal-action="cancel">
            <span class="indicator-label">{{ trans('display.cancel') }}</span>
        </button>
        <button type="submit" class="w-1/2 text-white bg-gradient-to-r from-lime-700 to-lime-300 shadow font-medium rounded-lg text-sm px-5 py-2.5 text-center" id="submit-button" data-kt--type-add-modal-action="submit">
            <span class="indicator-label">{{ trans('display.submit') }}</span>
        </button>
    </div>          
    <input class="hidden " value={{ $id}} id="layer_map_id">  
</form>

<script>
    $(document).ready(function() {
        var id = $('#layer_map_id').val(); 
        console.log(id);
        var noResultsMessage = "Тухайн улиралд малчин өрх олдсонгүй.";
        var name= '';
        var searchValue = new Bloodhound({
            datumTokenizer: Bloodhound.tokenizers.whitespace,
            queryTokenizer: Bloodhound.tokenizers.whitespace,
            remote: {
                url: '/boss/search?query=%QUERY&pasture_type=%PASTURE_TYPE&id=%LAYER_MAP_ID',
                wildcard: '%QUERY',
                replace: function(url, query) {
                    var pastureType = $('#pasture_type').val(); 
                    var layerMapId = $('#layer_map_id').val(); 
                    return url.replace('%QUERY', encodeURIComponent(query))
                        .replace('%PASTURE_TYPE', encodeURIComponent(pastureType))
                        .replace('%LAYER_MAP_ID', encodeURIComponent(layerMapId));
                }
            },
           
        });

        $('#boss_register').typeahead({
            hint: true,
            highlight: true,
            minLength: 2
        }, {
            source: function (query, syncResults, asyncResults) {
                var pastureType = $('#pasture_type').val();
                var url = '/boss/search?query=' + encodeURIComponent(query) + '&pasture_type=' + encodeURIComponent(pastureType);
                $.get(url, function(data) {
                    if (data.success) {
                        asyncResults(data.data);
                        
                    } else {
                        noResultsMessage = data.message;
                        if (data.data.length > 0 && data.data[0].hasOwnProperty('first_name')) {
                            name = data.data[0].first_name;
                        }
                        asyncResults([]); 
                    }
                });
            
            },
            display: function(data) {
                return data.person_register + ': ' + data.first_name;
            },
            templates: {
                empty: function () {
                    return [
                        '<div class="px-2 py-1 text-xs text-gray-700 bg-gray-100 rounded-lg" role="alert">' +
                        '<span class="font-medium">' +name +': ' + noResultsMessage + '</span>' +
                        '</div>'
                    ].join('\n');
                }, 
                suggestion: function(data) {
                    if (data.first_name !== null) {
                        return '<div class="px-2 py-2 text-xs text-gray-700 bg-gray-100 rounded-md hover:bg-gray-200" role="alert">' +
                                    '<span>' + '<strong>' + data.person_register + ': ' + data.group_name + '</strong>' + ' ' + data.current_year + '-' + data.pasture_type_name + '</span>' + '</div>'
                    } else {
                        return '<div class="px-2 py-2 text-xs text-gray-700 bg-gray-100 rounded-md hover:bg-gray-200" role="alert">' +
                                '<span>' + data.person_register + ': ' + 'Information not available' + '</span>' +
                                '</div>'
                    }
                }
            }
        }).on('typeahead:selected', function(evt, data, name) {
            $("#boss_id").val(data.person_id);
            $("#person_name").val(data.first_name);
        }).on('typeahead:change', function(evt, data) {
            if (data === '') {
            $("#boss_id").val('');
            $("#person_name").val('');
            }
        });
    });
</script>