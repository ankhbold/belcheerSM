<h3 class="p-2 pt-4 rounded-t-lg items-center text-center text-xl font-medium text-white bg-gradient-to-r from-lime-700 to-lime-300"> Малчин өрх бүртгэх</h3>
<form class="space-y-3 form px-6 pb-6 pt-2" action="#" id="kt_modal_add_household_form" method="POST" action="javascript:;">
    <div class="flex gap-2 items-center">
        <div class="relative w-full">
            <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none w-full xl:w-auto">
                <svg class="w-5 h-5 text-gray-500" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"></path>
                </svg>
            </div>
            <input type="text" id="person_register" required class="typeahead placeholder-text-medium block p-2 pl-10 w-full text-sm rounded-lg shadow border-0 focus:ring-0" placeholder="{{ trans('display.search_company') }}">
            <input type="hidden" name="rancher_person_id" id="rancher_person_id" value="">
        </div>
    </div>
    <div class="flex items-center gap-2">
        <div class="relative w-1/2">
            <label for="rancher_name" class="block mb-2 text-sm font-medium text-gray-700">{{ trans('display.household_group_head') }}</label>
            <input type="text" autocomplete="off" name="rancher_name" id="rancher_name" class="bg-white shadow border-0 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2" placeholder="Өрхийн тэргүүн" required="" value="">
        </div>
        <div class="relative w-1/2">
            <label for="member_role" class="block mb-2 text-sm font-medium text-gray-700">Хэн болох</label>
            <select id="member_role" name="member_role" requicyan="" class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2">
                @foreach($member_roles as $role)
                <option value="{{ @$role->id }}">{{ @$role->name }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="flex gap-2 items-center">
        <button type="reset" class="w-1/2 text-lime-700 bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-sm px-4 py-2 text-center" id="reset-button" kt-household-add-modal-action="cancel">
            <span class="indicator-label">{{ trans('display.cancel') }}</span>
        </button>
        <button type="submit" class="w-1/2 text-white bg-gradient-to-r from-lime-700 to-lime-300 shadow font-medium rounded-lg text-sm px-4 py-2 text-center" id="submit-button" data-kt--type-add-modal-action="submit">
            <span class="indicator-label">{{ trans('display.submit') }}</span>
        </button>
    </div>
</form>
<script src="https://cdnjs.cloudflare.com/ajax/libs/typeahead.js/0.11.1/typeahead.bundle.min.js"></script>
<script src="/js/plugins/jquery.inputmask/dist/jquery.inputmask.bundle.min.js"></script>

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

        $('#person_register').typeahead({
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
                    '<div class="px-2 py-1 text-xs text-gray-700 bg-gray-100 rounded-lg" role="alert">' +
                    '<span class="font-medium">{!! trans('Илэрц олдсонгүй') !!}</span>' +
                    '</div>'
                    // '<div class="list-group-item"></div>'
                ],
                suggestion: function(data) {
                    if (data.first_name !== null) {
                        return '<div class="px-2 py-2 text-xs text-gray-700 bg-gray-100 rounded-md hover:bg-gray-200" role="alert">' +
                            '<span class="font-medium">' + data.person_register + ': ' + data.first_name +
                            ' ' + data.name + '</span>' +
                            '</div>'
                    } else {
                        return '<div class="p-4 text-xs text-gray-700 bg-gray-100 rounded-lg">' +
                            data.person_register + ': ' + data.name + '</div>'
                    }
                }
            }
        }).on('typeahead:selected', function(evt, data, name) {
            $("#rancher_person_id").val(data.person_id);
            $("#rancher_name").val(data.first_name);
        }).on('typeahead:change', function(evt, data) {
            if (data === '') {

                $("#rancher_person_id").val('');
                $("#rancher_name").val('');
            }
        });
    });
</script>