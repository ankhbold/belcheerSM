<link rel="stylesheet" href="https://unpkg.com/flowbite@1.4.5/dist/flowbite.min.css" />
<!-- <link href="/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css" /> -->
<meta name="csrf-token" content="{{ csrf_token() }}">
<link href="/css/button.css" rel="stylesheet" type="text/css" />
<link href="/css/table.css" rel="stylesheet" type="text/css" />
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/1.8.1/flowbite.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
<link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/1.8.1/flowbite.min.css" rel="stylesheet" />
<div>
    @php $currentLevel = 0; @endphp
    <div class="relative h-full overflow-auto">
        <div class="flex flex-row xl:flex-col gap-2 justify-between">
            <div class="flex" data-kt-layer-types-table-filter="form">
                <div class="flex flex-row xl:flex-col gap-2 justify-between xl:items-center pb-4">
                    <div class="relative w-full">
                        <div
                            class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none w-full xl:w-auto">
                            <svg class="w-4 h-4 text-gray-500" aria-hidden="true" fill="currentColor"
                                viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd"
                                    d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                                    clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <input type="text" id="search-attribute"
                            class="placeholder-text-medium block pr-2 py-2.5 pl-10 w-full text-sm rounded-lg shadow border-0 focus:ring-0"
                            placeholder="НЭРЭЭР ХАЙХ">
                    </div>
                    <select id="search-attribute-group-name"
                        class="appearance-none block w-full bg-white border border-gray-300 py-2.5 px-4 pr-8 rounded-lg shadow-sm focus:outline-none focus:border-lime-500 text-sm">
                        <option value="" selected disabled>Атрибутын бүлгийн нэрээр хайх</option>
                    </select>
                    <div class="flex gap-2">
                        <div class="relative">
                            <div class="flex inset-y-0 left-0 items-center">
                                <button type="submit" id="search-cancel-layerTypes-settings"
                                    class="bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center">{{ trans('display.clear') }}</button>
                            </div>
                        </div>
                        <div class="relative">
                            <button type="submit" id="search-attribute_button"
                                class="bg-white hover:bg-lime-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center"
                                data-kt-menu-dismiss="true"
                                data-kt-layer-types-table-filter="filter">{{ trans('Хайх') }}</button>
                        </div>
                    </div>
                </div>
                <!-- Add this backdrop div -->
                <div class="kt_modal_backdrop hidden fixed inset-0 bg-black bg-opacity-50 z-40"></div>
                <div id="kt_modal_add_attribute_type" tabindex="-1" aria-hidden="true"
                    class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 w-full flex justify-center items-center h-full">
                    <div class="relative p-4 w-full max-w-md h-full md:h-auto">
                        <div class="relative bg-white rounded-xl shadow">
                            <button type="button" id="close-button-attribute"
                                class="absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center"
                                data-modal-toggle="kt_modal_add_attribute_type">
                                <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd"
                                        d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                        clip-rule="evenodd"></path>
                                </svg>
                                <span class="sr-only">Close modal</span>
                            </button>
                            <div class="p-0" id="fmodal">
                                <h3 class="mb-4 text-xl font-medium text-gray-900">{{ trans('display.general_add') }}
                                </h3>
                                <form class="space-y-6" action="#" id="kt_modal_add_layerType_form">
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
            <div class="d-flex justify-content-end ">
                <button onclick="addAttributet()"
                    class="bg-white hover:bg-lime-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center whitespace-nowrap"
                    type="button" data-modal-toggle="kt_modal_add_layer_type">
                    {{ trans('display.general_add') }}
                </button>
                <button id="layerTypes-add" class="hidden" type="button"
                    data-modal-toggle="kt_modal_add_attribute_type">
                </button>
            </div>
        </div>
        <div class="relative overflow-x-auto shadow-md rounded-lg">
            <table id="attribute_table" class="w-full text-sm text-center text-gray-500">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                    <tr>
                        <th scope="col" class="py-1 px-6">№</th>
                        <th scope="col" class="w-1/4 py-3 px-6">{{ trans('display.attribute_group_name') }}</th>
                        <th scope="col" class="w-1/4 py-3 px-6">{{ trans('display.general_code') }}</th>
                        <th scope="col" class="py-3 px-6">{{ trans('display.attribute_short_name') }}</th>
                        <th scope="col" class="py-3 px-6">{{ trans('display.attribute_name') }}</th>
                        <th scope="col" class="py-3 px-6">{{ trans('display.attribute_data_type') }}</th>
                        <th scope="col" class="py-3 px-6">{{ trans('display.attribute_description') }}</th>
                        <th scope="col" class="py-3 px-6">{{ trans('display.attribute_max_value') }}</th>
                        <th scope="col" class="py-3 px-6">{{ trans('display.attribute_min_value') }}</th>
                        <th scope="col" class="py-3 px-6">{{ trans('display.general_is_active') }}</th>
                        <th scope="col" class="py-3 px-6">{{ trans('display.action') }}</th>
                    </tr>
                </thead>

            </table>

        </div>
    </div>
    <div class="modal fade" id="kt_modal_edit_layer_types" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered mw-650px">
            <div class="modal-content">
                <div class="modal-body scroll-y mx-5 mx-xl-15 my-7" id="edit_modal_body" hidden>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.3/jquery.validate.min.js"></script>
