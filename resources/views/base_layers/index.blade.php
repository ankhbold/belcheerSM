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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.3/jquery.validate.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/1.8.1/flowbite.min.css" rel="stylesheet" />
</head>

<body class="">
    <div class="">
        <div class="relative h-full overflow-auto">
            <div data-kt-api-type-table-filter="form">
                <div class="flex flex-row xl:flex-col gap-2 justify-between">
                    <div class="flex">
                        <div id="kt_modal_add_api" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 w-full h-full flex justify-center items-center">
                            <div class="relative p-4 w-full max-w-md h-full md:h-auto">
                                <div class="relative bg-white rounded-xl shadow">
                                    <button id="close" type="button" class="absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center" data-modal-toggle="kt_modal_add_api">
                                        <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                        </svg>
                                        <span class="sr-only">Close modal</span>
                                    </button>
                                    <div class="p-0" id="fmodal">
                                        <h3 class="mb-4 text-xl font-medium text-gray-900"></h3>
                                        <form class="space-y-6" action="#" id="kt_modal_add_api_form">
                                            <button type="submit" class="w-[49%] text-black bg-slate-200 hover:bg-slate-300 focus:ring-4 focus:outline-none focus:ring-lime-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">{{trans('display.cancel')}}</button>
                                            <button type="submit" class="w-[49%] text-white bg-lime-900 hover:bg-lime-800 focus:ring-4 focus:outline-none focus:ring-lime-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">{{trans('display.submit')}}</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="flex flex-row xl:flex-col gap-2 justify-between">
                    <!-- Add this backdrop div -->
                    <div class="kt_modal_backdrop hidden fixed inset-0 bg-black bg-opacity-50 z-40"></div>
                    <div id="kt_modal_excel" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 w-full flex justify-center items-center">
                        <div class="relative p-4 w-full max-w-md h-full md:h-auto">
                            <div class="relative bg-white rounded-xl shadow">
                                <button id="close" type="button" class="absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center" data-modal-toggle="kt_modal_excel">
                                    <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                    </svg>
                                    <span class="sr-only">Close modal</span>
                                </button>
                                <div class="p-0" id="fmodal">
                                    <h3 class="mb-4 text-xl font-medium text-gray-900"></h3>
                                    <form class="space-y-6" action="#" id="kt_modal_excel_form">
                                        <button type="submit" class="w-[49%] text-black bg-slate-200 hover:bg-slate-300 focus:ring-4 focus:outline-none focus:ring-lime-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">{{trans('display.cancel')}}</button>
                                        <button type="submit" class="w-[49%] text-white bg-lime-900 hover:bg-lime-800 focus:ring-4 focus:outline-none focus:ring-lime-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">{{trans('display.submit')}}</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="flex justify-between pb-4">
                    <div class="flex flex-row gap-2" data-kt-api-table-toolbar="base">
                        <div class="flex flex-row gap-2">
                            <div class="fv-row">
                                <select id="searchCol2" placeholder="{{ trans('display.filter_by_layer_classify_type') }}" class="w-60 bg-white border-0 shadow shadow text-gray-900 text-sm mb-1 rounded-lg focus:ring-lime-500 focus:border-lime-500 block p-2.5">
                                    <option value="">{{ trans('display.select_layer_type') }}</option>
                                </select>
                            </div>
                            <div class="fv-row">
                                <select id="searchCol1" class="w-60 bg-white border-0 shadow shadow text-gray-900 text-sm mb-1 rounded-lg focus:ring-lime-500 focus:border-lime-500 block p-2.5">
                                    <option value="" selected>{{ trans('display.select_layer_classify') }}</option>
                                </select>
                            </div>
                        </div>
                        <div class="fv-row w-auto">
                            <div class="flex gap-2">
                                <label class="block mb-1 text-sm font-normal text-white"></label>
                                <div class="relative">
                                    <div class="flex inset-y-0 left-0 items-center">
                                        <button type="submit" id="search-cancel-api" class="bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center">{{ trans('display.clear') }}</button>
                                    </div>
                                </div>
                                <div class="relative">
                                    <button type="submit" id="search-button-api" class="bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center" data-kt-menu-dismiss="true" data-kt-api-type-table-filter="filter">{{ trans('display.search') }}</button>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="flex flex-row gap-2">
                        <div class="d-flex justify-content-end" data-kt-api-table-toolbar="base">
                            <button onclick="addApi()" class="bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center whitespace-nowrap" type="button" data-modal-toggle="kt_modal_add_api">
                                {{ trans('display.general_add') }}
                            </button>
                            <button id="api1-add" class="hidden" type="button" data-modal-toggle="kt_modal_add_api">
                            </button>
                        </div>
                        <div class="d-flex justify-content-end">
                            <button onclick="importExcel()" class="bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center whitespace-nowrap" type="button" data-modal-toggle="kt_modal_add_api">
                                Аттрибут оруулах
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="relative overflow-x-auto shadow-md rounded-lg">
                <table class="w-full text-sm text-center text-gray-500 bt-1" id="kt_table_base_layers">
                    <thead class="text-xs text-gray-700  bg-gray-50">
                        <tr>
                            <th scope="col" class="py-1 px-6">{{trans('display.general_no')}}</th>
                            <th scope="col" class="py-3 px-6">{{trans('display.layer_classify_name')}}</th>
                            <th scope="col" class="py-3 px-6 flex flex-col">{{trans('display.layer_type')}}</th>
                            <th scope="col" class="py-3 px-6">{{trans('display.general_code')}}</th>
                            <th scope="col" class="py-3 px-6">{{trans('display.general_name')}}</th>
                            <th scope="col" class="py-3 px-6">{{trans('display.area_m2')}}</th>
                            <th scope="col" class="py-3 px-6">{{trans('display.general_description')}}</th>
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
    var baseLayersDatatable;

    baseLayersDatatable = $("#kt_table_base_layers").DataTable({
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
            "aria": {}
        },
        ajax: {
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            url: '/base_layer/datalist',
            dataType: "JSON",
            type: 'POST',
            data: function(d) {
                d.api_search = $('#api_username').val();
                d.columns[2].search.value = $('#searchCol2').val() ? $('#searchCol2').val() : "";
                d.columns[1].search.value = $('#searchCol1').val() ? $('#searchCol1').val() : "";
            },
        },
        columns: [{
                data: null,
                render: function(data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                },
                width: "30px"
            }, {
                data: 'layer_code_classify_id',
                defaultValue: ''
            }, {
                data: 'layer_type_id',
                defaultValue: ''
            },
            {
                data: 'code',
                defaultValue: ''
            },
            {
                data: 'name',
                defaultValue: ''
            },
            {
                data: 'area_m2',
                defaultValue: ''
            },
            {
                data: 'description',
                defaultValue: ''
            },
            {
                data: 'action',
                width: "100px"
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
            targets: [5],
            render: $.fn.dataTable.render.number(',', '', 0, '', 'м²')
        }, {
            class: "text-left",
            targets: [6]
        }, {
            class: "text-left",
            targets: [7]
        }],
        order: [
            [1, "asc"]
        ],
        initComplete: function() {
            this.api()
                .columns(2)
                .every(function() {
                    let column = this;

                    var select = $('#searchCol2');
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': csrfToken
                        },
                        url: '/base_layer/layer_types',
                        type: 'POST',
                        success: function(data) {
                            if (data.length !== 0) {
                                data.forEach(el => {
                                    var opt = document.createElement('option');
                                    opt.value = el.layer_type_id;
                                    opt.innerHTML = el.name;
                                    select.append(opt);
                                });

                            }
                        },
                    });
                });
            this.api()
                .columns(1)
                .every(function() {
                    let column = this;

                    // Create select element
                    var select = $('#searchCol1');

                    // Add list of options
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': csrfToken
                        },
                        url: '/base_layer/layer_code_classify',
                        type: 'POST',
                        success: function(data) {
                            if (data.length !== 0) {
                                data.forEach(el => {
                                    var opt = document.createElement('option');
                                    opt.value = el.layer_code_classify_id;
                                    opt.innerHTML = el.name;
                                    select.append(opt);
                                });

                            }
                        },
                        data: {
                            layer_type_id: $('#searchCol2').val() ? $('#searchCol2').val() : ""
                        },
                    });
                });
        }
    });
    baseLayersDatatable.on('draw', function() {

    });
