<div>
    @php $currentLevel = 0; @endphp
    <div class="relative h-full overflow-auto">
        <div class="flex flex-row gap-2 justify-between">
            <div class="flex" data-kt-layer-types-table-filter="form">
                <div class="flex flex-row gap-2 justify-between pb-4">
                    <div class="relative">
                        <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none w-full xl:w-auto">
                            <svg class="w-4 h-4 text-gray-500" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <input type="text" id="menu_name" class="placeholder-text-medium block pr-2 py-2.5 pl-10 w-full text-sm rounded-lg shadow border-0 focus:ring-0" placeholder="Хайлтын утга оруулах">
                    </div>
                    <div class="flex gap-2">
                        <div class="relative">
                            <div class="flex inset-y-0 left-0 items-center">
                                <button type="submit" id="search-cancel-menu" class="bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center">{{ trans('display.clear') }}</button>
                            </div>
                        </div>
                        <div class="relative">
                            <button type="submit" id="search-button-menu" class="bg-white hover:bg-lime-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center" data-kt-menu-dismiss="true" data-kt-layer-types-table-filter="filter">{{ trans('Хайх') }}</button>
                        </div>
                    </div>
                </div>
                <div class="kt_modal_backdrop hidden fixed inset-0 bg-black bg-opacity-50 z-40"></div>
                <div id="kt_modal_add_menu" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 w-full flex justify-center items-center h-full">
                    <div class="relative p-4 w-full max-w-md h-full md:h-auto">
                        <div class="relative bg-white rounded-xl shadow">
                            <button id="close" type="button" class="absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center" data-modal-toggle="kt_modal_add_menu">
                                <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                </svg>
                                <span class="sr-only">Close modal</span>
                            </button>
                            <div class="p-0" id="fmodal">
                                <h3 class="mb-4 text-xl font-medium text-gray-900">{{ trans('display.general_add') }}
                                </h3>
                                <form class="space-y-6" action="#" id="kt_modal_add_menu_form">
                                    <button type="submit" class="w-[49%] text-black bg-slate-200 hover:bg-slate-300 focus:ring-4 focus:outline-none focus:ring-lime-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">Цуцлах</button>
                                    <button type="submit" class="w-[49%] text-white bg-lime-900 hover:bg-lime-800 focus:ring-4 focus:outline-none focus:ring-lime-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">Хадгалах</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="d-flex justify-content-end ">
                <button onclick="addMenu()" class="bg-white hover:bg-lime-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center whitespace-nowrap" type="button" data-modal-toggle="kt_modal_add_menu">
                    {{ trans('display.general_add') }}
                </button>
                <button id="menu-add" class="hidden" type="button" data-modal-toggle="kt_modal_add_menu">
                </button>
            </div>
        </div>
        <div class="relative overflow-x-auto shadow-md rounded-lg">
            <table id="kt_table_menu" class="w-full text-sm text-center text-gray-500">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                    <tr>
                        <th scope="col" class="py-1 px-6">{{ trans('display.general_no') }}</th>
                        <th scope="col" class="py-3 px-6">{{ trans('display.general_code') }}</th>
                        <th scope="col" class="py-3 px-6">{{ trans('display.general_name') }}</th>
                        <th scope="col" class="py-3 px-6">{{ trans('display.general_url') }}</th>
                        <th scope="col" class="py-3 px-6">{{ trans('display.image') }}</th>
                        <th scope="col" class="py-3 px-6">{{ trans('display.action') }}</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
    <div class="modal fade" id="kt_modal_edit_menu" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered mw-650px">
            <div class="modal-content">
                <div class="modal-body scroll-y mx-5 mx-xl-15 my-7" id="edit_modal_body" hidden>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.3/jquery.validate.min.js"></script>
