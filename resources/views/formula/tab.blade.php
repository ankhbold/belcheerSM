<div class="max-w-full m-4 mt-0">
    <!-- Tabs -->
    <div class="mb-4">
        <button type="button" id="back_to_general"
            class="bg-white hover:bg-lime-100 text-lime-700 rounded-lg px-4 py-2 shadow h-10 w-14">
            <div class="flex flex-row align-middle">
                <svg class="w-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd"
                        d="M7.707 14.707a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l2.293 2.293a1 1 0 010 1.414z"
                        clip-rule="evenodd"></path>
                </svg>
            </div>
        </button>
        <ul class="flex flex-wrap -mb-px text-sm font-medium text-center" id="myTab"
            data-tabs-toggle="#main-info-tab" role="tablist">
            <li class="mr-2" role="presentation">
                <button
                    class="inline-block p-4 rounded-t-lg border-b-2 hover:text-gray-600 hover:border-gray-300 focus:border-lime-700 focus:text-lime-700"
                    id="profile-tab" data-tabs-target="#profile" type="button" role="tab" aria-controls="profile"
                    aria-selected="false" onclick="openTab('tab1')">Ерөнхий мэдээлэл</button>
            </li>
            <li class="mr-2" role="presentation">
                <button
                    class="inline-block p-4 rounded-t-lg border-b-2 hover:text-gray-600 hover:border-gray-300 focus:border-lime-700 focus:text-lime-700"
                    id="employee-tab" data-tabs-target="#employee" type="button" role="tab"
                    aria-controls="employee-tab" aria-selected="false"
                    onclick="openTab('tab2')">{{ trans('display.formula_order') }}</button>
            </li>
        </ul>
    </div>
    <div id="tab1" class="tab-content flex flex-row gap-4 w-full">
        <form id="kt_modal_edit_formula_form" class="form bg-white/60 p-4 rounded-lg w-1/3" action="javascript:;"
            method="POST">
            <input type="hidden" value="{{ @$formula->id }}" id="formula_id">
            <div class="flex flex-col gap-3 items-start justify-start">
                <div class="flex flex-col gap-2">
                    <label class="required font-medium text-sm">{{ trans('display.formula_name') }}</label>
                    <textarea type="text" name="formula_name"
                        class="border-0 shadow py-2 px-4 bg-white rounded-lg w-auto text-gray-700 text-sm"
                        placeholder="{{ trans('display.formula_name') }}">{{ @$formula->name }}</textarea>
                </div>
                <div class="flex flex-col gap-2">
                    <label class="required font-medium text-sm">{{ trans('display.description') }}</label>
                    <textarea type="text" name="description"
                        class="border-0 shadow py-2 px-4 bg-white rounded-lg w-auto text-gray-700 text-sm"
                        placeholder="{{ trans('display.description') }}">{{ @$formula->description }}</textarea>
                </div>
                <div class="flex gap-2 items-center">
                    <label class="required font-medium text-sm">{{ trans('display.is_active') }}</label>
                    <input
                        class="accent-pink-300 focus:accent-pink-500 w-5 h-5 bg-gray-50 border border-gray-300 text-lime-700 text-sm rounded-lg focus:ring-lime-700 focus:border-lime-700 block"
                        type="checkbox" id="is_active" name="is_active" value="1"
                        {{ @$formula->is_active == true ? 'checked' : '' }} />
                </div>
            </div>
            {{-- <div class="flex gap-2 items-start mt-3">
                <button type="reset"
                    class="w-auto text-lime-700 bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-sm px-4 py-2 text-center"
                    id="reset-button" data-kt-formula-add-modal-action="cancel">
                    <span class="indicator-label">{{ trans('display.cancel') }}</span>
                </button>
                <button type="submit"
                    class="w-auto text-white bg-gradient-to-r from-lime-700 to-lime-300 shadow font-medium rounded-lg text-sm px-4 py-2 text-center"
                    id="close" data-kt-formula-edit-modal-action="submit">
                    <span class="indicator-label">{{ trans('display.submit') }}</span>
                </button>
            </div> --}}
        </form>
        <div class="space-y-3 form p-4 bg-white/60 rounded-lg w-2/3">
            <h1 class="text-lg border-b border-white font-medium pb-2 mb-2">Томъёоны хувьсагч</h1>
            <div class="relative overflow-x-auto shadow-md rounded-lg">
                <table class="w-full text-sm text-center text-gray-500 bt-1" id="kt_table_formula_variable">
                    <thead class="text-xs text-gray-700  bg-gray-50">
                        <tr>
                            <th scope="col" class="py-1 px-6">№</th>
                            <th scope="col" class="py-1 px-6">Схемийн нэр</th>
                            <th scope="col" class="py-3 px-6">Хүснэгтийн нэр</th>
                            <th scope="col" class="py-3 px-6">Баганын нэр</th>
                            <th scope="col" class="py-3 px-6">{{ trans('display.general_description') }}</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white border-b">
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div id="tab2" class="tab-content flex flex-row gap-4 w-full hidden">
        <div class="flex justify-between gap-2" data-kt-formulaEdit-type-table-filter="form">
            <div class="flex flex-row gap-2 justify-between xl:items-center pb-4">
                <div class="relative">
                    <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none w-full xl:w-auto">
                        <svg class="w-5 h-5 text-gray-500" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20"
                            xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd"
                                d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                                clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <input type="text" id="formula_operation_order"
                        class="placeholder-text-medium block pr-2 py-2.5 pl-10 w-full text-sm rounded-lg shadow border-0 focus:ring-0"
                        placeholder="Хайлтын утга оруулах">
                </div>

                <div class="flex gap-2">
                    <div class="relative">
                        <div class="flex inset-y-0 left-0 items-center">
                            <button type="submit" id="search-cancel-formulaOperation"
                                class="bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center">Цэвэрлэх</button>
                        </div>
                    </div>
                    <div class="relative">
                        <button type="submit" id="search-button-formulaOperation"
                            class="bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center"
                            data-kt-menu-dismiss="true" data-kt-formulaEdit-type-table-filter="filter">Хайх</button>
                    </div>
                </div>
                <div class="kt_modal_backdrop hidden fixed inset-0 bg-black bg-opacity-50 z-40"></div>
                <div id="kt_modal_add_formulaEdit" tabindex="-1" aria-hidden="true"
                    class="hidden overflow-y-auto overflow-x-hidden fixed inset-0 z-50 w-full h-full flex justify-center items-center">
                    <div class="relative p-4 w-full max-w-md m-auto">
                        <div class="relative bg-white rounded-xl shadow">
                            <button id="button-close" type="button"
                                class="absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center"data-modal-toggle="kt_modal_add_formula_order_form">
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
                                <form class="space-y-6" action="#" id="kt_modal_add_formulaEdit_form">
                                    <button type="submit"
                                        class="w-[49%] text-black bg-slate-200 hover:bg-slate-300 focus:ring-4 focus:outline-none focus:ring-teal-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">Цуцлах</button>
                                    <button type="submit"
                                        class="w-[49%] text-white bg-teal-900 hover:bg-teal-800 focus:ring-4 focus:outline-none focus:ring-teal-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">Хадгалах</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            {{-- <div class="d-flex justify-content-end" data-kt-formula-table-toolbar="base">
                <button onclick="addFormulaModal()" id="addFormulaModal"
                    class="bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center whitespace-nowrap"
                    type="button" data-modal-toggle="kt_modal_add_formulaEdit">
                    + {{ trans('display.formula_order_add') }}
                </button>
                <button id="formula-add" class="hidden" type="button"
                    data-modal-toggle="kt_modal_add_formula_order_form">
                </button>
            </div> --}}
        </div>
        <div class="relative overflow-x-auto shadow-md rounded-lg">
            <table class="w-full text-sm text-center text-gray-500 bt-1" id="kt_table_formula_order">
                <thead class="text-xs text-gray-700  bg-gray-50">
                    <tr>
                        <th scope="col" class="py-1 px-6">№</th>
                        <th scope="col" class="py-1 px-6">№</th>
                        <th scope="col" class="py-1 px-6">{{ trans('display.operation_order') }}</th>
                        <th scope="col" class="py-3 px-6">{{ trans('display.value_formula_id1') }}</th>
                        <th scope="col" class="py-3 px-6">{{ trans('display.operation_type') }}</th>
                        <th scope="col" class="py-3 px-6">{{ trans('display.value_formula_id2') }}</th>
                        <th scope="col" class="py-3 px-6">{{ trans('display.description') }}</th>
                        <th scope="col" class="py-3 px-6">{{ trans('display.action') }}</th>
                    </tr>
                </thead>
                <tbody class="bg-white border-b">
                </tbody>
            </table>
        </div>
    </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.3/jquery.validate.min.js"></script>