</script>
<script>
    var csrfToken = "{{ csrf_token() }}";
</script>

<script>
    var element = document.getElementById('kt_modal_add_api');
    var form = element.querySelector('#kt_modal_add_api_form');
    var filterForm = document.querySelector('[data-kt-api-type-table-filter="form"]');
    var filterButton = filterForm.querySelector('[data-kt-api-type-table-filter="filter"]');
    var selectOptions = filterForm.querySelectorAll('select');


    $('#searchCol1, #searchCol2').on('keypress', function(e) {
        if (e.which == 13) {
            baseLayersDatatable.draw();
        }
    });
    $('#searchCol2').on('change', function() {

        $('#searchCol1 option').each(function() {
            if ($(this).val() !== '') {
                $(this).remove();
            }
        });
        // baseLayersDatatable.draw();
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            url: '/base_layer/layer_code_classify',
            type: 'POST',
            success: function(data) {
                if (data.length !== 0) {
                    data.forEach(el => {
                        var opt = document.createElement('option');
                        opt.value = el.layer_code_classify_id;
                        opt.innerHTML = el.name;
                        $('#searchCol1').append(opt);
                    });

                }
            },
            data: {
                layer_type_id: $('#searchCol2').val() ? $('#searchCol2').val() : ""
            },
        });
    });

    filterButton.addEventListener('click', function() {
        var filterString = '';
        // Get filter values
        selectOptions.forEach((item, index) => {
            if (item.value && item.value !== '') {
                if (index !== 0) {
                    filterString += ' ';
                }
                // Build filter value options
                filterString += item.value;
            }
        });
        baseLayersDatatable.draw();
    });

    //modal toggle
    var backdrop = $('.kt_modal_backdrop');
    var modal = $('#kt_modal_add_api');

    $(document).on('click', '#close', function() {
        toggleModal(false, modal, backdrop);
    });

    // edit function
    var elementEdit = document.getElementById('kt_modal_add_api');

    function addApi() {
        toggleModal(true, modal, backdrop);
        $('#fmodal').html('');

        $.get('/base_layer/create', function(data) {
            $('#fmodal').html(data);

            const cancelButtonEdit = document.querySelector('[data-kt-base-layers-add-modal-action="cancel"]');
            cancelButtonEdit.addEventListener('click', function(e) {
                e.preventDefault();
                $('#kt_modal_add_api').find("#close").trigger('click');
            });

            $('#kt_modal_add_api_form').validate({
                messages: {
                    shape_validation: {
                        required: ".shp .shx .dbf өргөтгөлтэй адилхан нэртэй файл оруулна уу!"
                    },
                    layer_type: {
                        required: "Давхаргын ангилал сонгоно уу."
                    },
                    classify: {
                        required: "Бүсчлэлийн нэр сонгоно уу."
                    },
                },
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
                    var formData = new FormData();
                    var fileInput = document.getElementById('shapes');
                    var files = fileInput.files;
                    var layer_type_select = $('#layer_type');
                    var classify_select = $('#classify');
                    formData.append("layer_type", layer_type_select.val());
                    formData.append("classify", classify_select.val());
                    formData.append("name", $("#name").val());
                    Object.keys(files).forEach(key => {
                        var fileExtension = files[key].name.split(".").pop();
                        if (fileExtension === "shp" || fileExtension === "shx" || fileExtension === "dbf") {
                            formData.append(files[key].name.split(".").pop() + "_file", files[key]);
                        }
                    });
                    if (formData.has("shp_file") && formData.has("shx_file") && formData.has("dbf_file")) {
                        $.ajax({
                            headers: {
                                'X-CSRF-TOKEN': csrfToken
                            },
                            url: '/shape_reader',
                            type: "POST",
                            data: formData,
                            contentType: false,
                            processData: false,

                            success: function(response) {
                                $('#kt_modal_add_api').find("#close").trigger('click');
                                successSaveMessage();
                            },
                            error: function(xhr, textStatus, error) {
                                console.log(xhr.statusText);
                                console.log(textStatus);
                                console.log(error);
                            },
                            async: false,
                        }).done(function(data) {});
                    }
                },
                errorPlacement: function(error, element) {
                    error.insertAfter(element);
                }
            });

        });
    }

    function importExcel() {
        toggleModal(true, modal, backdrop);
        $('#fmodal').html('');

        $.get('/import-excel', function(data) {
            $('#fmodal').html(data);

            const cancelButtonEdit = document.querySelector('[data-kt-base-layers-excel-modal-action="cancel"]');
            cancelButtonEdit.addEventListener('click', function(e) {
                e.preventDefault();
                $('#kt_modal_excel').find("#close").trigger('click');
            });

            $('#kt_modal_excel_form').validate({
                messages: {
                    file: {
                        required: ".shp .shx .dbf өргөтгөлтэй адилхан нэртэй файл оруулна уу!"
                    }
                },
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
                    var formData = new FormData();
                    var fileInput = document.getElementById('file');
                    var files = fileInput.files;
                    formData.append("file", files[0]);
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': csrfToken
                        },
                        url: '/import-excel',
                        type: "POST",
                        data: formData,
                        contentType: false,
                        processData: false,
                        success: function(response) {
                            if (response) {
                                $('#kt_modal_add_api').find("#close").trigger('click');
                                successSaveMessage();
                            }
                        },
                        error: function(xhr, textStatus, error) {
                            console.log(xhr.statusText);
                            console.log(textStatus);
                            console.log(error);
                        },
                        async: false,
                    }).done(function(data) {});
                },
                errorPlacement: function(error, element) {
                    error.insertAfter(element);
                }
            });

        });
    }

    function formatDetailRow(data) {
        let pivotedData = data;
        let detailHtml = '<table class="w-full text-sm text-left rtl:text-right text-gray-500">';
        detailHtml +=
            '<tr style="background-color: #f9fafb;" class="text-xs text-gray-700 uppercase bg-gray-50"><th>No.</th><th>Аттрибутын бүлэг</th><th>Аттрибут нэр</th><th>Богино нэр</th><th>Өгөгдөл</th><th>Төрөл</th></tr>';

        if (pivotedData.length === 0) {
            detailHtml += `<tr><td colspan="8" class="text-center px-6 py-4">Мэдээлэл байхгүй байна.</td></tr>`;
        } else {
            let rowNumber = 1;
            pivotedData.forEach(row => {

                detailHtml += `<tr style="border-bottom: 1px solid #e5e7eb;">
                    <td class="px-6 py-4">${rowNumber}</td>
                    <td class="px-6 py-4">${row.group_name || ""}</td>
                    <td class="px-6 py-4">${row.name}</td>
                    <td class="px-6 py-4">${row.short_name || 0}</td>
                    <td class="px-6 py-4">${row.attr_value || 0}</td>
                    <td class="px-6 py-4">${row.data_type || 0}</td>
                </tr>`;
                rowNumber++;
            });
        }

        detailHtml += '</table>';
        return detailHtml;
    }

    function showAttributeList(event) {
        var id = $(event.currentTarget).data('id');
        var tr = $(event.currentTarget).closest('tr');
        var row = baseLayersDatatable.row(tr);

        if (row.child.isShown()) {
            row.child.hide();
            tr.removeClass('shown');
        } else {
            $.ajax({
                url: '/layer_attribute_value/by_geom/' + id,
                type: 'GET',
                success: function(response) {
                    var detailHtml = formatDetailRow(response);
                    row.child(detailHtml).show();
                    tr.addClass('shown');
                },
                error: function(xhr, status, error) {
                    console.error("Error occurred:", error);
                }
            });
        }
    }
</script>

</html>