<div class="">
    <h1 class="text-lg border-b border-white font-medium pb-2 mb-3">Цэсийн эрхийн тохиргоо</h1>
    <div class="relative h-full overflow-auto">
        <div class="flex flex-row xl:flex-col gap-2 justify-between">
            <div class="flex justify-between" data-kt-role-menu-type-table-filter="form">
                <div class="flex flex-row xl:flex-col gap-2 justify-between xl:items-center pb-4">
                    <div class="relative">
                        <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none w-full xl:w-auto">
                            <svg class="w-5 h-5 text-gray-500" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <input type="text" id="role_id" class="placeholder-text-medium block pr-2 py-2.5 pl-10 w-full text-sm rounded-lg shadow border-0 focus:ring-0" placeholder="Хайлтын утга оруулах">
                    </div>
                    <div class="flex gap-2">
                        <div class="relative">
                            <div class="flex inset-y-0 left-0 items-center">
                                <button type="submit" id="search-cancel-role" class="bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center">{{ trans('display.clear') }}</button>
                            </div>
                        </div>
                        <div class="relative">
                            <button type="submit" id="search-button-role" class="bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center" data-kt-menu-dismiss="true" data-kt-role-menu-type-table-filter="filter">{{ trans('Хайх') }}</button>
                        </div>
                    </div>
                </div>
                <div class="kt_modal_backdrop hidden fixed inset-0 bg-black bg-opacity-50 z-40"></div>
                <div id="kt_modal_edit_role_menu_type_form" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 w-full md:inset-0 h-modal justify-center items-center">
                    <div class="relative p-4 w-full h-full md:h-auto flex justify-center items-center">
                        <div class="relative bg-white rounded-xl shadow max-w-xl">
                            <button type="button" id="close-button" class="absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center" data-modal-toggle="kt_modal_add_role_menu_form">
                                <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                </svg>
                                <span class="sr-only">Close modal</span>
                            </button>
                            <div class="p-0" id="fmodal">
                                <h3 class="mb-4 text-xl font-medium text-gray-900"></h3>
                                <form class="space-y-6" action="#" id="kt_modal_add_role_menu_form">
                                    <button type="submit" class="w-[49%] text-black bg-slate-200 hover:bg-slate-300 focus:ring-4 focus:outline-none focus:ring-lime-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">{{ trans('display.cancel') }}</button>
                                    <button type="submit" class="w-[49%] text-white bg-lime-900 hover:bg-lime-800 focus:ring-4 focus:outline-none focus:ring-lime-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">{{ trans('display.submit') }}</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="d-flex justify-content-end " data-kt-role-menu-table-toolbar="base">
                <button onclick="addRoleMenu()" class="bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center whitespace-nowrap" type="button" data-modal-toggle="kt_modal_add_role_menu">
                    {{ trans('display.general_add') }}
                </button>
                <button id="role1-add" class="hidden" type="button" data-modal-toggle="kt_modal_add_role_menu">
                </button>
            </div>
        </div>
        <table class="w-full text-sm text-center text-gray-500 bt-1" id="kt_table_role_menu">
            <thead class="text-xs text-gray-700  bg-gray-50">
                <tr>
                    <th scope="col" class="py-1 px-6">{{ trans('display.general_no') }}</th>
                    <th scope="col" class="py-3 px-6">{{ trans('display.general_role') }}</th>
                    <th scope="col" class="py-3 px-6">{{ trans('display.general_menu') }}</th>
                    <th scope="col" class="py-3 px-6">{{ trans('display.action') }}</th>
                </tr>
            </thead>
            <tbody class="bg-white border-b">
            </tbody>
        </table>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
    "use strict";
    var __webpack_exports__ = {};
    var roleMenuDatatable;

    roleMenuDatatable = $("#kt_table_role_menu").DataTable({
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
                "sortAscending": ": цагаан толгойн дарааллаар эрэмбэлэх",
                "sortDescending": ": цагаан толгойн эсрэг дарааллаар эрэмбэлэх"
            }
        },
        ajax: {
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            url: '/role/menu/datalist',
            dataType: "JSON",
            type: 'POST',
            data: function(d) {
                d.role_search = $('#role_id').val();
                // d.role_id = $id;
            },
        },
        columns: [{
            data: null,
            render: function(data, type, row, meta) {
                return meta.row + meta.settings._iDisplayStart + 1;
            },
            width: "30px"
        }, {
            data: 'role_name',
            defaultValue: ''
        }, {
            data: 'menu_name',
            defaultValue: ''
        }, {
            data: 'action',
            width: "100px"
        }],
        columnDefs: [{
            searchable: false,
            orderable: false,
            targets: [0, 3]
        }, {
            class: "text-center",
            targets: [0, 3]
        }, {
            class: "text-left",
            targets: [1]
        }, {
            class: "text-left",
            targets: [2]
        }, {
            class: "text-left",
            targets: [3]
        }, ],
        order: [
            [1, "asc"]
        ],
    });
    roleMenuDatatable.on('draw', function() {});

    document.getElementById('reset-button').addEventListener('click', function() {
        const modal = document.querySelector('[data-modal-toggle="kt_modal_edit_role_menu"]');
    });

    var backdrop = $('.kt_modal_backdrop');
    var modal = $('#kt_modal_edit_role_menu_type_form');

    $(document).ready(function() {
        var dd = $('#role_id').val();
        $('#close-button').click(function() {
            toggleModal(false, modal, backdrop);
        });

        $('#openModalButton').click(function() {
            toggleModal(true, modal, backdrop);
        });
    });
