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
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/1.8.1/flowbite.min.css" rel="stylesheet" />
</head>

<body class="">
    <div class="">
        <div class="relative h-full overflow-auto">
            <div class="flex flex-row xl:flex-col gap-2 justify-between">
                <div class="flex" data-kt-user-type-table-filter="form">
                    <div class="flex flex-row xl:flex-col gap-2 justify-between xl:items-center pb-4">

                        <div class="relative">
                            <div
                                class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none w-full xl:w-auto">
                                <svg class="w-5 h-5 text-gray-500" aria-hidden="true" fill="currentColor"
                                    viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd"
                                        d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                                        clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <input type="text" id="user_username"
                                class="placeholder-text-medium block pr-2 py-2.5 pl-10 w-full text-sm rounded-lg shadow border-0 focus:ring-0"
                                placeholder="Хайлтын утга оруулах">
                        </div>

                        <div class="flex gap-2">
                            <div class="relative">
                                <div class="flex inset-y-0 left-0 items-center">
                                    <button type="submit" id="search-cancel-user"
                                        class="bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center">{{ trans('display.clear') }}</button>
                                </div>
                            </div>
                            <div class="relative">
                                <button type="submit" id="search-button-user"
                                    class="bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center"
                                    data-kt-menu-dismiss="true"
                                    data-kt-user-type-table-filter="filter">{{ trans('Хайх') }}</button>
                            </div>
                        </div>
                    </div>
                    <div class="kt_modal_backdrop hidden fixed inset-0 bg-black bg-opacity-50 z-40"></div>
                    <div id="kt_modal_add_user" tabindex="-1" aria-hidden="true"
                        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 w-full flex justify-center items-center">
                        <div class="relative p-4 w-full max-w-md h-full md:h-auto">
                            <div class="relative bg-white rounded-xl shadow">
                                <button id="close" type="button"
                                    class="absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center"
                                    data-modal-toggle="kt_modal_add_user">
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
                                    <form class="space-y-6" action="#" id="kt_modal_add_user_form">
                                        <button type="submit"
                                            class="w-[49%] text-black bg-slate-200 hover:bg-slate-300 focus:ring-4 focus:outline-none focus:ring-lime-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">{{ trans('display.cancel') }}</button>
                                        <button type="submit"
                                            class="w-[49%] text-white bg-lime-900 hover:bg-lime-800 focus:ring-4 focus:outline-none focus:ring-lime-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">{{ trans('display.submit') }}</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="d-flex justify-content-end " data-kt-user-table-toolbar="base">
                    <button onclick="addUser()"
                        class="bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center whitespace-nowrap"
                        type="button" data-modal-toggle="kt_modal_add_user">
                        {{ trans('display.general_add') }}
                    </button>
                    <button id="user1-add" class="hidden" type="button" data-modal-toggle="kt_modal_add_user">
                    </button>
                </div>
            </div>
            <table class="w-full text-sm text-center text-gray-500 bt-1" id="kt_table_user">
                <thead class="text-xs text-gray-700  bg-gray-50">
                    <tr>
                        <th scope="col" class="py-1 px-6">{{ trans('display.general_no') }}</th>
                        <th scope="col" class="py-3 px-6">{{ trans('display.role_name') }}</th>
                        <th scope="col" class="py-3 px-6">{{ trans('display.general_first_name') }}</th>
                        <th scope="col" class="py-3 px-6">{{ trans('display.general_last_name') }}</th>
                        <th scope="col" class="py-3 px-6">{{ trans('display.general_phone_number') }}</th>
                        <th scope="col" class="py-3 px-6">{{ trans('display.general_register') }}</th>
                        <th scope="col" class="py-3 px-6">{{ trans('display.general_email') }}</th>
                        <th scope="col" class="py-3 px-6">{{ trans('display.action') }}</th>
                    </tr>
                </thead>
                <tbody class="bg-white border-b">
                </tbody>
            </table>
        </div>
        <div class="modal fade" id="kt_modal_edit_user" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered mw-650px">
                <div class="modal-content">
                    <div class="modal-body scroll-y mx-5 mx-xl-15 my-7" id="edit_modal_body" hidden>
                    </div>
                </div>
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
    "use strict";
    var __webpack_exports__ = {};
    var userDatatable;

    var table = document.getElementById('kt_table_user');
    var tableRows = table.querySelectorAll('tbody tr');

    userDatatable = $("#kt_table_user").DataTable({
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
            url: '/user/datalist',
            dataType: "JSON",
            type: 'POST',
            data: function(d) {
                d.user_search = $('#user_username').val();
            },
        },
        columns: [{
                data: null,
                render: function(data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                },
                width: "30px"
            }, {
                data: 'username',
                defaultValue: ''
            }, {
                data: 'firstname',
                defaultValue: ''
            }, {
                data: 'lastname',
                defaultValue: ''
            },
            {
                data: 'phone',
                defaultValue: ''
            },
            {
                data: 'register',
                defaultValue: ''
            }, {
                data: 'email',
                defaultValue: ''
            }, {
                data: 'action',
                width: "150px"
            }
        ],
        columnDefs: [{
            searchable: false,
            orderable: false,
            targets: [0, 7]
        }, {
            class: "text-center",
            targets: [0, 7]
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
        }, ],
        order: [
            [1, "asc"]
        ],
    });
    userDatatable.on('draw', function() {});
    var hostUrl = "js/";
    $(document).ready(function() {
        $('#user_username').keypress(function(event) {
            if (event.which === 13) {
                var searchQuery = $('#user_username').val().trim();
                userDatatable.draw();
            }
        });
        $('#search-button-user').click(function() {
            var searchQuery = $('#user_username').val().trim();
            userDatatable.draw();
        });
    });
