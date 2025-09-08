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
                <div class="flex" data-kt-codelist-type-table-filter="form">
                    <div class="flex flex-row xl:flex-col gap-2 justify-between xl:items-center pb-4">

                        <div class="relative">
                            <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none w-full xl:w-auto">
                                <svg class="w-5 h-5 text-gray-500" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <input type="text" id="codelist_name" class="placeholder-text-medium block pr-2 py-2.5 pl-10 w-full text-sm rounded-lg shadow border-0 focus:ring-0" placeholder="Хайлтын утга оруулах">
                        </div>

                        <div class="flex gap-2">
                            <div class="relative">
                                <div class="flex inset-y-0 left-0 items-center">
                                    <button type="submit" id="search-cancel-codelist" class="bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center">{{ trans('display.clear') }}</button>
                                </div>
                            </div>
                            <div class="relative">
                                <button type="submit" id="search-button-codelist" class="bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center" data-kt-codelist-dismiss="true" data-kt-codelist-type-table-filter="filter">{{ trans('Хайх') }}</button>
                            </div>
                        </div>
                    </div>
                    <div class="kt_modal_backdrop hidden fixed inset-0 bg-black bg-opacity-50 z-40"></div>
                    <div id="kt_modal_add_codelist" tabindex="-1" aria-hidden="true" class="overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 w-full justify-center items-center flex hidden h-full">
                        <div class="relative p-4 w-full max-w-md h-full md:h-auto">
                            <div class="relative bg-white rounded-xl shadow">
                                <button id="close" type="button" class="absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center" data-modal-toggle="kt_modal_add_codelist">
                                    <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                    </svg>
                                    <span class="sr-only">Close modal</span>
                                </button>
                                <div class="p-0" id="fmodal">
                                    <h3 class="mb-4 text-xl font-medium text-gray-900"></h3>
                                    <form class="space-y-6" action="#" id="kt_modal_add_codelist_form">

                                        <button type="submit" class="w-[49%] text-white bg-lime-900 hover:bg-lime-800 focus:ring-4 focus:outline-none focus:ring-lime-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">{{ trans('display.submit') }}</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="d-flex justify-content-end " data-kt-codelist-table-toolbar="base">
                    <button onclick="addCodelist()" class="bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center whitespace-nowrap" type="button" data-modal-toggle="kt_modal_add_codelist">
                        + {{ trans('display.general_add') }}
                    </button>
                    <button id="codelist-add" class="hidden" type="button" data-modal-toggle="kt_modal_add_codelist">
                    </button>
                </div>
            </div>
            <div class="relative overflow-x-auto shadow-md rounded-lg">
                <table class="w-full text-sm text-center text-gray-500 bt-1" id="kt_table_codelist">
                    <thead class="text-xs text-gray-700  bg-gray-50">
                        <tr>
                            <th scope="col" class="py-1 px-6"></th>
                            <th scope="col" class="py-1 px-6">{{ trans('display.general_code') }}</th>
                            <th scope="col" class="py-3 px-6">{{ trans('display.general_name') }}</th>
                            <th scope="col" class="py-3 px-6">{{ trans('display.general_foreign_name') }}</th>
                            <th scope="col" class="py-3 px-6">{{ trans('display.description') }}</th>
                            <th scope="col" class="py-1 px-6">{{ trans('display.table_sorted_from') }}</th>
                            <th scope="col" class="py-3 px-6">{{ trans('display.validity') }}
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
    var codelistDatatable;

    codelistDatatable = $("#kt_table_codelist").DataTable({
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
            url: '/codelist/datalist',
            dataType: "JSON",
            type: 'POST',
            data: function(d) {
                d.codelist_search = $('#codelist_name').val()
            },
        },
        columns: [{
                data: 'hasChildren',
                className: 'details-control text-start',
                render: function(data, type, row, meta) {
                    if (data) {
                        return '<button class="toggle-btn pl-2" data-id="' + row.id +
                            '" data-child-shown="false" data-toggle="layer"><img src="/images/arrow-right.png" class="w-2.5 h-2.5" alt=""></button>';
                    } else {
                        return '<span class="spacer"></span>';
                    }
                },
                width: "30px",
                sortable: false
            },
            {
                data: 'code',
                defaultValue: ''
            }, {
                data: 'name',
                defaultValue: ''
            }, {
                data: 'name_en',
                defaultValue: ''
            }, {
                data: 'description',
                defaultValue: ''
            }, {
                data: 'order_no',
                defaultValue: ''
            }, {
                data: 'is_active',
                defaultValue: ''
            }, {
                data: 'action',
                width: "150px"
            }
        ],
        createdRow: function(row, data, dataIndex) {
            $(row).attr('data-row-id', data.id);
        },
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
        dom: '<"pull-left"B><"pull-right"l><"clear">tip',
    });
    codelistDatatable.on('draw', function() {

    });


    $('#kt_table_codelist').on('click', '.toggle-btn', function() {
        var $button = $(this);
        var $parentRow = $button.closest('tr');
        var pid = $button.data('id');
        var isExpanded = $parentRow.hasClass('expanded');

        var $childRow = $parentRow.hasClass('child-row');
        var $childRows = getDescendantRows($parentRow);

        if (isExpanded) {
            hideDescendantRows($childRows);
            $parentRow.removeClass('expanded');
            $button.html('<img src="/images/arrow-right.png" class="w-2.5 h-2.5" alt="">');
        } else {
            if (!$parentRow.next().hasClass('child-row-${pid}')) {
                console.log("pid", pid);

                format(pid).then(function(formattedRows) {
                    $(formattedRows).insertAfter($parentRow).show();
                    $parentRow.addClass('expanded');
                    $button.html('<img src="/images/arrow-down.png" class="w-2.5 h-2.5" alt="">');
                });
            } else {
                $parentRow.nextUntil(':not(.child-row)').show();
            }
            $parentRow.addClass('expanded');
            $button.html('<img src="/images/arrow-down.png" class="w-2.5 h-2.5" alt="">');
        }
    });

    function hideDescendantRows($childRows) {
        $childRows.hide();
        $childRows.each(function() {
            $(this).removeClass('expanded');
            $(this).find('.toggle-btn').html(
                '<img src="/images/arrow-right.png" class="w-2.5 h-2.5" alt="">');
            hideDescendantRows(getDescendantRows($(this)));
        });
    }

    function getDescendantRows($parentRow) {
        var parentId = $parentRow.data('row-id');
        return $(`tr[data-parent-id="${parentId}"]`);
    }

    function format(id) {
        return new Promise(function(resolve, reject) {
            $.ajax({
                url: '/codelist/data/' + id,
                type: 'GET',
                success: function(response) {
                    resolve(createRows(response, id));
                },
                error: function(error) {
                    reject(error);
                }
            });
        });
    }

    function createRows(data, parentId) {
        var html = '';
        data.forEach(function(item) {
            html += '<tr class="child-row" data-row-id="' + item.id + '" data-parent-id="' + parentId + '">';
            if (item.hasChildren) {
                html += '<td class="details-control w-[30px]"><button class="toggle-btn pl-4" data-id="' + item
                    .id +
                    '" data-child-shown="false" data-toggle="layer"><img src="/images/arrow-right.png" class="w-2.5 h-2.5" alt=""></button></td>';
            } else {
                html += '<td class="details-control w-[30px]"><span class="spacer"></span></td>';
            }

            html += '<td>' + (item.code ? item.code : '') + '</td>';
            html += '<td class="text-left">' + (item.name ? item.name : '') + '</td>';
            html += '<td class="text-left">' + (item.name_en ? item.name_en : '') + '</td>';
            html += '<td class="text-left">' + (item.description ? item.description : '') + '</td>';
            html += '<td>' + (item.orden_no ? item.order_no : '') + '</td>';
            html += '<td>' + (item.is_active ? '<div class="w-20 rounded-lg bg-lime-300 py-1 px-2">Тийм</div>' :
                '<div class="w-20 rounded-lg bg-emerald-300 py-1 px-2">Үгүй</div>') + '</td>';
            html += '<td>' + '<a href="#" onclick="editCodelist(' + item.id +
                ')" class="btn btn-icon btn-sm">';
            html +=
                '<svg class="w-4 h-4 text-green-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17v1a.97.97 0 0 1-.933 1H1.933A.97.97 0 0 1 1 18V5.828a2 2 0 0 1 .586-1.414l2.828-2.828A2 2 0 0 1 5.828 1h8.239A.97.97 0 0 1 15 2M6 1v4a1 1 0 0 1-1 1H1m13.14.772 2.745 2.746M18.1 5.612a2.086 2.086 0 0 1 0 2.953l-6.65 6.646-3.693.739.739-3.692 6.646-6.646a2.087 2.087 0 0 1 2.958 0Z"/></svg>';
            html += '</a> <a href="#" onclick="deletelayerType(' + item.id + ')" class="btn btn-icon btn-sm">';

            html +=
                '<svg class="w-4 h-4 text-red-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 20"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M1 5h16M7 8v8m4-8v8M7 1h4a1 1 0 0 1 1 1v3H6V2a1 1 0 0 1 1-1ZM3 5h12v13a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V5Z"/></svg></a>' +
                '</td>';
            html += '</tr>';
        });
        return html;
    }
