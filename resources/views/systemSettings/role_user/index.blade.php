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
                <div class="flex" data-kt-role-user-type-table-filter="form">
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
                                <button type="submit" id="search-button-role" class="bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center" data-kt-user-dismiss="true" data-kt-role-user-type-table-filter="filter">{{ trans('Хайх') }}</button>
                            </div>
                        </div>
                    </div>
                    <div id="kt_modal_add_role_user" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 w-full md:inset-0 h-modal justify-center items-center">
                        <div class="relative p-4 w-full max-w-md h-full md:h-auto">
                            <div class="relative bg-white rounded-xl shadow">
                                <button id="close" type="button" class="absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center" data-modal-toggle="kt_modal_add_role_user">
                                    <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                    </svg>
                                    <span class="sr-only">Close modal</span>
                                </button>
                                <div class="p-0" id="fmodal">
                                    <h3 class="mb-4 text-xl font-medium text-gray-900"></h3>
                                    <form class="space-y-6" action="#" id="kt_modal_add_role_user_form">
                                        <button type="submit" class="w-[49%] text-black bg-slate-200 hover:bg-slate-300 focus:ring-4 focus:outline-none focus:ring-lime-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">{{ trans('display.cancel') }}</button>
                                        <button type="submit" class="w-[49%] text-white bg-lime-900 hover:bg-lime-800 focus:ring-4 focus:outline-none focus:ring-lime-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">{{ trans('display.submit') }}</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="d-flex justify-content-end " data-kt-role-user-table-toolbar="base">
                    <button onclick="addRoleUser()" class="bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center whitespace-nowrap" type="button" data-modal-toggle="kt_modal_add_role_user">
                        {{ trans('display.general_add') }}
                    </button>
                    <button id="role1-add" class="hidden" type="button" data-modal-toggle="kt_modal_add_role_user">
                    </button>
                </div>
            </div>
            <div class="relative overflow-x-auto shadow-md rounded-lg">
                <table class="w-full text-sm text-center text-gray-500 bt-1" id="kt_table_role_user">
                    <thead class="text-xs text-gray-700  bg-gray-50">
                        <tr>
                            <th scope="col" class="py-1 px-6">{{ trans('display.general_no') }}</th>
                            <th scope="col" class="py-3 px-6">{{ trans('display.general_role') }}</th>
                            <th scope="col" class="py-3 px-6">{{ trans('display.general_user') }}</th>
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
    var roleDatatable;

    roleDatatable = $("#kt_table_role_user").DataTable({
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
            url: '/role/user/datalist',
            dataType: "JSON",
            type: 'POST',
            data: function(d) {
                d.role_user_search = $('#user_id').val();
            },
        },
        columns: [{
            data: null,
            render: function(data, type, row, meta) {
                return meta.row + meta.settings._iDisplayStart + 1;
            },
            width: "30px"
        }, {
            data: 'role_id',
            defaultValue: ''
        }, {
            data: 'user_id',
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
    roleDatatable.on('draw', function() {});
</script>
<script>
    var csrfToken = "{{ csrf_token() }}";
</script>
<script>
    var element = document.getElementById('kt_modal_add_role_user');
    var form = element.querySelector('#kt_modal_add_role_user_form');
    var filterForm = document.querySelector('[data-kt-role-user-type-table-filter="form"]');
    var filterButton = filterForm.querySelector('[data-kt-role-user-type-table-filter="filter"]');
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
        roleDatatable.draw();
    });

    function addRoleUser() {
        $('#fmodal').html('');
        $.get('/role/user/create', function(data) {
            $('#fmodal').html(data);
            $('#kt_modal_add_role_user_form').validate({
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
                        url: '/role/user',
                        type: 'POST',
                        data: $(form).serialize(),
                        beforeSend: function() {

                        },
                        success: function(response) {
                            $('#kt_modal_add_role_user').find("#close").trigger(
                                'click');
                            successSaveMessage();
                            roleDatatable.draw();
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
            const cancelButtonEdit = elementEdit.querySelector(
                '[data-kt-role-user-add-modal-action="cancel"]');
            cancelButtonEdit.addEventListener('click', e => {
                e.preventDefault();
                Swal.fire({
                    text: "{{ trans('messages.warning_like_stop_process') }}",
                    type: "info",
                    showCancelButton: true,
                    confirmButtonText: "{{ trans('messages.confirm_stop') }}",
                    confirmButtonColor: "#134e4a",
                    cancelButtonText: "{{ trans('messages.no_return') }}",
                    cancelButtonColor: "#999999",
                    reverseButtons: true,
                    focusConfirm: false,
                    focusCancel: true
                }).then(function(result) {
                    if (result.value) {
                        $('#kt_modal_add_fertilizers_type').find("#close").trigger('click');
                    } else if (result.dismiss === 'cancel') {
                        Swal.fire({
                            text: "{{ trans('messages.success_cancel') }}",
                            confirmButtonText: "{{ trans('messages.answer_got_it') }}",
                            confirmButtonColor: "#134e4a",
                        });
                    }
                });
            });
        });
    }

    var elementEdit = document.getElementById('kt_modal_add_role_user');

    function editRoleUser(id) {
        $("#role1-add").trigger('click');
        $('#fmodal').html('');
        $.get('/role/user/' + id + '/edit', function(data) {
            $('#fmodal').html(data);
            $('#kt_modal_edit_role_user_type_form').validate({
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
                        url: '/role/user/' + id,
                        type: 'PUT',
                        data: $(form).serialize(),
                        beforeSend: function() {},
                        success: function(response) {
                            $('#kt_modal_add_role_user').find("#close").trigger(
                                'click');
                            Swal.fire({
                                text: "{{ trans('messages.success_edit') }}",
                                icon: "success",
                                buttonsStyling: false,
                                confirmButtonText: "{{ trans('messages.answer_got_it') }}",
                                customClass: {
                                    confirmButton: "btn fw-bold btn-primary",
                                }
                            });
                            roleDatatable.draw();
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
            var cancelButtonEdit = elementEdit.querySelector(
                '[data-kt-role-user-edit-modal-action="cancel"]');
            cancelButtonEdit.addEventListener('click', e => {
                e.preventDefault();
                Swal.fire({
                    text: "{{ trans('messages.warning_like_stop_process') }}",
                    icon: "warning",
                    showCancelButton: true,
                    buttonsStyling: false,
                    confirmButtonText: "{{ trans('messages.confirm_stop') }}",
                    cancelButtonText: "{{ trans('messages.no_return') }}",
                    customClass: {
                        confirmButton: "btn btn-primary",
                        cancelButton: "btn btn-active-light"
                    }
                }).then(function(result) {
                    if (result.value) {
                        $('#kt_modal_add_role_user').find("#close-button-role")
                            .trigger('click');
                    } else if (result.dismiss === 'cancel') {
                        Swal.fire({
                            text: "{{ trans('messages.success_cancel') }}",
                            icon: "error",
                            buttonsStyling: false,
                            confirmButtonText: "{{ trans('messages.answer_got_it') }}",
                            customClass: {
                                confirmButton: "btn btn-primary",
                            }
                        });
                    }
                });
            });
        }).fail(function(xhr) {
            if (xhr.status === 404) {
                alert('Role not found');
            } else {
                Swal.fire({
                    title: "Алдаа гарлаа.",
                    icon: "error",
                    confirmButtonText: "{{ trans('messages.answer_got_it') }}",
                    confirmButtonColor: "#134e4a",
                });
                $('#kt_modal_add_role_user').find("#close-button-role").trigger('click');
            }
        });
    }

    function deleteRole(id) {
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
                    url: '/role/user/' + id,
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
                                roleDatatable.draw();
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
                        roleDatatable.draw();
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
    $('#search-cancel-role').on('click', function() {
        $('#user_id').val('');
        $("#search-button-role").trigger('click');
    })
</script>

</html>