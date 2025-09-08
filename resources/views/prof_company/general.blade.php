
    <div class="hello">
        <div class="relative h-full overflow-y-auto p-2">
            <div class="flex flex-col lg:flex-row gap-2 justify-between mb-2">
                <div class="flex flex-col lg:flex-row gap-2" data-kt-prof-company-table-filter="form">
                    <div class="relative">
                        <div class="flex absolute inset-y-0 left-0 top-0 p-3 pointer-events-none">
                            <svg class="w-5 h-5 text-gray-500" aria-hidden="true" fill="currentColor"
                                viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd"
                                    d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                                    clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <input type="number" id="profCompany-registr"
                            class="block pr-2 py-2.5 pl-10 w-1/2 lg:w-auto text-sm text-gray-900 bg-white rounded-lg border-gray-300 focus:ring-lime-500 focus:border-lime-500"
                            placeholder="Регистрийн дугаар">
                    </div>
                    <div class="relative">
                        <div class="flex absolute inset-y-0 left-0 top-0 p-3 pointer-events-none">
                            <svg class="w-5 h-5 text-gray-500" aria-hidden="true" fill="currentColor"
                                viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd"
                                    d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                                    clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <input type="text" id="profCompany-name"
                            class="block pr-2 py-2.5 pl-10 w-1/2 lg:w-auto text-sm text-gray-900 bg-white rounded-lg border-gray-300 focus:ring-lime-500 focus:border-lime-500"
                            placeholder="Нэр">
                    </div>
                    <div class="flex flex-row gap-2">
                        <div class="relative">
                            <div class="flex inset-y-0 left-0 items-center w-full">
                                <button type="submit" id="search-cancel-profCompany-settings"
                                    class="bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center whitespace-nowrap">{{ trans('display.clear') }}</button>
                            </div>
                        </div>
                        <div class="relative">
                            <div class="flex inset-y-0 left-0 items-center w-full">
                                <button type="submit" id="search-button-profCompany-settings"
                                    class="bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center whitespace-nowrap"
                                    data-kt-prof-company-table-filter="filter">{{ trans('display.search') }}</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-toolbar">
                    <div class="d-flex justify-content-end" data-kt-profCompany-table-toolbar="base">
                        <button id="openModalButton"
                            class="bg-white shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center whitespace-nowrap">
                            {{ trans('display.add_profCompany') }}
                        </button>
                    </div>
                    <!-- Add this backdrop div -->
                    <div class="kt_modal_backdrop hidden fixed inset-0 bg-black bg-opacity-50 z-40"></div>
                    <div id="kt_modal_add_profCompany" tabindex="-1" aria-hidden="true"
                        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 w-full md:inset-0 h-modal justify-center items-center"
                        id="fmodal">
                        <div class="relative p-4 w-full max-w-md h-full flex items-center"
                            style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);">
                            <div class="relative bg-white rounded-xl shadow w-96">
                                <button type="button" id="close-button"
                                    class="absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center"
                                    data-modal-toggle="kt_modal_add_profCompany">
                                    <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd"
                                            d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                    <span class="sr-only">Close modal</span>
                                </button>
                                <div class="p-0" id="fmodal">
                                    <h3
                                        class="p-2 pt-4 rounded-t-lg text-center items-center text-xl font-medium text-white bg-gradient-to-r from-lime-700 to-lime-300">
                                        {{ trans('display.new_company') }}</h3>
                                    {{-- <form class="space-y-3 form pb-6 px-6" id="prof-company-add-from" method="POST"> --}}
                                    <div class="rounded-b-lg overflow-y-auto h-auto space-y-3 form px-6 pb-4 bg-gray-50 py-2">
                                        <div>
                                            <label for="email"
                                                class="block mb-2 text-sm font-medium text-gray-900">{{ trans('display.search_company') }}</label>
                                            <input type="text" name="search-person" id="search-person"
                                                class="bg-white border-0 shadow text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5">
                                            <input type="hidden" name="person_id" id="person_id"
                                                class="bg-white border-0 shadow text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5"
                                                placeholder="АА12345678" required="">
                                        </div>
                                        <div>
                                            <label for="email"
                                                class="block mb-2 text-sm font-medium text-gray-900">{{ trans('display.name_company') }}</label>
                                            <input type="text" name="search-person-name" id="search-person-name"
                                                readonly
                                                class="bg-white border-0 shadow text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5">
                                        </div>
                                        <div class="flex items-center gap-2 w-full">
                                            <button id="reset-button" type="close"
                                                class="w-1/2 text-lime-700 bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-sm mb-1 px-5 py-2.5 text-center"
                                                id="reset-button" data-kt-profCompany-modal-action="cancel">
                                                <span class="indicator-label">{{ trans('display.cancel') }}</span>
                                            </button>
                                            <button type="submit"
                                                class="w-1/2 text-white bg-gradient-to-r from-lime-700 to-lime-300 shadow font-medium rounded-lg text-sm mb-1 px-5 py-2.5 text-center"
                                                id="submit-button" onclick="save_pro_company()">
                                                <span class="indicator-label">{{ trans('display.submit') }}</span>
                                            </button>
                                        </div>
                                    </div>
                                    {{-- </form> --}}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal fade" id="kt_modal_edit_profCompany" tabindex="-1" aria-hidden="true">
                        <!--begin::Modal dialog-->
                        <div class="modal-dialog modal-dialog-centered mw-650px">
                            <!--begin::Modal content-->
                            <div class="modal-content">
                                <!--end::Modal header-->
                                <!--begin::Modal body-->
                                {{-- <div class="modal-body scroll-y mx-5 mx-xl-15 my-7" id="edit_modal_body">
                                    </div> --}}
                                <!--end::Modal body-->
                            </div>
                            <!--end::Modal content-->
                        </div>
                        <!--end::Modal dialog-->
                    </div>
                </div>
            </div>
            <div class="relative overflow-x-auto shadow-md rounded-lg">
                <table class="w-full text-sm text-left text-gray-500" id="kt_table_profCompany">
                    <thead class="text-xs text-gray-700 bg-gray-50">
                        <tr>
                            <th scope="col" class="py-1 px-6">{{ trans('display.general_no') }}</th>
                            <th scope="col" class="py-3 px-6">{{ trans('display.register_company') }}</th>
                            <th scope="col" class="py-3 px-6">{{ trans('display.general_name') }}</th>
                            <th scope="col" class="py-3 px-6">{{ trans('display.validity') }}</th>
                            <th scope="col" class="py-3 px-6">{{ trans('display.director') }}</th>
                            <th scope="col" class="py-3 px-6">{{ trans('display.action') }}</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white border-b">

                    </tbody>
                </table>
            </div>
        </div>
    </div>
