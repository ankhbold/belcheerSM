<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://unpkg.com/flowbite@1.4.5/dist/flowbite.min.css" />
    <link href="/css/datatable/jquery.dataTables.css" rel="stylesheet" type="text/css" />
    <link href="/css/button.css" rel="stylesheet" type="text/css" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/1.8.1/flowbite.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/1.8.1/flowbite.min.css" rel="stylesheet" />
</head>

<body class="">
    <div class="">
        <div class="relative h-full overflow-auto">
            <div class="flex flex-row xl:flex-col gap-2 justify-between">
                <div class="flex" data-kt-api-type-table-filter="form">
                    <div class="flex flex-row xl:flex-col gap-2 justify-between xl:items-center pb-4">

                        <div class="relative">
                            <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none w-full xl:w-auto">
                                <svg class="w-5 h-5 text-gray-500" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <input type="text" id="api_username" class="placeholder-text-medium block pr-2 py-2.5 pl-10 w-full text-sm rounded-lg shadow border-0 focus:ring-0" placeholder="{{ trans('display.search') }}">
                        </div>

                        <div class="flex gap-2">
                            <div class="relative">
                                <div class="flex inset-y-0 left-0 items-center">
                                    <button type="submit" id="search-cancel-api" class="bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center">{{ trans('display.clear') }}</button>
                                </div>
                            </div>
                            <div class="relative">
                                <button type="submit" id="search-button-api" class="bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center" data-kt-menu-dismiss="true" data-kt-api-type-table-filter="filter">{{ trans('display.search') }}</button>
                            </div>
                        </div>
                    </div>
                    <!-- Add this backdrop div -->
                    <div class="kt_modal_backdrop hidden fixed inset-0 bg-black bg-opacity-50 z-40"></div>
                    <div id="kt_modal_add_api" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 w-full flex justify-center items-center h-full">
                        <div class="relative p-4 w-full max-w-md h-full md:h-auto">
                            <div class="relative bg-white rounded-xl shadow">
                                <button id="close" type="button" class="absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center" data-modal-toggle="kt_modal_add_api">
                                    <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                    </svg>
                                    <span class="sr-only">Close modal</span>
                                </button>
                                <div class="p-0" id="fmodal">
                                    <h3 class="mb-4 text-xl font-medium text-gray-900"></h3>
                                    <form class="space-y-6" action="#" id="kt_modal_add_api_form">
                                        <button type="submit" class="w-[49%] text-black bg-slate-200 hover:bg-slate-300 focus:ring-4 focus:outline-none focus:ring-lime-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">{{ trans('display.cancel') }}</button>
                                        <button type="submit" class="w-[49%] text-white bg-lime-900 hover:bg-lime-800 focus:ring-4 focus:outline-none focus:ring-lime-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">{{ trans('display.submit') }}</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="d-flex justify-content-end " data-kt-api-table-toolbar="base">
                    <button onclick="addApi()" class="bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center whitespace-nowrap" type="button" data-modal-toggle="kt_modal_add_api">
                        {{ trans('display.general_add') }}
                    </button>
                    <button id="api1-add" class="hidden" type="button" data-modal-toggle="kt_modal_add_api">
                    </button>
                </div>
            </div>
            <div class="relative overflow-x-auto shadow-md rounded-lg">
                <table class="w-full text-sm text-center text-gray-500 bt-1" id="kt_table_api">
                    <thead class="text-xs text-gray-700  bg-gray-50">
                        <tr>
                            <th scope="col" class="py-1 px-6">{{ trans('display.general_no') }}</th>
                            <th scope="col" class="py-3 px-6">{{ trans('display.general_api_url') }}</th>
                            <th scope="col" class="py-3 px-6">{{ trans('display.layer_type') }}</th>
                            <th scope="col" class="py-3 px-6">{{ trans('display.layer_type_name') }}</th>
                            <th scope="col" class="py-3 px-6">{{ trans('display.respondent_company') }}</th>
                            <th scope="col" class="py-3 px-6">{{ trans('display.role_name') }}</th>
                            <th scope="col" class="py-3 px-6">{{ trans('display.test_params') }}</th>
                            <th scope="col" class="py-3 px-6">{{ trans('display.general_description') }}</th>
                            <th scope="col" class="py-3 px-6">{{ trans('display.general_is_active') }}</th>
                            <th scope="col" class="py-3 px-6">{{ trans('display.action') }}</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white border-b">
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.3/jquery.validate.min.js"></script>
<script src="/js/plugins/jquery-validation/dist/jquery.validate.js"></script>
<script src="/js/plugins/datatables/media/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.tailwindcss.com"></script>