<script src="/js/plugins/datatables/media/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.2.1/flowbite.min.css" rel="stylesheet" />
<link href="/css/button.css?v=1" rel="stylesheet" type="text/css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.2.1/flowbite.min.js"></script>
<script>
    var hostUrl = "js/";
</script>
<script>
    var csrfToken = "{{ csrf_token() }}";
</script>
<script>
    $("#back_to_general").on("click", function() {
        $.ajax({
            url: '/formula',
            type: 'GET',
            success: function(response) {
                $('#formula_operation_order').html(response);
            },
            error: function(error) {
                console.log("Error:", error);
            }
        });
    });

    var formulaVariableDatatable;

    formulaVariableDatatable = $("#kt_table_formula_variable").DataTable({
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
            url: '/formula/variable/datalist',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            dataType: "JSON",
            type: 'POST',
            data: function(d) {
                d.formulaOperation_search = $('#formula_operation_order').val();
            }
        },
        columns: [{
            data: null,
            render: function(data, type, row, meta) {
                return meta.row + meta.settings._iDisplayStart + 1;
            },
            width: "30px"
        }, {
            data: 'schema_name',
            defaultValue: ''
        }, {
            data: 'table_name',
            defaultValue: ''
        }, {
            data: 'column_name',
            defaultValue: ''
        }, {
            data: 'description',
            defaultValue: ''
        }, ],
        columnDefs: [{
            targets: [0, 4],
            orderable: false,
            searchable: false
        }, {
            targets: [0, 1],
            class: "text-left"
        }, {
            targets: [0, 1, 2, 3, 4],
            orderable: false
        }],
        order: [
            [1, "asc"]
        ],
        // dom: '<"pull-left"B><"pull-right"l><"clear">tip',
    });
    formulaVariableDatatable.on('draw', function() {});
    var formulaOrderDatatable;

    function openTab(tabName) {
        if (tabName === 'tab2') {
            formulaOrderDatatable = $("#kt_table_formula_order").DataTable({
                processing: true,
                serverSide: true,
                deferRender: true,
                autoWidth: false,
                responsive: true,
                lengthChange: false,
                filter: false,
                dataType: 'json',
                paginationType: "simple_numbers",
                info: false,
                language: {
                    "emptyTable": "{{ trans('display.table_empty_table') }}",
                    "infoEmpty": "{{ trans('display.table_no_result') }}",
                    "infoFiltered": "{{ trans('display.table_sorted_from') }}",
                    "infoThousands": ",",
                    // "lengthMenu": "{{ trans('display.table_length') }}",
                    "loadingRecords": "{{ trans('display.table_loading') }}",
                    "processing": "{{ trans('display.table_processing') }}",
                    "search": "{{ trans('display.table_search') }}",
                    "zeroRecords": "{{ trans('display.table_zero_record') }}",
                    "paginate": {
                        "next": "{{ trans('display.table_next') }}",
                        "previous": "{{ trans('display.table_previous') }}"
                    },
                    "aria": {}
                },
                ajax: {

                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    },
                    url: '/formula/order/datalist',
                    dataType: "JSON",
                    type: 'POST',
                    data: {
                        formula_id: 1,
                    }
                },
                columns: [{
                    data: 'id',
                    visible: false
                }, {
                    data: null,
                    render: function(data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    },
                    width: "30px"
                }, {
                    data: 'operation_order'
                }, {
                    data: 'value_formula_id1'
                }, {
                    data: 'name'
                }, {
                    data: 'value_formula_id2'
                }, {
                    data: 'description'
                }, {
                    data: 'action'
                }, ],
                columnDefs: [{
                    targets: [0, 4],
                    orderable: false,
                    searchable: false
                }, {
                    targets: [0, 1],
                    class: "text-center"
                }, {
                    targets: [0, 1, 2, 3, 4, ],
                    orderable: false
                }],
                order: [
                    [1, "asc"]
                ],
            });
            formulaOrderDatatable.on('draw', function() {});
        }
        var tabContents = document.querySelectorAll('.tab-content');
        tabContents.forEach(function(content) {
            content.style.display = 'none';
        });

        var tabButtons = document.querySelectorAll('.tab-btn');
        tabButtons.forEach(function(button) {
            button.classList.remove('active');
        });
        document.getElementById(tabName).style.display = 'block';
        document.querySelector('[onclick="openTab(\'' + tabName + '\')"]').classList.add('active');
    }