<script src="/js/plugins/datatables/media/js/jquery.dataTables.min.js"></script>
<script src="/js/plugins/sweetalert/sweetalert2.all.min.js"></script>
<script>
    attributeDatatable = $("#attribute_table").DataTable({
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
            url: '/attribute/datalist',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            dataType: "JSON",
            type: 'POST',
            data: function(d) {
                d.search_attribute_name = $('#search-attribute').val();
                d.search_registr = $('#search-attribute-group-name').val();
            }
        },
        columns: [{
            data: null,
            render: function(data, type, row, meta) {
                return meta.row + meta.settings._iDisplayStart + 1;
            },
            width: "30px"
        }, {
            data: 'group_name',
            defaultContent: ''
        }, {
            data: 'code',
            defaultValue: ''
        }, {
            data: 'short_name',
            defaultValue: ''
        }, {
            data: 'name',
            defaultValue: ''
        }, {
            data: 'attr_type',
            defaultValue: ''
        }, {
            data: 'description',
            defaultValue: ''
        }, {
            data: 'max_value',
            defaultValue: ''
        }, {
            data: 'min_value',
            defaultValue: ''
        }, {
            data: 'is_active',
            render: function(data, type, row) {
                return type === 'display' ? (data ? 'Хүчинтэй' : 'Хүчингүй') : data;
            }
        }, {
            data: 'action',
            defaultValue: ''
        }],
        columnDefs: [{
            targets: [0, 10],
            orderable: false,
            searchable: false
        }, {
            targets: [0, 1],
            class: "text-center"
        }, {
            targets: [2, 3, 4, 5, 6, 7, 8, 9],
            orderable: false
        }],
        order: [
            [1, "asc"]
        ],
    });
    attributeDatatable.on('draw', function() {

    });
</script>
<script>
    $(document).ready(function() {
        $('#search-attribute').keypress(function(event) {
            if (event.which === 13) {
                console.log('Enter key pressed!');
                var searchQuery = $('#search-attribute').val().trim();
                console.log('Search query:', searchQuery);
                attributeDatatable.draw();
            }
        });
        $('#search-attribute_button').click(function() {
            console.log('Button clicked!');

            var searchQuery = $('#search-attribute').val().trim();
            console.log('Search query:', searchQuery);
            attributeDatatable.draw();
        });
    });
</script>
<script>
    $(document).ready(function() {
        $.ajax({
            url: '/get/name/byattribute',
            type: 'GET',
            success: function(data) {
                //console.log("Data received:", data);
                var selectElement = document.getElementById('search-attribute-group-name');
                selectElement.innerHTML = '';
                var defaultOption = document.createElement('option');
                defaultOption.value = '';
                defaultOption.text = 'Атрибутын бүлгийн нэрээр хайх';
                defaultOption.disabled = true;
                defaultOption.selected = true;
                selectElement.appendChild(defaultOption);
                for (var i = 0; i < data.length; i++) {
                    var option = document.createElement('option');
                    option.value = data[i].group_name;
                    option.text = data[i].group_name;
                    selectElement.appendChild(option);
                }
            },
            error: function(xhr, status, error) {
                console.error("Error fetching data:", error);
            }
        });
        $('#search-attribute-group-name').on('change', function() {
            filterTable();
        });
        filterTable();
    });

    function filterTable() {
        var selectedValue = $('#search-attribute-group-name').val();
    }
