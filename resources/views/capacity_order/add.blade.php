<h3 class="p-2 pt-4 rounded-t-lg items-center text-center text-xl font-medium text-white bg-gradient-to-r from-lime-700 to-lime-300">Захиалга нэмэх</h3>
<form class="space-y-3 form px-6 pb-6 py-2" action="#" id="kt_modal_add_capacityOrder_form" method="POST" action="javascript:;">
    {{-- <div class="fv-row">
        <label for="order_date" class="block mb-1 text-sm font-medium text-gray-900">{{ trans('display.start_date') }}</label>
        <input type="date" autocomplete="off" name="order_date" id="order_date" class="bg-gray-50 border-gray-300 text-gray-900 text-sm rounded-lg  block w-full px-3 px-2" placeholder="Эхлэх огноо" required="" value="">
    </div> --}}
    <div class="fv-row">
        <label for="customer_register" class="block mb-1 text-sm font-medium text-gray-900">{{ trans('display.capacity_order') }}</label>
        <input type="text" autocomplete="off" name="customer_register" id="customer_register" class="bg-gray-50 border-gray-300 text-gray-900 text-sm rounded-lg  block w-full px-3 px-2" placeholder="{{ trans('display.search_company') }}" required="" value="">
        <input type="hidden" name="customer_id" id="customer_id" value="">
    </div>
    <div class="fv-row">
        <label for="description" class="block mb-1 text-sm font-medium text-gray-900">{{ trans('display.general_description') }}</label>
        <input type="text" autocomplete="off" name="description" id="description" class="bg-gray-50 border-gray-300 text-gray-900 text-sm rounded-lg  block w-full px-3 px-2" placeholder="Тайлбар" value="">
    </div>

    <div class="flex gap-2 items-center mt-2">
        <button type="reset" class=" w-1/2 text-lime-700 bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-sm px-5 py-2 text-center" id="reset-button" data-kt-capacityOrder-add-modal-action="cancel">
            <span class="indicator-label">{{ trans('display.cancel') }}</span>
        </button>
        <button type="submit" onclick="hide()" class="w-1/2 text-white bg-gradient-to-r from-lime-700 to-lime-300 shadow font-medium rounded-lg text-sm px-5 py-2 text-center" id="submit-button" data-kt--type-add-modal-action="submit">
            <span class="indicator-label">{{ trans('display.submit') }}</span>
        </button>
    </div>
</form>

<script src="{{ asset('js/typeahead.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/typeahead.js/0.11.1/typeahead.bundle.min.js"></script>

<script>
    $(document).ready(function() {
        var searchValue = new Bloodhound({
            datumTokenizer: Bloodhound.tokenizers.whitespace,
            queryTokenizer: Bloodhound.tokenizers.whitespace,
            remote: {
                url: '/household/search?query=%QUERY',
                wildcard: '%QUERY'
            }
        })


        $('#customer_register').typeahead({
            hint: true,
            highlight: true,
            minLength: 2
        }, {
            source: searchValue.ttAdapter(),
            display: function(data) {
                return data.person_register + ': ' + data.first_name;
            },
            templates: {
                empty: [
                    '<div class="px-2 py-1 text-xs text-gray-700 bg-gray-100 rounded-lg" role="alert">' +
                    '<span class="font-medium">{!! trans('Илэрц олдсонгүй') !!}</span>' +
                    '</div>'
                    // '<div class="list-group-item"></div>'
                ],
                suggestion: function(data) {
                    if (data.first_name !== null) {
                        return '<div class="px-2 py-2 text-xs text-gray-700 bg-gray-100 rounded-md hover:bg-gray-200" role="alert">' +
                            '<span class="font-medium">' + data.person_register + ': ' + data.name +
                            ' ' + data.first_name + '</span>' +
                            '</div>'
                    } else {
                        return '<div class="p-4 text-xs text-gray-700 bg-gray-100 rounded-lg">' +
                            data.person_register + ': ' + data.name + '</div>'
                    }
                }
            }
        }).on('typeahead:selected', function(evt, data, name) {
            $("#customer_id").val(data.person_id);
            $("#rancher_name").val(data.first_name);
        }).on('typeahead:change', function(evt, data) {
            if (data === '') {

                $("#customer_id").val('');
                $("#rancher_name").val('');
            }
        });
    });
</script>