</script>

<script>
    var elementEdit = document.getElementById('kt_modal_add_formula_order_form');

    function addFormulaModal() {
        toggleModal(false, backdrop, modal);
        $('#fmodal').html('');
        $.get('/formula/order/create', function(data) {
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

            $('#kt_modal_add_formula_order_form').validate({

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
                        url: '/formula/order',
                        type: 'POST',
                        data: $(form).serialize(),

                        success: function(response) {
                            $('#kt_modal_add_formulaEdit').find("#button-close")
                                .trigger('click');
                            successSaveMessage();
                            formulaOrderDatatable.draw();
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
    //modal toggle
    var backdrop = $('.kt_modal_backdrop');
    var modal = $('#kt_modal_add_formulaEdit');

    $(document).on('click', '#button-close', function() {
        toggleModal(true, modal, backdrop);
    });

    var hostUrl = "js/";
    $(document).ready(function() {
        $('#formula_operation_order').keypress(function(event) {
            if (event.which === 13) {
                var searchQuery = $('#formula_operation_order').val().trim();
                formulaOrderDatatable.draw();
            }
        });
        $('#search-button-formulaOperation').click(function() {
            var searchQuery = $('#formula_operation_order').val().trim();
            formulaOrderDatatable.draw();
        });
    });

    function deleteFormulaOperation(id) {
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
                    url: '/formula/operation/delete/' + id,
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
                            }).then(function() {
                                formulaOrderDatatable.draw();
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
                        formulaOrderDatatable.draw();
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
    }

    // edit function
    function editFormulaOperation(id) {
        toggleModal(true, modal, backdrop);
        $("#formulaoperation-add").trigger('click');
        $('#fmodal').html('');
        $.get('/formula/operation/' + id + '/edit', function(data) {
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
            $('#kt_modal_add_formula_order_form').validate({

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
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': csrfToken
                        },
                        url: '/formula/operation/' + id + '/update/',
                        type: 'PUT',
                        data: $(form).serialize(),
                        success: function(response) {
                            $('#kt_modal_add_formulaEdit').find("#button-close")
                                .trigger(
                                    'click');
                            successEditMessage();
                            formulaOrderDatatable.draw();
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
                    errorSaveMessage();
                    error.insertAfter(element);
                }
            });
            $(document).ready(function() {
                var cancelButtonEdit = document.querySelector(
                    '[data-kt-formula-operation-type-edit-modal-action="cancel"]');
                if (cancelButtonEdit) {
                    cancelButtonEdit.addEventListener('click', e => {});
                }
            });
        });
    }
</script>

<script>
    $(".formula-1-checkbox").on('change', function() {
        if ($(this).is(":checked")) {
            $("#value_formula_id1").val('').trigger('change');
            $(".formula-1-input1").val('').hide();

            $(".second-formula-1").show();
        } else {
            $(".formula-1-input1").show();

            $("#value_formula_id1_1").val('').trigger('change');
            $(".second-formula-1").val('').hide();
        }
    });

    $(".formula-2-checkbox").on('change', function() {
        if ($(this).is(":checked")) {
            $("#value_formula_id2").val('').trigger('change');
            $(".formula-2-input1").hide();

            $(".second-formula-2").show();
        } else {
            $(".formula-2-input1").show();

            $("#value_formula_id2_1").val('').trigger('change');
            $(".second-formula-2").val('').hide();
        }
    });
    $('#search-cancel-formulaOperation').on('click', function() {
        $('#formula_operation_order').val('');
        $('#search_type').val('');
        $("#search-button-formulaOperation").trigger('click');
    })
</script>
</body>

</html>
