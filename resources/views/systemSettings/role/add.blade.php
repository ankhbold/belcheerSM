<h3 class="p-2 pt-4 rounded-t-lg items-center text-center text-lg font-medium text-white bg-gradient-to-r from-lime-700 to-lime-300">
    {{ trans('display.add_role') }}
</h3>
<form action="#" method="POST" action="javascript:;" class="overflow-y-auto h-auto space-y-3 form px-6 pb-4 bg-gray-50 py-2 rounded-b-lg" id="kt_modal_add_role_type_form">
    <div class="flex justify-between gap-2">
        <div class="relative w-3/4">
        </div>
    </div>
    <div class="fv-row">
        <label for="code" class="block mb-2 text-sm font-medium text-gray-900">Код</label>
        <input type="number" autocomplete="off" name="code" id="code" class="bg-gray-50 border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5" placeholder="Код" required="" value="">
    </div>
    <div class="fv-row">
        <label for="name" class="block mb-2 text-sm font-medium text-gray-900"> Нэр</label>
        <input type="text" autocomplete="off" name="name" id="name" class="bg-gray-50 border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5" placeholder="нэр" required="" value="">
    </div>
    <div class="fv-row">
        <label for="description" class="block mb-2 text-sm font-medium text-gray-900">Тайлбар</label>
        <input type="text" autocomplete="off" name="description" id="description" class="bg-gray-50 border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5" placeholder="Тайлбар" required="" value="">
    </div>
    <div class="flex gap-2 items-center">
        <button type="reset" class=" w-1/2 text-lime-700 bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-sm px-5 py-2.5 text-center" id="close" data-kt-role-add-modal-action="cancel">
            <span class="indicator-label">{{ trans('display.cancel') }}</span>
        </button>
        <button type="submit" class="w-1/2 text-white bg-gradient-to-r from-lime-700 to-lime-300 shadow font-medium rounded-lg text-sm px-5 py-2.5 text-center" id="submit-button" data-kt--type-add-modal-action="submit">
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
                url: '/role/search?query=%QUERY',
                wildcard: '%QUERY'
            }
        })


        $('#code').typeahead({
            hint: true,
            highlight: true,
            minLength: 2
        }, {
            source: searchValue.ttAdapter(),
            display: function(data) {
                return data.code + ': ' + data.name;
            },
            templates: {
                empty: [
                    '<div class="px-2 py-1 text-xs text-gray-700 bg-gray-100 rounded-lg" role="alert">' +
                    '<span class="font-medium">{!! trans('display.search_no_result ') !!}</span>' +
                    '</div>'
                ],
                suggestion: function(data) {
                    if (data.name !== null) {
                        return '<div class="px-2 py-2 text-xs text-gray-700 bg-gray-100 rounded-md hover:bg-gray-200" role="alert">' +
                            '<span class="font-medium">' + data.code + ': ' + data.name +
                            ' ' + data.name + '</span>' +
                            '</div>'
                    } else {
                        return '<div class="p-4 text-xs text-gray-700 bg-gray-100 rounded-lg">' +
                            data.code + ': ' + data.name + '</div>'
                    }
                }
            }
        }).on('typeahead:selected', function(evt, data, name) {
            $("#role_id").val(data.role_menu_id);
            $("#code").val(data.name);
        }).on('typeahead:change', function(evt, data) {
            if (data === '') {

                $("#role_id").val('');
                $("#name").val('');
            }
        });
    });

    $('#name').on('input', function() {
        var inputValue = this.value;
        var mongolianPattern = /^[А-ЯӨҮа-яөү-]/;
        if (!mongolianPattern.test(inputValue)) {
            this.value = inputValue.replace(/[^А-ЯӨҮа-яөү-]/g, '');
        }
        this.value = this.value.charAt(0).toUpperCase() + this.value.slice(1).toLowerCase();
    });

    $('#description').on('input', function() {
        var inputValue = this.value;
        var mongolianPattern = /^[А-ЯӨҮа-яөү-]/;
        if (!mongolianPattern.test(inputValue)) {
            this.value = inputValue.replace(/[^А-ЯӨҮа-яөү-]/g, '');
        }
        this.value = this.value.charAt(0).toUpperCase() + this.value.slice(1).toLowerCase();
    });
</script>