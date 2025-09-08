<div class="relative h-full overflow-auto">
    <div class="flex flex-row gap-2 justify-between">
        <div class="flex" data-kt-legalEntities-type-table-filter="form">
            <div class="flex flex-wrap gap-2 justify-between xl:items-center pb-4">
                <div class="relative">
                    <select id="search_type" class="font-normal text-gray-500 block pr-2 py-2.5 pl-5  w-full xl:w-auto text-sm rounded-lg shadow border-0 focus:ring-0" data-placeholder="{{ trans('display.parent_type') }}">
                        <option value="" disable selected hidden>{{ trans('display.general_type') }}</option>
                        <option value="1">Хувь хүн</option>
                        <option value="2">Байгуулага</option>
                    </select>
                </div>
                <div class="relative">
                    <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none w-full xl:w-auto">
                        <svg class="w-5 h-5 text-gray-500" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <input type="text" id="legalEntities_name" class="placeholder-text-medium block pr-2 py-2.5 pl-10 w-full text-sm rounded-lg shadow border-0 focus:ring-0" placeholder="Хайлтын утга оруулах">
                </div>
                <div class="relative">
                    <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none  w-full xl:w-auto">
                        <svg class="w-5 h-5 text-gray-500" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <input type="text" id="legalEntities_person_register" class="placeholder-text-medium block pr-2 py-2.5 pl-10 w-auto text-sm rounded-lg shadow border-0 focus:ring-0" placeholder="Регистрээр хайх">
                </div>
                <div class="flex gap-2">
                    <div class="relative">
                        <div class="flex inset-y-0 left-0 items-center">
                            <button type="submit" id="search-cancel-legalEnt-settings" class="bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center">{{ trans('display.clear') }}</button>
                        </div>
                    </div>
                    <div class="relative">
                        <button type="submit" id="search-button-legalEnt-settings" class="bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center" data-kt-menu-dismiss="true" data-kt-legalEntities-type-table-filter="filter">{{ trans('Хайх') }}</button>
                    </div>
                </div>
            </div>
            <!-- Add this backdrop div -->
            <div class="kt_modal_backdrop hidden fixed inset-0 bg-black bg-opacity-50 z-40"></div>
            <div id="kt_modal_add_legalEntities_type" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 w-full flex justify-center items-center h-full">
                <div class="relative p-4 w-full max-w-md h-full md:h-auto">
                    <div class="relative bg-white rounded-xl shadow">
                        <button id="close-button-legal" type="button" class="absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center" data-modal-toggle="kt_modal_add_legalEntities_type">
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
        <div class="d-flex justify-content-end " data-kt-legalEntities-table-toolbar="base">
            <button onclick="addLegalEntitiesType()" class="bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center whitespace-nowrap" type="button" data-modal-toggle="kt_modal_add_legalEntities_type">
                {{trans('display.general_add')}}
            </button>
            <button id="legalEntities1-add" class="hidden" type="button" data-modal-toggle="kt_modal_add_legalEntities_type">
            </button>
        </div>
    </div>
    <div class="relative overflow-x-auto shadow-md rounded-lg">
        <table class="w-full text-sm text-center text-gray-500 bt-1" id="kt_table_legalEntities">
            <thead class="text-xs text-gray-700  bg-gray-50">
                <tr>
                    <th scope="col" class="py-1 px-6">{{trans('display.general_no')}}</th>
                    <th scope="col" class="py-3 px-6">{{trans('menu.legal_entities')}}</th>
                    <th scope="col" class="py-3 px-6">{{trans('display.general_type')}}</th>
                    <th scope="col" class="py-3 px-6">{{trans('display.general_type_company')}}</th>
                    <th scope="col" class="py-3 px-6">{{trans('display.general_register')}}</th>
                    <th scope="col" class="py-3 px-6">{{trans('display.general_register_company')}}</th>
                    <th scope="col" class="py-3 px-6">{{trans('display.general_email')}}</th>
                    <th scope="col" class="py-3 px-6">{{trans('display.general_phone_number')}}</th>
                    <th scope="col" class="py-3 px-6">{{trans('display.general_address')}}</th>
                    <th scope="col" class="py-3 px-6">{{trans('display.general_created_at')}}</th>
                    <th scope="col" class="py-3 px-6">{{trans('display.action')}}</th>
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
    var __webpack_exports__ = {};
    var legalEntitiesDatatable;

    legalEntitiesDatatable = $("#kt_table_legalEntities").DataTable({
        processing: true
        , serverSide: true
        , deferRender: true
        , autoWidth: false
        , responsive: true
        , lengthChange: false
        , filter: false
        , dataType: 'json'
        , paginationType: "full_numbers"
        , language: {
            "emptyTable": "{{ trans('display.table_empty_table') }}"
            , "info": "{{ trans('display.table_info') }}"
            , "infoEmpty": "{{ trans('display.table_no_result') }}"
            , "infoFiltered": "{{ trans('display.table_sorted_from') }}"
            , "infoThousands": ",",
            // "lengthMenu": "{{ trans('display.table_length') }}",
            "loadingRecords": "{{ trans('display.table_loading') }}"
            , "processing": "{{ trans('display.table_processing') }}"
            , "search": "{{ trans('display.table_search') }}"
            , "zeroRecords": "{{ trans('display.table_zero_record') }}"
            , "paginate": {
                "first": "{{ trans('display.table_first') }}"
                , "last": "{{ trans('display.table_last') }}"
                , "next": "{{ trans('display.table_next') }}"
                , "previous": "{{ trans('display.table_previous') }}"
            }
            , "aria": {
                // "sortAscending": ": цагаан толгойн дарааллаар эрэмбэлэх",
                // "sortDescending": ": цагаан толгойн эсрэг дарааллаар эрэмбэлэх"
            }
        }
        , ajax: {
            headers: {
                'X-CSRF-TOKEN': csrfToken
            }
            , url: '/legal/entities/datalist'
            , dataType: "JSON"
            , type: 'POST'
            , data: function(d) {
                // d.object_purpose_type = $('#object_purpose_type_search').val();
                d.legalEntities_search = $('#legalEntities_name').val();
                d.legalEntities_code = $('#legalEntities_person_register').val();
                d.legalEntities_type = $('#search_type').val();
                // d.building_no = $('#building_no_search').val();
                // d.admin_unit1 = $('#au_level1').val();

            }
        , }
        , columns: [{
                data: null
                , render: function(data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }
                , width: "30px"
            }, {
                data: 'name'
                , defaultValue: ''
            }, {
                data: 'type'
                , render: function(data, type, row) {
                    if (row.type_code >= 2702 && row.type_code <= 2704) {
                        return data;
                    } else {
                        return '';
                    }
                }
                , defaultValue: ''
            }
            , {
                data: 'type'
                , render: function(data, type, row) {
                    if (row.type_code >= 2003 && row.type_code <= 2007) {
                        return data;
                    } else {
                        return '';
                    }
                }
                , defaultValue: ''
            }
            , {
                data: 'person_register'
                , defaultValue: ''
            }, {
                data: 'tin_id'
                , defaultValue: ''
            }, {
                data: 'email_address'
                , defaultValue: ''
            }, {
                data: 'phone'
                , defaultValue: ''
            }, {
                data: 'address'
                , defaultValue: ''
            }, {
                data: 'created_at'
                , defaultValue: ''
            }, {
                data: 'action'
                , width: "150px"
            }
        ]
        , columnDefs: [{
                searchable: false
                , orderable: false
                , targets: [0, 9]
            }, {
                class: "text-center"
                , targets: [0, 9]
            }, {
                class: "text-left"
                , targets: [1]
            }, {
                class: "text-left"
                , targets: [2]
            }, {
                class: "text-left"
                , targets: [3]
            }, {
                class: "text-left"
                , targets: [4]
            }, {
                class: "text-left"
                , targets: [5]
            }, {
                class: "text-left"
                , targets: [6]
            }, {
                class: "text-left"
                , targets: [7]
            }, {
                class: "text-left"
                , targets: [8]
            }, {
                class: "text-left"
                , targets: [9]
            },

        ]
        , order: [
            [1, "asc"]
        ],
        // dom: '<"pull-left"B><"pull-right"l><"clear">tip',
    });