</script>
<script>
    var csrfToken = "{{ csrf_token() }}";
</script>

<script>
    var element = document.getElementById('kt_modal_add_codelist');
    var form = element.querySelector('#kt_modal_add_codelist_form');

    var filterForm = document.querySelector('[data-kt-codelist-type-table-filter="form"]');
    var filterButton = filterForm.querySelector('[data-kt-codelist-type-table-filter="filter"]');
    var selectOptions = filterForm.querySelectorAll('select');
    filterButton.addEventListener('click', function() {
        var filterString = '';
        selectOptions.forEach((item, index) => {
            if (item.value && item.value !== '') {
                if (index !== null) {
                    filterString += ' ';
                }
                filterString += item.value;
            }
        });
        codelistDatatable.draw();
    });

    var backdrop = $('.kt_modal_backdrop');
    var modal = $('#kt_modal_add_codelist');

    $(document).on('click', '#close', function() {
        toggleModal(false, modal, backdrop);
    });

    function addCodelist() {
        toggleModal(true, modal, backdrop);
        $('#fmodal').html('');
        $.get('/codelist/create', function(data) {
            $('#fmodal').html(data);
            jQuery.extend(jQuery.validator.messages, {
                required: "Заавал бөглөх шаардлагатай.",
                number: "Зөв тоо оруулна уу.",
                digits: "Please enter only digits.",
            });
            $('#kt_modal_add_codelist_form').validate({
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
                    var formData = $(form).serialize();
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': csrfToken
                        },
                        url: '/codelist',
                        type: 'POST',
                        data: formData,
                        success: function(response) {
                            $('#kt_modal_add_codelist').find("#close").trigger('click');
                            successSaveMessage();
                            codelistDatatable.draw();
                        },
                        error: function(xhr, textStatus, error) {
                            console.log(xhr.statusText);
                            console.log(textStatus);
                            console.log(error);
                        }
                    }).done(function(data) {});
                }
            });
            var elementEdit = document.getElementById('kt_modal_add_codelist_form');
            const cancelButtonEdit = elementEdit.querySelector(
                '[data-kt-codelist-add-modal-action="cancel"]');
            cancelButtonEdit.addEventListener('click', e => {
                $("#close").trigger('click');
            });
        });
    }

    $(document).ready(function() {
        $('#codelist_name').keypress(function(event) {
            if (event.which === 13) {
                var searchQuery = $('#codelist_name').val().trim();
                codelistDatatable.draw();
            }
        });
        $('#search-button-codelist').click(function() {
            var searchQuery = $('#codelist_name').val().trim();
            codelistDatatable.draw();
        });
    });

    // edit function
    var cancelButtonEdit1;

    function editCodelist(id) {
        $("#codelist-add").trigger('click');
        toggleModal(true, modal, backdrop);
        $('#fmodal').html('');
        $.get('/codelist/' + id + '/edit', function(data) {

            $('#fmodal').html(data);
            $('#kt_modal_edit_codelist_type_form').validate({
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
                        url: '/codelist/' + id,
                        type: 'PUT',
                        data: $(form).serialize(),
                        beforeSend: function() {

                        },
                        success: function(response) {
                            $('#kt_modal_add_codelist').find("#close").trigger('click');
                            successEditMessage();
                            codelistDatatable.draw();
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
            var elementEdit = document.getElementById('kt_modal_edit_codelist_type_form');

            cancelButtonEdit1 = elementEdit.querySelector('[data-kt-codelist-edit-modal-action="cancel"]');
            cancelButtonEdit1.addEventListener('click', e => {
                $("#close").trigger('click');
            });
        }).fail(function(xhr) {
            if (xhr.status === 404) {
                alert('Legal entity not found');
            } else {
                errorMessage();
                $("#close").trigger('click');
            }
        });
    }

    function deletecodelist(id) {
        confirmDeletionMessage().then(function(result) {
            if (result.value) {
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    },
                    url: '/codelist/' + id,
                    type: 'DELETE',
                    beforeSend: function() {},
                    success: function(response) {
                        if (response) {
                            successDeleteMessage();
                                codelistDatatable.draw();
                        } else {
                            errorDeleteMessage();
                        }
                        codelistDatatable.draw();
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
                cancelDeleteMessage();
            }

        });
    }
</script>
<script>
    // tsewerleh towch darah vyd hailtuudiig tsewerleneeee
    $('#search-cancel-codelist').on('click', function() {
        $('#codelist_name').val('');
        $('#codelist_name_en').val('');
        $('#codelist_general_code').val('');

        $("#search-button-codelist").trigger('click');
    })
</script>

</html>