<script>
    var hostUrl = "js/";
</script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="/js/plugins/jquery.inputmask/dist/jquery.inputmask.bundle.min.js"></script>
<script src="/js/plugins/jquery-typeahead/dist/typeahead.bundle.js"></script>
<script src="/js/plugins/jquery-typeahead/dist/bloodhound.min.js"></script>
<script src="/js/confirm/jquery-impromptu.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.3/jquery.validate.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/typeahead.js/0.11.1/typeahead.bundle.min.js"></script>
<script src="/js/plugins/datatables/media/js/jquery.dataTables.min.js"></script>

<script>
    document.getElementById('reset-button').addEventListener('click', function() {
        const modal = document.querySelector('[data-modal-toggle="kt_modal_add_profCompany"]');
    });
    var backdrop = $('.kt_modal_backdrop');

    $(document).on('click', '#close-button-legal', function() {
        toggleModal(false, modal, backdrop);
    });


    $(document).ready(function() {
        $('#close-button').click(function() {
            toggleModal(false, modal, backdrop);
        });

        $('#openModalButton').click(function() {
            toggleModal(true, modal, backdrop);
        });
    });

    function save_pro_company() {
        search_person = $('#search-person').val()
        person_id = $('#person_id').val()

        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: '/prof/company/save',
            type: 'GET',
            data: {
                person_id: person_id,
                search_person: search_person
            },
            beforeSend: function() {

            },
            success: function(response) {
                $('#kt_modal_add_profCompany').find("#close-button").trigger('click');
                successSaveMessage();
                profCompanyDatatable.draw();
            },
            error: function(xhr, textStatus, error) {
                console.log(xhr.statusText);
                console.log(textStatus);
                console.log(error);
            },
            async: false
        }).done(function(data) {});

    }

    var option = {
        hint: true,
        highlight: true,
        minLength: 5,
        cache: false,
        dynamic: true,
        limit: Infinity
    }

    var engine = new Bloodhound({
        datumTokenizer: Bloodhound.tokenizers.whitespace,
        queryTokenizer: Bloodhound.tokenizers.whitespace,
        remote: {
            url: '{!! route('prof.company.person.search') !!}?query=%QUERY',
            wildcard: '%QUERY'
        }
    });
    //  $('#search-person').inputmask('Regex', {regex: "^[А-ЯӨҮа-яөү0-9]{2}[0-9]{8}$"});
    $('#search-person').inputmask('Regex', {
        regex: "^[0-9]{7}$"
    });

    $("#search-person").typeahead(option, {
        name: 'person',
        source: engine,
        limit: 10,
        displayKey: function(data) {
            return data.person_register + ': ' + data
            .name;
        },
        templates: {
            empty: [
                '<div class="p-4 text-xs text-gray-700 bg-gray-100 rounded-lg dark:bg-gray-700 dark:text-gray-300">{!! trans('display.search_no_result') !!}</div>'
            ],
            suggestion: function(data) {
                if (data.first_name !== null) {
                    return '<div class="p-4 text-xs text-gray-700 bg-gray-100 rounded-lg dark:bg-gray-700 dark:text-gray-300">' +
                        data.person_register + ': ' + data.name + ' ' + data.first_name + '</div>'
                } else {
                    return '<div class="p-4 text-xs text-gray-700 bg-gray-100 rounded-lg dark:bg-gray-700 dark:text-gray-300">' +
                        data.person_register + ': ' + data.name + '</div>'
                }
            }
        }
    }).on('typeahead:asyncrequest', function() {
        $(".tt-input").addClass('spinner');
    }).on('typeahead:asynccancel typeahead:asyncreceive', function() {
        $(".tt-input").removeClass('spinner');
    }).on('typeahead:selected', function(evt, data, name) {
        $("#person_id").val(data.person_id);
        $("#search-person-name").val(data.name);

    }).on('typeahead:change', function(evt, data) {
        if (data === '') {
            $("#person_id").val('');
        }
    });

    var __webpack_exports__ = {};
    var profCompanyDatatable;

    var table = document.getElementById('kt_table_profCompany');

    var tableRows = table.querySelectorAll('tbody tr');

    // Init departmentDatatable --- more info on datatables: https://datatables.net/manual/
    profCompanyDatatable = $("#kt_table_profCompany").DataTable({
        processing: true,
        serverSide: true,
        deferRender: true,
        autoWidth: false,
        responsive: true,
        filter: false,
        dataType: 'json',
        paginationType: "full_numbers",
        lengthMenu: false,
        language: {
            "emptyTable": "{{ trans('display.table_empty_table') }}",
            "info": "{{ trans('display.table_info') }}",
            "infoEmpty": "{{ trans('display.table_no_result') }}",
            "infoFiltered": "{{ trans('display.table_sorted_from') }}",
            "infoThousands": ",",
            "lengthMenu": "",
            "loadingRecords": "{{ trans('display.table_loading') }}",
            "processing": "{{ trans('display.table_processing') }}",
            "search": "{{ trans('display.table_search') }}",
            "zeroRecords": "{{ trans('display.table_zero_record') }}",
            "paginate": {
                "first": "{{ trans('display.table_first') }}",
                "last": "{{ trans('display.table_last') }}",
                "next": "{{ trans('display.table_next') }}",
                "previous": "{{ trans('display.table_previous') }}"
            },
            "aria": {
                // "sortAscending": ": цагаан толгойн дарааллаар эрэмбэлэх",
                // "sortDescending": ": цагаан толгойн эсрэг дарааллаар эрэмбэлэх"
            }
        },
        ajax: {
            url: '/prof/company/datalist',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            dataType: "JSON",
            type: 'POST',
            data: function(d) {
                d.search_company_name = $('#profCompany-name').val();
                d.search_registr = $('#profCompany-registr').val();
            }
        },
        columns: [{
                data: null,
                render: function(data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                },
                width: "30px"
            },
            {
                data: 'person_id',
                defaultValue: ''
            },
            {
                data: 'name',
                defaultValue: ''
            },
            {
                data: 'is_active',
                defaultValue: ''
            },
            {
                data: 'director_person_id',
                defaultValue: ''
            },
            {
                data: 'action',
                defaultValue: ''
            }
        ],
        columnDefs: [{
                searchable: false,
                orderable: false,
                targets: [0, 3]
            },
            {
                class: "text-left",
                targets: [0, 1]
            },
            {
                class: "text-center",
                targets: [5]
            },
            {
                orderable: false,
                targets: [0, 1, 2, 3, 4, 5]
            },
        ],
        order: [
            [1, "asc"]
        ],
        // dom: '<"pull-left"B><"pull-right"l><"clear">tip',
    });
    profCompanyDatatable.on('draw', function() {

    });


    var filterForm = document.querySelector('[data-kt-prof-company-table-filter="form"]');
    var filterButton = filterForm.querySelector('[data-kt-prof-company-table-filter="filter"]');
    var selectOptions = filterForm.querySelectorAll('select');
    // Filter fertilizersTypeDatatable on submit
    filterButton.addEventListener('click', function() {
        var filterString = '';

        // Get filter values
        selectOptions.forEach((item, index) => {
            if (item.value && item.value !== '') {
                if (index !== 0) {
                    filterString += ' ';
                }
                filterString += item.value;
            }
        });
        profCompanyDatatable.draw();
    });