</script>
<script>
    var hostUrl = "js/";
</script>
<script>
    var csrfToken = "{{ csrf_token() }}";
</script>

<script>
    var backdrop = $('.kt_modal_backdrop');
    var modal = $('#kt_modal_add_attribute_type');

    $(document).on('click', '#close-button-attribute', function() {
        toggleModal(false, modal, backdrop);
    });

    function addAttributet() {
        toggleModal(true, modal, backdrop);
        $('#fmodal').html('');
        $.get('settings/attribute/create', function(data) {
            $('#fmodal').html(data);

            jQuery.extend(jQuery.validator.messages, {
                required: "Заавал бөглөх шаардлагатай.",
                number: "Зөв тоо оруулна уу.",
                digits: "Please enter only digits.",
            });

            $('#kt_modal_add_attribute_form').validate({
                messages: {
                    attribute_group_type: {
                        required: "Аттрибутын бүлэг сонгоно уу."
                    },
                    attribute_short_name: {
                        required: "Аттрибутын богино нэр давхацсан байна."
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
                    var formData = new FormData(form);
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': csrfToken
                        },
                        url: '/settings/attribute/save',
                        type: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        beforeSend: function() {

                        },
                        success: function(response) {
                            $('#kt_modal_add_attribute_type').find(
                                "#close-button-attribute").trigger('click');
                            if (response) {
                                successSaveMessage();
                                layerTypeDatatable.draw();
                                toggleModal(false, modal, backdrop);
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
                },
                errorPlacement: function(error, element) {
                    error.insertAfter(element);
                }
            });

            const elementAdd = document.getElementById('kt_modal_add_attribute_type');

            const cancelButtonAdd = elementAdd.querySelector('[data-kt--type-add-modal-action="cancel"]');
            cancelButtonAdd.addEventListener('click', e => {
                e.preventDefault();
                $('#kt_modal_add_attribute_type').find("#close-button-attribute").trigger('click');
            });
        });
    }

    // edit function
    var elementEdit = document.getElementById('kt_modal_add_attribute_type');

    $(document).ready(function() {
        $('.layer_edit').on('click', function() {
            const $row = $(this).closest('tr');
            const r_id = $row.data('row-id');
            editAttribute(r_id);
        });
    });

    function editAttributes(id) {
        toggleModal(true, modal, backdrop);
        $("#layerTypes-add").trigger('click');
        $('#fmodal').html('');
        $.get('/attribute/' + id + '/edit', function(data) {

            $('#fmodal').html(data);

            var cancelButtonLayerTypeEdit = elementEdit.querySelector(
                '[data-kt--type-edit-modal-action="cancel"]');
            cancelButtonLayerTypeEdit.addEventListener('click', e => {
                e.preventDefault();
                $('#kt_modal_edit_attribute_form').find("#close-button-attribute").trigger('click');
            });

        }).fail(function(xhr) {
            if (xhr.status === 404) {
                alert('Layer type not found');
            } else {
                errorMessage();
                $('#kt_modal_edit_attribute_form').find("#close-button-attribute").trigger('click');
            }
        });
    }

    $(document).ready(function() {
        $('.layer_delete').on('click', function() {
            const $row = $(this).closest('tr');
            const r_id = $row.data('row-id');
            deleteAttributes(r_id);
        });
    });

    function deleteAttributes(id) {
        confirmDeletionMessage().then(function(result) {
            if (result.value) {
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: '/attribute/' + id,
                    type: 'DELETE',
                    beforeSend: function() {},
                    success: function(response) {
                        if (response) {
                            successDeleteMessage();
                            attributeDatatable.draw();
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
    };
</script>

<script>
    // tsewerleh towch darah vyd hailtuudiig tsewerleneeee
    $('#search-cancel-layerTypes-settings').on('click', function() {
        $('#search-attribute').val('');
        $('#search-attribute-group-name').val('');
        $('#search_type').val('');
        $("#search-attribute_button").trigger('click');
    })
</script>

</html>