<script>
    var hostUrl = "js/";
</script>
<script>
    var csrfToken = "{{ csrf_token() }}";
</script>

<script>
    "use strict";
    var __webpack_exports__ = {};
    var apiDatatable;

    apiDatatable = $("#kt_table_api").DataTable({
        processing: true,
        serverSide: true,
        deferRender: true,
        autoWidth: false,
        responsive: true,
        lengthChange: false,
        filter: false,
        dataType: 'json',
        paginationType: "full_numbers",
        language: {
            "emptyTable": "{{ trans('display.table_empty_table') }}",
            "info": "{{ trans('display.table_info') }}",
            "infoEmpty": "{{ trans('display.table_no_result') }}",
            "infoFiltered": "{{ trans('display.table_sorted_from') }}",
            "infoThousands": ",",
            // "lengthMenu": "{{ trans('display.table_length') }}",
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
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            url: '/api/datalist',
            dataType: "JSON",
            type: 'POST',
            data: function(d) {
                d.api_search = $('#api_username').val();
            },
        },
        columns: [{
                data: null,
                render: function(data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                },
                width: "30px"
            }, {
                data: 'api_url',
                defaultValue: ''
            }, {
                data: 'layer_type_id',
                defaultValue: ''
            }, {
                data: 'layer_name',
                defaultValue: ''
            }, {
                data: 'person_id',
                defaultValue: ''
            }, {
                data: 'username',
                defaultValue: ''
            }, {
                data: 'test_params',
                defaultValue: ''
            }, {
                data: 'description',
                defaultValue: ''
            }, {
                data: 'is_wms',
                defaultValue: ''
            },

            {
                data: 'action',
                width: "150px"
            }
        ],
        columnDefs: [{
            searchable: false,
            orderable: false,
            targets: [0, 9]
        }, {
            class: "text-center",
            targets: [0, 9]
        }, {
            class: "text-left",
            targets: [1]
        }, {
            class: "text-left",
            targets: [2]
        }, {
            class: "text-left",
            targets: [3]
        }, {
            class: "text-left",
            targets: [4]
        }, {
            class: "text-left",
            targets: [5]
        }, {
            class: "text-left",
            targets: [6]
        }, {
            class: "text-left",
            targets: [7]
        }, {
            class: "text-left",
            targets: [8]
        }, {
            class: "text-left",
            targets: [9]
        }, ],
        order: [
            [1, "asc"]
        ],
        // dom: '<"pull-left"B><"pull-right"l><"clear">tip',
    });
    apiDatatable.on('draw', function() {

    });
</script>
<script>
    var csrfToken = "{{ csrf_token() }}";
</script>

