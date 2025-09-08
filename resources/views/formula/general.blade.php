<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://unpkg.com/flowbite@1.4.5/dist/flowbite.min.css" />
    <link href="/css/datatable/jquery.dataTables.css" rel="stylesheet" type="text/css" />
    <link href="/css/button.css?v=1" rel="stylesheet" type="text/css" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/1.8.1/flowbite.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/1.8.1/flowbite.min.css" rel="stylesheet" />
</head>

<body class="">
    <div class="">
        <div class="relative h-full overflow-auto">
            <div class="flex flex-row xl:flex-col gap-2 justify-between mb-2">
                <div class="flex" data-kt-formula-type-table-filter="form">
                    <div class="flex flex-row xl:flex-col gap-2 justify-between xl:items-center pb-4">
                        <div class="flex gap-2">
                        </div>
                    </div>
                    <!-- Add this backdrop div -->
                    <div class="kt_modal_backdrop hidden fixed inset-0 bg-black bg-opacity-50 z-40"></div>
                    <div id="kt_modal_add_formula" tabindex="-1" aria-hidden="true"
                        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 w-full flex justify-center items-center h-full">
                        <div class="relative p-4 w-full max-w-md h-full md:h-auto">
                            <div class="relative bg-white rounded-xl shadow">
                                <button id="close" type="button"
                                    class="absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center"
                                    data-modal-toggle="kt_modal_add_formula">
                                    <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd"
                                            d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                    <span class="sr-only">Close modal</span>
                                </button>
                                <div class="p-0" id="fmodal">
                                    <h3 class="mb-4 text-xl font-medium text-gray-900"></h3>
                                    <form class="space-y-6" action="#" id="kt_modal_add_formula_form">
                                        <button type="submit"
                                            class="w-[49%] text-black bg-slate-200 hover:bg-slate-300 focus:ring-4 focus:outline-none focus:ring-lime-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">Цуцлах</button>
                                        <button type="submit"
                                            class="w-[49%] text-white bg-lime-900 hover:bg-lime-800 focus:ring-4 focus:outline-none focus:ring-lime-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">Хадгалах</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- <div class="d-flex justify-content-end " data-kt-formula-table-toolbar="base">
                    <button onclick="addFormula()"
                        class="bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center whitespace-nowrap"
                        type="button" data-modal-toggle="kt_modal_add_formula_form">
                        + Аргачлал нэмэх
                    </button>
                    <button id="formula-add" class="hidden" type="button"
                        data-modal-toggle="kt_modal_add_formula_form">
                    </button>
                </div> --}}
            </div>
            <div class="relative overflow-x-auto shadow-md rounded-lg">
                <table class="table w-full text-sm text-center text-gray-500 mt-1" id="kt_table_formula">
                    <thead class="text-xs text-gray-700 bg-gray-50">
                        <tr>
                            <th class="py-3 px-6">№</th>
                            <th class="py-3 px-6">{{ trans('display.formula_name') }}</th>
                            <th class="py-3 px-6">{{ trans('display.general_description') }}</th>
                            <th class="py-3 px-6">{{ trans('display.is_active') }}</th>
                            <th class="py-3 px-6">{{ trans('display.action') }}</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</body>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.3/jquery.validate.min.js"></script>
<script src="/js/plugins/datatables/media/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.tailwindcss.com"></script>

<script>
    var hostUrl = "js/";
</script>
<script>
    var csrfToken = "{{ csrf_token() }}";
</script>