</script>
<script>
    var csrfToken = "{{ csrf_token() }}";
</script>
<script>
    var element = document.getElementById('kt_modal_add_role_menu');
    var element = document.getElementById('kt_modal_add_role_menu_form');
    if (element) {
        var form = element.querySelector('#kt_modal_add_role_menu_form');
    }
    var filterForm = document.querySelector('[data-kt-role-menu-type-table-filter="form"]');
    var filterButton = filterForm.querySelector('[data-kt-role-menu-type-table-filter="filter"]');
    var selectOptions = filterForm.querySelectorAll('select');
    filterButton.addEventListener('click', function() {
        var filterString = '';
        selectOptions.forEach((item, index) => {
            if (item.value && item.value !== '') {
                if (index !== 0) {
                    filterString += ' ';
                }
                filterString += item.value;
            }
        });
        roleMenuDatatable.draw();
    });

    function addRoleMenu() {
        toggleModal(true, modal, backdrop);
        $('#fmodal').html('');
        $.get('/role/menu/create', function(data) {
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
            $('#kt_modal_add_role_menu').validate({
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
                        url: '/role/menu/save',
                        type: 'POST',
                        data: $(form).serialize(),
                        success: function(response) {
                            $('#kt_modal_add_role_menu').find("#close")
                                .trigger(
                                    'click');
                            successSaveMessage();
                            roleMenuDatatable.draw();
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

    var elementEdit = document.getElementById('kt_modal_add_role_menu');

    function deleteRoleMenu(id) {
        confirmDeletionMessage().then(function(result) {
            if (result.value) {
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    },
                    url: '/role/menu/' + id,
                    type: 'DELETE',
                    beforeSend: function() {},
                    success: function(response) {
                        if (response) {
                            successDeleteMessage();
                                roleMenuDatatable.draw();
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
    }

    function editRoleMenu(role_id, menu_id, id) {
        $("#role1-add").trigger('click');
        toggleModal(true, modal, backdrop);
        $.get('role/permission/' + role_id + '/' + menu_id + '/edit',
            function(data) {
                $('#fmodal').html(data);
                jQuery.extend(jQuery.validator.messages, {
                    required: "Заавал бөглөх шаардлагатай.",
                    remote: "Please fix this field.",
                    email: "Please enter a valid email address.",
                    url: "Please enter a valid URL.",
                    date: "Please enter a valid date.",
                    dateISO: "Please enter a valid date (ISO).",
                    number: "Please enter a valid number.",
                    digits: "Please enter only digits.",
                    creditcard: "Please enter a valid credit card number.",
                    equalTo: "Please enter the same value again.",
                    accept: "Please enter a value with a valid extension.",
                    maxlength: jQuery.validator.format(
                        "Please enter no more than {0} characters."),
                    minlength: jQuery.validator.format("Please enter at least {0} characters."),
                    rangelength: jQuery.validator.format(
                        "Please enter a value between {0} and {1} characters long."),
                    range: jQuery.validator.format("Please enter a value between {0} and {1}."),
                    max: jQuery.validator.format(
                        "Please enter a value less than or equal to {0}."),
                    min: jQuery.validator.format(
                        "Please enter a value greater than or equal to {0}.")
                });
                $('#kt_modal_edit_role_permission_type_form').validate({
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
                            url: '/role/permission/save/' + menu_id,
                            type: 'POST',
                            data: $(form).serialize(),
                            success: function(response) {
                                console.log(response);
                                $('#kt_modal_edit_role_permission_type_form').find("#close")
                                    .trigger(
                                        'click');
                                        successSaveMessage();
                                roleMenuDatatable.draw();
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
                        error.insertAfter(element);
                    }
                });

            });
    }
</script>
<script>
    $('#search-cancel-role').on('click', function() {
        $('#role_id').val('');
        $("#search-button-role").trigger('click');
    })
</script>

</html>