<div class="flex flex-col gap-2 justify-between">
    <div class="flex justify-between gap-2" data-kt-capacityOrder-type-table-filter="form">
        <div class="flex flex-wrap gap-2 justify-between xl:items-center pb-4">
            <div class="relative">
                <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none w-full xl:w-auto">
                    <svg class="w-5 h-5 text-gray-500" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"></path></svg>
                </div>
                <input type="text" id="search_client_name" placeholder="Захиалагчийн нэрээр хайх" class="placeholder-text-medium block pr-2 py-2.5 pl-10 w-full text-sm rounded-lg shadow border-0 focus:ring-0">
            </div>
            <div class="flex gap-2">
                <div class="relative">
                    <div class="flex inset-y-0 left-0 items-center">
                        <button type="submit" id="search-cancel-capacityOrder" class="bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center">{{ trans('display.clear') }}</button>
                    </div>
                </div>
                <div class="relative">
                    <button type="submit" id="search-button-capacityOrder" class="bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center" data-kt-menu-dismiss="true" data-kt-capacityOrder-type-table-filter="filter">{{ trans('Хайх') }}</button>
                </div>
            </div>
            <div class="kt_modal_backdrop hidden fixed inset-0 bg-black bg-opacity-50 z-40"></div>
            <!-- Add this backdrop div -->
            <div id="kt_modal_add_capacityOrder" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed inset-0 z-50 w-full h-full flex justify-center items-center">
                <div class="relative p-4 w-full max-w-md m-auto">
                    <div class="relative bg-white rounded-xl shadow">
                        <button id="close" type="button" class="absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center">
                            <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="sr-only">Close modal</span>
                        </button>
                        <div class="p-0" id="fmodal">

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="d-flex justify-content-end" data-kt-capacityOrder-table-toolbar="base">
            <button id="addOrderModal" class="bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center whitespace-nowrap" type="button">
                {{ trans('display.general_add') }}
            </button>
            <button id="capacityOrder1-add" class="hidden" type="button">
            </button>
        </div>
    </div>
    <div class="relative overflow-x-auto shadow-md rounded-lg">
        <table class="w-full text-sm text-center text-gray-500 bt-1" id="kt_table_capacityOrder">
            <thead class="text-xs text-gray-700  bg-gray-50">
                <tr>
                    <th scope="col" class="py-1 px-6">{{ trans('display.general_no') }}</th>
                    <th scope="col" class="py-3 px-6">{{ trans('display.capacity_order') }}</th>
                    <th scope="col" class="py-3 px-6">{{ trans('display.general_description') }}</th>
                    <th scope="col" class="py-3 px-6">{{ trans('display.general_created_at') }}</th>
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

<script>
    var csrfToken = "{{ csrf_token() }}";
</script>

<script>
    "use strict";
    var capacityOrderDatatable;

    capacityOrderDatatable = $("#kt_table_capacityOrder").DataTable({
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

            }
        },
        ajax: {
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            url: '/capacityOrder/datalist',
            dataType: "JSON",
            type: 'POST',
            data: function(d) {
                d.search_client_name = $('#search_client_name').val();
            },
        },
        columns: [{
            data: null,
            render: function(data, type, row, meta) {
                return meta.row + meta.settings._iDisplayStart + 1;
            },
            width: "30px"
        }, {
            data: 'first_name',
            defaultValue: ''
        }, {
            data: 'description',
            defaultValue: ''
        }, {
            data: 'created_at',
            defaultValue: ''
        }, {
            data: 'action',
            width: "150px"
        }],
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
    });
    
    var filterForm = document.querySelector('[data-kt-capacityOrder-type-table-filter="form"]');
    var filterButton = filterForm.querySelector('[data-kt-capacityOrder-type-table-filter="filter"]');
    filterButton.addEventListener('click', function() {
        capacityOrderDatatable.draw();
    });

    var search_btn = document.getElementById("search-button-capacityOrder");

    $('#search_client_name').on('keypress', function(e) {
        if (e.which == 13) {
            search_btn.click();
        }
    });
</script>

<script>
    //modal toggle
    var backdrop = $('.kt_modal_backdrop');
    var modal = $('#kt_modal_add_capacityOrder');

    $(document).on('click', '#close', function() {
        toggleModal(false, modal, backdrop);
    });

    function hide() {
        toggleModal(false, modal, backdrop);
    }

    $(document).ready(function() {
        var elementEdit = document.getElementById('kt_modal_add_capacityOrder');
        $(document).on('click', '#addOrderModal', function() {
            toggleModal(true, modal, backdrop);
            $('#fmodal').html('');
            $.get('/capacityOrder/create', function(data) {
                $('#fmodal').html(data);
                jQuery.extend(jQuery.validator.messages, {
                    required: "Заавал бөглөх шаардлагатай.",
                });

                $('#kt_modal_add_capacityOrder_form').validate({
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
                            url: '/capacityOrder',
                            type: 'POST',
                            data: $(form).serialize(),
                            beforeSend: function() {},
                            success: function(response) {
                                if (response.status) {
                                    $('#kt_modal_add_capacityOrder').find("#close").trigger('click');
                                    successSaveMessage();
                                    capacityOrderDatatable.draw();
                                } else {
                                    customMessage(response.message, "error");
                                }
                            },
                            error: function(xhr, textStatus, error) {
                                console.log(xhr.statusText);
                                console.log(textStatus);
                                console.log(error);
                            },
                        });
                    },
                    errorPlacement: function(error, element) {
                        error.insertAfter(element);
                    }
                });

            });
        });
    });

    // edit function
    var elementEdit = document.getElementById('kt_modal_add_capacityOrder');

    function editCapacityOrder(id) {
        $('#capacityOrder').html('');
        $.ajax({
            url: '/capacityOrder/' + id + '/tab',
            type: 'GET',
            success: function(response) {
                $('#capacityOrder').html(response);
            },
            error: function(error) {
                console.log("Error:", error);
            }
        });

    }

    function deleteCapacityOrder(id) {
        confirmDeletionMessage().then(function(result) {
            if (result.value) {
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    },
                    url: '/capacityOrder/' + id,
                    type: 'DELETE',
                    beforeSend: function() {},
                    success: function(response) {
                        if (response) {
                            successDeleteMessage();
                            capacityOrderDatatable.draw();
                        } else {
                            errorDeleteMessage();
                        }
                        capacityOrderDatatable.draw();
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
    $('#search-cancel-capacityOrder').on('click', function() {
        $('#search_client_name').val('');
        $("#search-button-capacityOrder").trigger('click');
    })
</script>

</html>