</script>
<script>
    var filterForm = document.querySelector('[data-kt-legalEntities-type-table-filter="form"]');
    var filterButton = filterForm.querySelector('[data-kt-legalEntities-type-table-filter="filter"]');
    // Filter  on submit
    filterButton.addEventListener('click', function() {
        var filterString = '';
        legalEntitiesDatatable.draw();
    });

    //search when pressed 'enter'
    $('#legalEntities_name, #search_type, #legalEntities_person_register').on('keypress', function(e){
        if (e.which == 13) {
            filterButton.click(); 
        }
    });

    //modal toggle
    var backdrop = $('.kt_modal_backdrop');
    var modal = $('#kt_modal_add_legalEntities_type');

    $(document).on('click', '#close-button-legal', function() {
        toggleModal(false, modal, backdrop);
        backdrop.addClass('hidden');
    });

    //add legal entities
    function addLegalEntitiesType() {
        toggleModal(true, modal, backdrop);
        $('#fmodal').html('');
        $.get('/legal/entities/create', function(data) {
            $('#fmodal').html(data);
            jQuery.extend(jQuery.validator.messages, {
                required: "Заавал бөглөх шаардлагатай.",
                number: "Зөв тоо оруулна уу.",
                digits: "Please enter only digits.",
                email: "Хүчинтэй имэйл хаяг оруулна уу.",
                digits: "Зөвхөн цифр оруулна уу.",
                date: "Хүчинтэй огноо оруулна уу.",
                dateISO: "Хүчинтэй огноо (ISO) оруулна уу.",
                url: "Хүчинтэй URL оруулна уу.",
                minlength: jQuery.validator.format("Хамгийн багадаа {0} тэмдэгт оруулна уу."),
            });
            $('#kt_modal_add_legalEntities_type_form').validate({
                rules: {
                    phone: {
                        required: true,
                        digits: true,
                        minlength: 8
                    },
                    company_phone: {
                        required: true,
                        digits: true,
                        minlength: 8
                    },
                },
                messages: {
                    person_type: {
                        required: "Хуулийн этгээдийн төрөл сонгоно уу."
                    },
                    countries: {
                        required: "Улс сонгоно уу."
                    },
                    admin_unit1: {
                        required: "Аймаг,хот сонгоно уу."
                    },
                    admin_unit2: {
                        required: "Сум, дүүрэг сонгоно уу."
                    },
                    admin_unit3: {
                        required: "Баг, хороо сонгоно уу."
                    },
                    company_type: {
                        required: "Хуулийн этгээдийн төрөл сонгоно уу."
                    },
                    phone: {
                        required: "Утасны дугаар оруулна уу.",
                        digits: "Зөвхөн тоо оруулна уу.",
                        minlength: "Утасны дугаар 8 оронтой байх ёстой."
                    },
                    company_phone: {
                        required: "Утасны дугаар оруулна уу.",
                        digits: "Зөвхөн тоо оруулна уу.",
                        minlength: "Утасны дугаар 8 оронтой байх ёстой."
                    },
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
                    event.preventDefault();
                    var formData = new FormData(form);
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': csrfToken
                        },
                        url: '/legal/entities',
                        type: 'POST',
                        data: formData,
                        processData: false,  
                        contentType: false,
                        beforeSend: function() {
                        },
                        success: function(response) {
                            toggleModal(false, modal, backdrop);
                            if(response){
                                successSaveMessage();
                                legalEntitiesDatatable.draw();
                            } else {
                                errorSaveMessage();
                            }
                        },
                        error: function(xhr, textStatus, error) {
                            console.log(xhr.statusText);
                            console.log(textStatus);
                            console.log(error);
                        },
                    });
                }
                , errorPlacement: function(error, element) {
                    error.insertAfter(element);
                }
            });
            var elementAdd = document.getElementById('kt_modal_add_legalEntities_type_form');

            var cancelButtonAdd = elementAdd.querySelector('[data-kt--type-add-modal-action="cancel"]');
            cancelButtonAdd.addEventListener('click', e => {
                e.preventDefault();
                toggleModal(false, modal, backdrop);
            });
        });
    }

    // edit legal entities
    var elementEdit = document.getElementById('kt_modal_add_legalEntities_type');
    function editLegalEntitiesType(id) {
        toggleModal(true, modal, backdrop);
        $('#fmodal').html('');
        $.get('/legal/entities/' + id + '/edit', function(data) {
            $('#fmodal').html(data);
            jQuery.extend(jQuery.validator.messages, {
                required: "Заавал бөглөх шаардлагатай.",
                number: "Зөв тоо оруулна уу.",
                digits: "Please enter only digits.",
                email: "Хүчинтэй имэйл хаяг оруулна уу.",
                digits: "Зөвхөн цифр оруулна уу.",
                date: "Хүчинтэй огноо оруулна уу.",
                dateISO: "Хүчинтэй огноо (ISO) оруулна уу.",
                url: "Хүчинтэй URL оруулна уу.",
                minlength: jQuery.validator.format("Хамгийн багадаа {0} тэмдэгт оруулна уу."),
            });

            $('#kt_modal_edit_legalEntities_type_form').validate({
                rules: {
                    phone: {
                        required: true,
                        digits: true,
                        minlength: 8
                    },
                    company_phone: {
                        required: true,
                        digits: true,
                        minlength: 8
                    },
                },
                messages: {
                    person_type: {
                        required: "Хуулийн этгээдийн төрөл сонгоно уу."
                    },
                    countries: {
                        required: "Улс сонгоно уу."
                    },
                    admin_unit1: {
                        required: "Аймаг,хот сонгоно уу."
                    },
                    admin_unit2: {
                        required: "Сум, дүүрэг сонгоно уу."
                    },
                    admin_unit3: {
                        required: "Баг, хороо сонгоно уу."
                    },
                    company_type: {
                        required: "Хуулийн этгээдийн төрөл сонгоно уу."
                    },
                    phone: {
                        required: "Утасны дугаар оруулна уу.",
                        digits: "Зөвхөн тоо оруулна уу.",
                        minlength: "Утасны дугаар 8 оронтой байх ёстой."
                    },
                    company_phone: {
                        required: "Утасны дугаар оруулна уу.",
                        digits: "Зөвхөн тоо оруулна уу.",
                        minlength: "Утасны дугаар 8 оронтой байх ёстой."
                    },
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
                    event.preventDefault();
                    var formData = new FormData(form);
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': csrfToken
                        },
                        url: '/legal/entities/update/' + id,
                        type: 'POST',
                        data: formData,
                        processData: false,  
                        contentType: false,
                        beforeSend: function() {
                        },
                        success: function(response) {
                            toggleModal(false, modal, backdrop);
                            if(response){
                                successEditMessage();
                                legalEntitiesDatatable.draw();
                            } else {
                                errorSaveMessage();
                            }
                        },
                        error: function(xhr, textStatus, error) {
                            console.log(xhr.statusText);
                            console.log(textStatus);
                            console.log(error);
                        },
                    });
                }
                , errorPlacement: function(error, element) {
                    error.insertAfter(element);
                }
            });
            var elementEdit = document.getElementById('kt_modal_edit_legalEntities_type_form');

            var cancelButtonEdit = elementEdit.querySelector('[data-kt--type-edit-modal-action="cancel"]');
            cancelButtonEdit.addEventListener('click', e => {
                e.preventDefault();
                toggleModal(false, modal, backdrop);
            });
        }).fail(function(xhr) {
            if (xhr.status === 404) {
                alert('Legal entity not found');
            } else {
                errorMessage();
                toggleModal(false, modal, backdrop);
            }
        });;
    }


    function deleteLegalEntitiesType(id) {
        confirmDeletionMessage().then(function(result) {
            if (result.value) {
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    }
                    , url: '/legal/entities/' + id
                    , type: 'DELETE'
                    , beforeSend: function() {}
                    , success: function(response) {
                        if (response) {
                            successDeleteMessage();
                            legalEntitiesDatatable.draw();
                        } else {
                            errorDeleteMessage();
                        }
                        legalEntitiesDatatable.draw();
                    }
                    , error: function(xhr, textStatus, error) {
                        console.log(xhr.statusText);
                        console.log(textStatus);
                        console.log(error);
                    }
                    , async: false
                });
            } else if (result.dismiss === 'cancel') {
                cancelDeleteMessage();
            }
        });
    };

</script>

<script>
    $('#search-cancel-legalEnt-settings').on('click', function() {
        $('#legalEntities_name').val('');
        $('#legalEntities_person_register').val('');
        $('#search_type').val('');
        $("#search-button-legalEnt-settings").trigger('click');
    })
</script>