<script>
    var __webpack_exports__ = {};
    var formulaDatatable;
    var table = document.getElementById('kt_table_formula_variable');

    formulaDatatable = $("#kt_table_formula").DataTable({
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
            url: '/formula/datalist',
            dataType: "JSON",
            type: 'POST',
            data: function(d) {
                d.formula_search = $('#name').val();
            },
        },
        columns: [{
                data: null,
                render: function(data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                },
                width: "30px"
            }, {
                data: 'name',
                defaultValue: ''
            },
            {
                data: 'description',
                defaultValue: ''
            },
            {
                data: 'is_active',
                defaultValue: ''
            }, {
                data: 'action',
                width: "150px"
            }
        ],
        columnDefs: [{
            searchable: false,
            orderable: false,
            targets: [0, 4]
        }, {
            class: "text-center",
            targets: [0, 4]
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
        }, ],
        order: [
            [1, "asc"]
        ],
        // dom: '<"pull-left"B><"pull-right"l><"clear">tip',
    });
    formulaDatatable.on('draw', function() {

    });
    var csrfToken = "{{ csrf_token() }}";

    var element = document.getElementById('kt_modal_add_formula');
    var form = element.querySelector('#kt_modal_add_formula_form');
    var filterForm = document.querySelector('[data-kt-formula-table-filter="form"]');
    var filterForm = document.getElementById('filterForm');
    var resetButton = document.querySelector('[data-kt-formula-table-filter="reset"]');
    var checkboxes = table.querySelectorAll('[type="checkbox"]');
    toolbarBase = document.querySelector('[data-kt-formula-table-toolbar="base"]');
    toolbarSelected = document.querySelector('[data-kt-formula-table-toolbar="selected"]');
    selectedCount = document.querySelector('[data-kt-formula-table-select="selected_count"]');
    var deleteSelected = document.querySelector('[data-kt-formula-table-select="delete_selected"]');

    checkboxes.forEach(c => {
        c.addEventListener('click', function() {
            setTimeout(function() {
                toggleToolbars();
            }, 50);
        });
    });

    var element = document.getElementById('kt_modal_add_formula');
    var form = element.querySelector('#kt_modal_add_formula_form');
    var submitButton = element.querySelector('[data-kt-formula-modal-action="submit"]');
    var cancelButton = element.querySelector('[data-kt-formula-modal-action="cancel"]');

    //modal toggle
    var backdrop = $('.kt_modal_backdrop');
    var modal = $('#kt_modal_add_formula');

    $(document).on('click', '#close', function() {
        toggleModal(false, modal, backdrop);
    });

    function deleteFormula(id) {
        Swal.fire({
            text: "{{ trans('messages.warning_confirm_delete') }}",
            icon: "warning",
            showCancelButton: true,
            buttonsStyling: false,
            confirmButtonText: "{{ trans('messages.answer_yes') }}",
            cancelButtonText: "{{ trans('messages.answer_no') }}",
            customClass: {
                confirmButton: "btn fw-bold btn-danger",
                cancelButton: "btn fw-bold btn-active-light-primary"
            }
        }).then(function(result) {
            if (result.value) {
                $.ajax({
                    url: '/formula/' + id,
                    type: 'DELETE',
                    beforeSend: function() {

                    },
                    success: function(response) {
                        if (response) {
                            Swal.fire({
                                text: "{{ trans('messages.success_delete') }}",
                                icon: "success",
                                buttonsStyling: false,
                                confirmButtonText: "{{ trans('messages.answer_got_it') }}",
                                customClass: {
                                    confirmButton: "btn fw-bold btn-primary",
                                }
                            }).then(function() {}).then(function() {
                                formulaDatatable.ajax.reload();
                            });
                        } else {
                            Swal.fire({
                                text: "{{ trans('messages.error_delete') }}",
                                icon: "error",
                                buttonsStyling: false,
                                confirmButtonText: "{{ trans('messages.answer_got_it') }}",
                                customClass: {
                                    confirmButton: "btn fw-bold btn-primary",
                                }
                            });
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
                Swal.fire({
                    text: "{{ trans('messages.cancel_delete') }}",
                    icon: "error",
                    buttonsStyling: false,
                    confirmButtonText: "{{ trans('messages.answer_got_it') }}",
                    customClass: {
                        confirmButton: "btn fw-bold btn-primary",
                    }
                });
            }
        });
    }

    var elementEdit = document.getElementById('kt_modal_edit_formula_form');

    function addFormula() {
        toggleModal(true, modal, backdrop);
        $('#fmodal').html('');
        $.get('/formula/create', function(data) {
            $('#fmodal').html(data);
            jQuery.extend(jQuery.validator.messages, {
                required: "Заавал бөглөх шаардлагатай.",
                remote: "Энэ талбарыг засна уу.",
                email: "Хүчинтэй имэйл хаяг оруулна уу.",
                url: "Хүчинтэй URL оруулна уу.",
                date: "Хүчинтэй огноо оруулна уу.",
                dateISO: "Хүчинтэй огноо (ISO) оруулна уу.",
                number: "Хүчинтэй дугаар оруулна уу.",
                digits: "Зөвхөн цифр оруулна уу.",
                equalTo: "Дахин ижил утгыг оруулна уу.",
                maxlength: jQuery.validator.format("{0}-с илүүгүй тэмдэгт оруулна уу."),
                minlength: jQuery.validator.format("Хамгийн багадаа {0} тэмдэгт оруулна уу."),
                rangelength: jQuery.validator.format(
                    "{0}-с {1} тэмдэгтийн урттай утгыг оруулна уу."),
                range: jQuery.validator.format("{0} болон {1} хооронд утгыг оруулна уу."),
                max: jQuery.validator.format("{0}-с бага буюу тэнцүү утгыг оруулна уу."),
                min: jQuery.validator.format("{0}-с их буюу тэнцүү утгыг оруулна уу.")
            });

            $('#kt_modal_add_formula_form').validate({

                ignore: [],
                highlight: function(element, errorClass, validClass) {
                    $(element).addClass(errorClass).removeClass(validClass);
                    $(element).css('border', '1px solid red'); // Add red border
                },
                unhighlight: function(element, errorClass, validClass) {
                    $(element).removeClass(errorClass).addClass(validClass);
                    $(element).css('border', ''); // Remove red border
                },
                errorClass: 'error',
                validClass: 'valid',
                submitHandler: function(form) {
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': csrfToken
                        },
                        url: '/formula',
                        type: 'POST',
                        data: $(form).serialize(),

                        success: function(response) {
                            $('#kt_modal_add_formula_form').find("#close").trigger(
                                'click');
                            successSaveMessage();
                            formulaDatatable.draw();
                        },
                        error: function(xhr, textStatus, error) {
                            console.log(xhr.statusText);
                            console.log(textStatus);
                            console.log(error);
                        },
                        async: false
                    });
                },
                errorPlacement: function(error, element) {
                    errorSaveMessage();
                    error.insertAfter(element);
                }
            });
        });
    }

    function deleteFormula(id) {
        Swal.fire({
            text: "{{ trans('messages.warning_confirm_delete') }}",
            icon: "warning",
            showCancelButton: true,
            buttonsStyling: false,
            confirmButtonText: "{{ trans('messages.answer_yes') }}",
            cancelButtonText: "{{ trans('messages.answer_no') }}",
            customClass: {
                confirmButton: "btn fw-bold btn-danger",
                cancelButton: "btn fw-bold btn-active-light-primary"
            }
        }).then(function(result) {
            if (result.value) {
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    },
                    url: '/formula/' + id,
                    type: 'DELETE',
                    beforeSend: function() {},
                    success: function(response) {
                        if (response) {
                            Swal.fire({
                                text: "{{ trans('messages.success_delete') }}",
                                icon: "success",
                                buttonsStyling: false,
                                confirmButtonText: "{{ trans('messages.answer_got_it') }}",
                                customClass: {
                                    confirmButton: "btn fw-bold btn-primary",
                                }
                            }).then(function() {}).then(function() {
                                formulaDatatable.draw();
                            });
                        } else {
                            Swal.fire({
                                text: "{{ trans('messages.error_delete') }}",
                                icon: "error",
                                buttonsStyling: false,
                                confirmButtonText: "{{ trans('messages.answer_got_it') }}",
                                customClass: {
                                    confirmButton: "btn fw-bold btn-primary",
                                }
                            });
                        }
                        formulaDatatable.draw();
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
                Swal.fire({
                    text: "{{ trans('messages.cancel_delete') }}",
                    icon: "error",
                    buttonsStyling: false,
                    confirmButtonText: "{{ trans('messages.answer_got_it') }}",
                    customClass: {
                        confirmButton: "btn fw-bold btn-primary",
                    }
                });
            }
        });
    };
</script>

<script>
    // tsewerleh towch darah vyd hailtuudiig tsewerleneeee
    $('#search-cancel-formula').on('click', function() {
        $('#name').val('');
        $("#search-button-formula").trigger('click');
    })
</script>

</html>