</script>
<script>
    toolbarBase = document.querySelector('[data-kt-profCompany-table-toolbar="base"]');
    toolbarSelected = document.querySelector('[data-kt-profCompany-table-toolbar="selected"]');
    selectedCount = document.querySelector('[data-kt-profCompany-table-select="selected_count"]');
    var deleteSelected = document.querySelector('[data-kt-profCompany-table-select="delete_selected"]');

    var allCheckboxes = table.querySelectorAll('tbody [type="checkbox"]');

    var checkedState = false;
    var count = 0;

    allCheckboxes.forEach(c => {
        if (c.checked) {
            checkedState = true;
            count++;
        }
    });

    if (checkedState) {
        selectedCount.innerHTML = count;
        toolbarBase.classList.add('d-none');
        toolbarSelected.classList.remove('d-none');
    } else {

    }

    var elementEdit = document.getElementById('kt_modal_add_profCompany');
    var modal = $('#kt_modal_add_profCompany');
    var backdrop = $('.kt_modal_backdrop');

    $(document).ready(function() {
        $('#reset-button').click(function() {
            toggleModal(false, modal, backdrop);
        });
    });

    function deleteCompany(id) {
        confirmDeletionMessage().then(function(result) {
            if (result.value) {
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: '/admin/prof/company/delete/' + id,
                    type: 'DELETE',
                    beforeSend: function() {},
                    success: function(response) {
                        if (response) {
                            successDeleteMessage();
                            profCompanyDatatable.draw();
                        } else {
                            errorDeleteMessage();
                        }
                    },
                    error: function(xhr, textStatus, error) {
                        console.log(xhr.statusText);
                        console.log(textStatus);
                        console.log(error);
                    },
                    async: false
                });
            } else if (result.dismiss === 'cancel') {
                cancelDeleteMessage();
            }
        });
    };
</script>
<script>
    // tsewerleh towch darah vyd hailtuudiig tsewerleneeee
    $('#search-cancel-profCompany-settings').on('click', function() {
        $('#profCompany-registr').val('');
        $('#profCompany-name').val('');
        $("#search-button-profCompany-settings").trigger('click');
    })
</script>