</script>
<script>
    var csrfToken = "{{ csrf_token() }}";
</script>

<script>
    var element = document.getElementById('kt_modal_add_user');
    var form = element.querySelector('#kt_modal_add_user_form');
    var filterForm = document.querySelector('[data-kt-user-type-table-filter="form"]');
    var filterButton = filterForm.querySelector('[data-kt-user-type-table-filter="filter"]');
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
        userDatatable.draw();
    });
    var backdrop = $('.kt_modal_backdrop');
    $(document).on('click', '#close', function() {
        toggleModal(false);
        backdrop.addClass('hidden');
    });

    function toggleModal(show) {
        var modal = $('#kt_modal_add_user');
        if (show) {
            modal.removeClass('hidden');
            backdrop.removeClass('hidden');
        } else {
            modal.addClass('hidden');
            backdrop.removeClass('hidden');
        }
    }

    function deleteToggleModal(show) {
        if (show) {
            backdrop.removeClass('hidden');
        } else {
            backdrop.addClass('hidden');
        }
    }

    function addUser() {
        toggleModal(true);
        $('#fmodal').html('');
        $.get('/user/create', function(data) {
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

            $('#kt_modal_add_user_type_form').validate({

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
                        url: '/user/save',
                        type: 'POST',
                        data: $(form).serialize(),

                        success: function(response) {
                            $('#kt_modal_add_user').find("#close").trigger(
                                'click');
                            Swal.fire({
                                title: "{{ trans('messages.success_save') }}",
                                confirmButtonText: "{{ trans('messages.answer_got_it') }}",
                                confirmButtonColor: "#134e4a"
                            });
                            userDatatable.draw();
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

    function editUser(id) {
        toggleModal(true);
        $("#user-add").trigger('click');
        $('#fmodal').html('');
        $.get('/user/' + id + '/edit', function(data) {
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

            $('#kt_modal_edit_user_type_form').validate({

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
                        url: '/user/save',
                        type: 'POST',
                        data: $(form).serialize(),

                        success: function(response) {
                            $('#kt_modal_edit_user_type_form').find("#close").trigger(
                                'click');
                            Swal.fire({
                                title: "{{ trans('messages.success_save') }}",
                                confirmButtonText: "{{ trans('messages.answer_got_it') }}",
                                confirmButtonColor: "#134e4a"
                            });
                            userDatatable.draw();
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


    function deleteUser(id) {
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
                    url: '/user/' + id,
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
                                userDatatable.draw();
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
                        userDatatable.draw();
                        deleteToggleModal(false);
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
</script>

<script>
    $('#search-cancel-user').on('click', function() {
        $('#user_username').val('');
        $('#search_type').val('');
        $("#search-button-user").trigger('click');
    })
</script>

</html>