<script>
    var element = document.getElementById('kt_modal_add_api');
    var form = element.querySelector('#kt_modal_add_api_form');
    var filterForm = document.querySelector('[data-kt-api-type-table-filter="form"]');
    var filterButton = filterForm.querySelector('[data-kt-api-type-table-filter="filter"]');
    var selectOptions = filterForm.querySelectorAll('select');
    // Filter  on submit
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
        apiDatatable.draw();
    });

    //modal toggle
    var backdrop = $('.kt_modal_backdrop');
    var modal = $('#kt_modal_add_api');

    $(document).on('click', '#close', function() {
        toggleModal(false, modal, backdrop);
    });

    function addApi() {
        toggleModal(true, modal, backdrop);
        $('#fmodal').html('');

        $.get('/api/create', function(data) {
            $('#fmodal').html(data);

            const cancelButtonEdit = document.querySelector('[data-kt-api-add-modal-action="cancel"]');
            cancelButtonEdit.addEventListener('click', function(e) {
                e.preventDefault();
                $('#kt_modal_add_api').find("#close").trigger('click');
            });

            jQuery.extend(jQuery.validator.messages, {
                required: "Заавал бөглөх шаардлагатай.",
                number: "Зөв тоо оруулна уу.",
                digits: "Please enter only digits."
            });

            $('#kt_modal_add_api_form').validate({
                messages: {
                    api_layer_type_id: {
                        required: "Давхаргын төрөл сонгоно уу."
                    },
                    api_layer_name: {
                        required: "Давхаргын төрлийн нэр сонгоно уу."
                    }
                },
                ignore: [],
                highlight: function(element, errorClass, validClass) {
                    $(element).addClass(errorClass).removeClass(validClass);
                    $(element).css('border', '1px solid red');
                },
                unhighlight: function(element, errorClass, validClass) {
                    $(element).removeClass(errorClass).addClass(validClass);
                    $(element).css('border', '');
                },
                errorClass: 'error',
                validClass: 'valid',
                submitHandler: function(form) {
                    var isWmsValue = $('#is_wms').is(':checked') ? 1 : 0;
                    var formData = $(form).serialize() + '&is_wms=' + isWmsValue;
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': csrfToken
                        },
                        url: '/settings/api/save',
                        type: 'POST',
                        data: formData,
                        beforeSend: function() {},
                        success: function(response) {
                            $('#kt_modal_add_api').find("#close").trigger('click');
                            successSaveMessage();
                            apiDatatable.draw();
                        },
                        error: function(xhr, textStatus, error) {
                            console.log(xhr.statusText);
                            console.log(textStatus);
                            console.log(error);
                        },
                        async: false
                    }).done(function(data) {});
                },
                errorPlacement: function(error, element) {
                    error.insertAfter(element);
                }
            });

        });
    }


    // edit function
    var elementEdit = document.getElementById('kt_modal_add_api');

    function editApi(id) {
        toggleModal(true, modal, backdrop);
        $("#api1-add").trigger('click');
        $('#fmodal').html('');

        var editForm = $('#kt_modal_edit_api_type_form');

        $.get('/api/' + id + '/edit', function(data) {
            $('#fmodal').html(data);

            $('#kt_modal_edit_api_form').validate({
                ignore: [],
                highlight: function(element) {
                    $(element).parents('.form-group').addClass('has-error has-feedback');
                },
                unhighlight: function(element) {
                    $(element).parents('.form-group').removeClass('has-error');
                },
                submitHandler: function(form) {
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': csrfToken
                        },
                        url: '/api/' + id,
                        type: 'PUT',
                        data: $(form).serialize(),
                        beforeSend: function() {

                        },
                        success: function(response) {
                            $('#kt_modal_add_api').find("#close").trigger('click');
                            successEditMessage();
                            apiDatatable.draw();
                        },
                        error: function(xhr, textStatus, error) {
                            console.log(xhr.statusText);
                            console.log(textStatus);
                            console.log(error);
                        },
                        async: false
                    }).done(function(data) {});
                },
                errorPlacement: function(error, element) {
                    error.insertAfter(element);
                }
            });

            var cancelButtonEdit = document.getElementById('kt_modal_add_api');
            cancelButtonEdit = cancelButtonEdit.querySelector('[data-kt-api-edit-modal-action="cancel"]');
            cancelButtonEdit.addEventListener('click', function(e) {
                e.preventDefault();
                $('#kt_modal_add_api').find("#close").trigger('click');
            });

        })
    }


    function deleteApi(id) {
        confirmDeletionMessage().then(function(result) {
            if (result.value) {
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    },
                    url: '/api/' + id,
                    type: 'DELETE',
                    beforeSend: function() {},
                    success: function(response) {
                        if (response) {
                            successDeleteMessage().then(function() {
                                apiDatatable.draw();
                            });
                        } else {
                            errorDeleteMessage();
                        }
                        apiDatatable.draw();
                        toggleModal(false, modal, backdrop);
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
    // tsewerleh towch darah vyd hailtuudiig tsewerlene
    $('#search-cancel-api').on('click', function() {
        $('#api_username').val('');
        $("#search-button-api").trigger('click');
    })
</script>

</html>