<script src="/js/plugins/datatables/media/js/jquery.dataTables.min.js"></script>
<script src="/js/plugins/sweetalert/sweetalert2.all.min.js"></script>
<script src="http://ajax.aspnetcdn.com/ajax/jquery.validate/1.11.1/jquery.validate.min.js"></script>
<script>

    menuDatatable = $("#kt_table_menu").DataTable({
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
            url: '/menu/datalist',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            dataType: "JSON",
            type: 'POST',
            data: function(d) {
                d.menu_search = $('#menu_name').val();
            }
        },
        columns: [{
            data: null,
            render: function(data, type, row, meta) {
                return meta.row + meta.settings._iDisplayStart + 1;
            },
            width: "30px"
        }, {
            data: 'code',
            defaultValue: ''
        }, {
            data: 'name',
            defaultValue: ''
        }, {
            data: 'menu_url',
            defaultValue: ''
        }, {
            data: 'menu_icon',
            defaultValue: ''
        }, {
            data: 'action',
            width: "150px"
        }],
        columnDefs: [{
            searchable: false,
            orderable: false,
            targets: [0, 5]
        }, {
            class: "text-center",
            targets: [0, 5]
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
        }, ],
        order: [
            [1, "asc"]
        ],
    });
    menuDatatable.on('draw', function() {});
</script>
<script>
    $(document).ready(function() {
        $('#menu_name').keypress(function(event) {
            if (event.which === 13) {
                var searchQuery = $('#menu_name').val().trim();
                menuDatatable.draw();
            }
        });
        $('#search-button-menu').click(function() {
            var searchQuery = $('#menu_name').val().trim();
            menuDatatable.draw();
        });
    });
</script>
<script>
    var hostUrl = "js/";
</script>
<script>
    var csrfToken = "{{ csrf_token() }}";
</script>
<script>
    var backdrop = $('.kt_modal_backdrop');
    var modal = $('#kt_modal_add_menu');
    $(document).on('click', '#close', function() {
        toggleModal(false, modal, backdrop);
    });

    function addMenu() {
        toggleModal(true, modal, backdrop);
        $('#fmodal').html('');
        $.get('/menu/create', function(data) {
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
            $('#kt_modal_add_menu_type_form').validate({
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
                        url: '/menu/save',
                        type: 'POST',
                        data: $(form).serialize(),
                        success: function(response) {
                            $('#kt_modal_add_menu').find("#close").trigger('click');
                            successSaveMessage();
                            menuDatatable.draw();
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

    var elementEdit = document.getElementById('kt_modal_add_menu');
    $(document).ready(function() {
        $('.menu_edit').on('click', function() {
            const $row = $(this).close('tr');
            const r_id = $row.data('row-id');
            editMenu(r_id);
        });
    });

    function editMenu(id) {
        toggleModal(true, modal, backdrop);
        $("#menu-add").trigger('click');
        $('#fmodal').html('');
        $.get('/menu/' + id + '/edit', function(data) {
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
            $('#kt_modal_edit_menu_type_form').validate({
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
                        url: '/menu/' + id + '/submit',
                        type: 'POST',
                        data: $(form).serialize(),
                        success: function(response) {
                            $('#kt_modal_edit_menu_type_form').find("#close").trigger(
                                'click');
                                successSaveMessage();
                            menuDatatable.draw();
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

    $(document).ready(function() {
        $('.menu_delete').on('click', function() {
            const $row = $(this).close('tr');
            const r_id = $row.data('row-id');
            deleteMenu(r_id);
        });
    });

    function deleteMenu(id) {
        confirmDeletionMessage().then(function(result) {
            if (result.value) {
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: '/menu/' + id + '/delete',
                    type: 'DELETE',
                    beforeSend: function() {},
                    success: function(response) {
                        if (response) {
                            successDeleteMessage();
                                menuDatatable.draw();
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
</script>
<script>
    $('#search-cancel-menu').on('click', function() {
        $('#menu_name').val('');
        $('#search_type').val('');
        $("#search-button-menu").trigger('click');
    })
</script>

</html>