<div class="relative h-full overflow-auto">
    <div class="flex flex-col  gap-2 justify-between">
        <div class="flex gap-2 justify-between" data-kt-permission-type-table-filter="form">
            <div class="flex flex-wrap gap-2 items-center pb-4">
                <div class="relative">
                    <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none w-full xl:w-auto">
                        <svg class="w-5 h-5 text-gray-500" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <input type="text" id="search_rancher_register" class="placeholder-text-medium block pr-2 py-2.5 pl-10 w-full text-sm rounded-lg shadow border-0 focus:ring-0" placeholder="{{ trans('display.search_company') }}">
                </div>
                <div class="flex gap-2">
                    <div class="relative">
                        <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none xl:w-auto">
                            <svg class="w-5 h-5 text-gray-500" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <input type="text" id="search_rancher_name" class="placeholder-text-medium block pr-2 py-2.5 pl-10 w-full text-sm rounded-lg shadow border-0 focus:ring-0" placeholder="{{ trans('display.search_name') }}">
                    </div>
                    <div class="relative">
                        <div class="flex inset-y-0 left-0 items-center">
                            <button type="submit" id="search-cancel-household" class="bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center">{{ trans('display.clear') }}</button>
                        </div>
                    </div>
                    <div class="relative">
                        <button type="submit" id="rancherhousehold-search-button" class="bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center" data-kt-menu-dismiss="true" data-kt-permission-type-table-filter="filter">{{ trans('display.search') }}</button>
                    </div>
                </div>
                <div class="kt_modal_backdrop hidden fixed inset-0 bg-black bg-opacity-50 z-40"></div>
                <!-- Add this backdrop div -->
                <div id="kt_modal_household" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed inset-0 z-50 w-full h-full flex justify-center items-center">
                    <div class="relative p-4 w-full max-w-md m-auto">
                        <div class="relative bg-white rounded-xl shadow">
                            <button id="close" type="button"
                                class="absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center">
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
            <div class="d-flex justify-content-end">
                <button id="addModal" class="bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center whitespace-nowrap" type="button">
                    {{ trans('display.general_add') }}
                </button>
            </div>
        </div>
        <div class="relative overflow-x-auto shadow-md rounded-lg">
            <table class="w-full text-sm text-center text-gray-500 bt-1" id="kt_table_rancher_household">
                <thead class="text-xs text-gray-700  bg-gray-50">
                    <tr>
                        <th scope="col" class="py-1 px-6">{{ trans('display.general_no') }}</th>
                        <th scope="col" class="py-1 px-6">{{ trans('display.general_no') }}</th>
                        <th scope="col" class="py-3 px-6">{{ trans('display.general_register') }}</th>
                        <th scope="col" class="py-3 px-6">{{ trans('display.general_first_name') }}</th>
                        <th scope="col" class="py-3 px-6">{{ trans('display.general_name') }}</th>
                        <th scope="col" class="py-3 px-6">{{ trans('display.general_type') }}</th>
                        <th scope="col" class="py-3 px-6">{{ trans('display.general_created_at') }}</th>
                        <th scope="col" class="py-3 px-6">{{ trans('display.action') }}</th>
                    </tr>
                </thead>
                <tbody class="bg-white border-b">
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.3/jquery.validate.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/typeahead.js/0.11.1/typeahead.bundle.min.js"></script>
<script src="/js/plugins/datatables/media/js/jquery.dataTables.min.js"></script>

<script>
    "use strict";
    var rancherHouseholdTable;

    rancherHouseholdTable = $("#kt_table_rancher_household").DataTable({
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
            "lengthMenu": "{{ trans('display.table_length') }}",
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
            url: '/household/datalist',
            dataType: "JSON",
            type: 'POST',
            data: function(d) {
                d.search_rancher_register = $('#search_rancher_register').val();
                d.search_rancher_name = $('#search_rancher_name').val();
            },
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
                data: 'person_register',
                defaultValue: ''
            }, {
                data: 'name',
                defaultValue: ''
            }, {
                data: 'group_name',
                defaultValue: ''
            },
            {
                data: 'g_type',
                defaultValue: ''
            },
            {
                data: 'created_at',
                defaultValue: ''
            }, {
                data: 'action',
                width: "150px"
            }
        ],
        columnDefs: [{
            searchable: false,
            orderable: false,
            targets: [1, 5, 7]
        }, {
            class: "text-center",
            targets: [1, 5]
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
    });

    var rancherHouseholdFilter = document.getElementById("rancherhousehold-search-button");
    rancherHouseholdFilter.addEventListener('click', function() {
        rancherHouseholdTable.draw();
    });

    $('#search_rancher_register, #search_rancher_name').on('keypress', function(e) {
        if (e.which == 13) {
            rancherHouseholdFilter.click();
        }
    });

    $('#search-cancel-household').on('click', function() {
        $('#search_rancher_register').val('');
        $("#search_rancher_name").val('');
        $("#rancherhousehold-search-button").trigger('click');
    })
</script>

<script>
    //popup show, hide
    var modal = $('#kt_modal_household');
    var backdrop = $('.kt_modal_backdrop');

    $(document).on('click', '#close', function() {
        toggleModal(false, modal, backdrop);
    });

    //malchin orh nemeh
    $(document).on('click', '#addModal', function() {
        toggleModal(true, modal, backdrop);

        $('#fmodal').html('');
        $.get('/household/registration/create', function(data) {
            $('#fmodal').html(data);
            jQuery.extend(jQuery.validator.messages, {
                required: "Заавал бөглөх шаардлагатай.",
                number: "Зөв тоо оруулна уу.",
                digits: "Please enter only digits.",
            });
            $('#kt_modal_add_household_form').validate({
                ignore: [],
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
                    var personRegisterValue = document.getElementById('person_register').value;
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': csrfToken
                        },
                        url: '/household/registration',
                        type: 'POST',
                        data: $(form).serialize(),
                        beforeSend: function() {},
                        success: function(response) {
                            if (response.status) {
                                    toggleModal(false, modal, backdrop);
                                successSaveMessage();
                                rancherHouseholdTable.draw();
                            } else {
                                customMessage(response.message);
                            }
                        },
                        error: function(xhr, textStatus, error) {
                            console.log(xhr.statusText);
                            console.log(textStatus);
                            console.log(error);
                        },

                    }).done(function(data) {});
                },
                errorPlacement: function(error, element) {
                    error.insertAfter(element);
                }
            });
            var cancelButtonAdd = modal.find('[kt-household-add-modal-action="cancel"]');
            if (cancelButtonAdd.length > 0) {
                cancelButtonAdd[0].addEventListener('click', function() {
                    toggleModal(false, modal, backdrop);
                });
            } else {
                console.log('Cancel button not found');
            }
        });
    });

    function deleteRancherHousehold(id) {
        confirmDeletionMessage().then(function(result) {
            if (result.value) {
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    },
                    url: '/household/registration/' + id,
                    type: 'DELETE',
                    beforeSend: function() {},
                    success: function(response) {
                        toggleModal(false, modal, backdrop);
                        if (response) {
                            successDeleteMessage();
                            rancherHouseholdTable.draw();
                        } else {
                            errorDeleteMessage();
                        }
                        rancherHouseholdTable.draw();
                    },
                    error: function(xhr, textStatus, error) {
                        console.log(xhr.statusText);
                        console.log(textStatus);
                        console.log(error);
                    },
                });
            } else if (result.dismiss === 'cancel') {
                cancelDeleteMessage();
            }
        });
    }
</script>
