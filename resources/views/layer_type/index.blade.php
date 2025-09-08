<div class="h-full">
    @php $currentLevel = 0; @endphp
    <div class="relative h-full overflow-auto">
        <div class="flex flex-row gap-2 justify-between">
            <div class="flex" data-kt-layer-types-table-filter="form">
                <div class="flex flex-row gap-2 justify-between xl:items-center pb-4">
                    <div class="relative">
                        <div
                            class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none w-full xl:w-auto">
                            <svg class="w-4 h-4 text-gray-500" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20"
                                xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd"
                                    d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                                    clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <input type="text" id="layer_type_name_search"
                            class="placeholder-text-medium block pr-2 py-2.5 pl-10 w-full text-sm rounded-lg shadow border-0 focus:ring-0"
                            placeholder="Давхаргын нэрээр хайх">
                    </div>
                    <div class="flex gap-2">
                        <div class="relative">
                            <div class="flex inset-y-0 left-0 items-center">
                                <button type="submit" id="search_cancel_layer_type"
                                    class="bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center">{{ trans('display.clear') }}</button>
                            </div>
                        </div>
                        <div class="relative">
                            <button type="submit" id="search_layer_type"
                                class="bg-white hover:bg-lime-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center"
                                data-kt-menu-dismiss="true"
                                data-kt-layer-types-table-filter="filter">{{ trans('Хайх') }}</button>
                        </div>
                    </div>
                </div>
                <!-- Add this backdrop div -->
                <div class="kt_modal_backdrop hidden fixed inset-0 bg-black bg-opacity-50 z-40"></div>
                <div id="kt_modal_add_layer_type" tabindex="-1" aria-hidden="true"
                    class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 w-full flex justify-center items-center h-full">
                    <div class="relative p-4 w-full max-w-md h-full md:h-auto">
                        <div class="relative bg-white rounded-xl shadow">
                            <button id="close-button-layer" type="button"
                                class="absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center"
                                data-modal-toggle="kt_modal_add_layer_type">
                                <svg aria-hidden="true" class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd"
                                        d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                        clip-rule="evenodd"></path>
                                </svg>
                                <span class="sr-only">Close modal</span>
                            </button>
                            <div class="p-0" id="fmodal">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="d-flex justify-content-end ">
                <button onclick="addLayerType()"
                    class="bg-white hover:bg-lime-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center whitespace-nowrap"
                    type="button" data-modal-toggle="kt_modal_add_layer_type">
                    {{ trans('display.general_add') }}
                </button>
                <button id="layerTypes-add" class="hidden" type="button" data-modal-toggle="kt_modal_add_layer_type">
                </button>
            </div>
        </div>
        <div class="relative overflow-x-auto shadow-md rounded-lg">
            <table id="layer_type_table" class="w-full text-sm text-center text-gray-500">
                <thead class="text-xs text-gray-700 bg-gray-50">
                    <tr>
                        <th scope="col" class="py-1 px-6"></th>
                        <th scope="col" class="py-1 px-6"></th>
                        <th scope="col" class="w-1/4 py-3 px-6">{{ trans('display.general_name') }}</th>
                        <th scope="col" class="py-3 px-6">{{ trans('display.image') }}</th>
                        {{-- <th scope="col" class="py-3 px-6">{{ trans('display.fill_color') }}</th> --}}
                        {{-- <th scope="col" class="py-3 px-6">{{ trans('display.opacity') }}</th> --}}
                        {{-- <th scope="col" class="py-3 px-6">{{ trans('display.boundary_color') }}</th> --}}
                        {{-- <th scope="col" class="py-3 px-6">{{ trans('display.boundary_width') }}</th> --}}
                        <th scope="col" class="py-3 px-6">{{ trans('display.general_is_active') }}</th>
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
<script src="/js/plugins/datatables/media/js/jquery.dataTables.min.js"></script>

<script>
    var csrfToken = "{{ csrf_token() }}";
</script>

<script>
    var layerTypeDatatable;
    layerTypeDatatable = $('#layer_type_table').DataTable({
        ordering: true,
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
            }
        },
        ajax: {
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            url: '/layer_type/datalist',
            dataType: "JSON",
            type: 'POST',
            data: function(d) {
                d.layer_type_name = $('#layer_type_name_search').val();
            },
        },
        columns: [{
                data: 'order_no',
                width: "30px",
                orderable: true,
                visible: false,
                searchable: false
            }, {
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
            }, {
                data: 'name',
                defaultValue: '',

            }, {
                data: 'image64',
                render: function(data, type, row) {
                    if (type === 'display' && data != null) {
                        return '<img class="w-8 h-8" src="' + data + '" alt="Image">';
                    }
                    return '';
                },
                defaultContent: '',
            }, 
            // {
            //     data: 'fill_color',
            //     render: function(data, type, row) {
            //         if (data) {
            //             return '<input type="color" value="' + data + '" />';
            //         } else {
            //             return '';
            //         }
            //     },
            //     defaultValue: ''
            // }, {
            //     data: 'opacity',
            //     defaultValue: ''
            // }, {
            //     data: 'boundary_color',
            //     render: function(data, type, row) {
            //         if (data) {
            //             return '<input type="color" value="' + data + '" />';
            //         } else {
            //             return '';
            //         }
            //     },
            //     defaultValue: ''
            // }, {
            //     data: 'boundary_width',
            //     defaultValue: ''
            // },
            {
                data: 'is_active',
                render: function(data, type, row) {
                    if (data == 1) {
                        return '<div class="w-20 rounded-lg bg-lime-300 py-1 px-2">Тийм</div>'
                    } else {
                        return '<div class="w-20 rounded-lg bg-emerald-300 py-1 px-2">' + data +
                            '</div>'
                    }
                },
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
        createdRow: function(row, data, dataIndex) {
            $(row).attr('data-row-id', data.id);
        },
        columnDefs: [{
            searchable: false,
            orderable: false,
            targets: [0, 1, 3, 4]
        }, {
            class: "text-left",
            targets: [0, 1, 2]
        }, {
            class: "text-center flex justify-center",
            targets: [4]
        }, {
            class: "text-center",
            targets: [4, 5]
        }, ],
        order: [
            [0, "asc"]
        ],
    });

    var currentSearchParams = {
        layer_name: '',
    };
    var search_btn = document.getElementById("search_layer_type");

    //search when Enter key is pressed
    $('#layer_type_name_search').on('keypress', function(e) {
        if (e.which == 13) { // 13 is the Enter key
            search_btn.click();
        }
    });

    search_btn.addEventListener('click', function() {
        currentSearchParams.layer_name = $('#layer_type_name_search').val();
        layerTypeDatatable.draw();
    });

    var search_cancel = document.getElementById("search_cancel_layer_type");
    search_cancel.addEventListener('click', function() {
        $('#layer_type_name_search').val('');
        layerTypeDatatable.draw();
    })

    $('#layer_type_table').on('click', '.toggle-btn', function() {
        var $button = $(this);
        var $parentRow = $button.closest('tr');
        var pid = $parentRow.data('row-id');
        var isExpanded = $parentRow.hasClass('expanded');

        var $childRow = $parentRow.hasClass('child-row');
        var $childRows = getDescendantRows($parentRow);

        if (isExpanded) {
            hideDescendantRows($childRows);
            $parentRow.removeClass('expanded');
            $button.html('<img src="/images/arrow-right.png" class="w-2.5 h-2.5" alt="">');
        } else {
            if (!$parentRow.next().hasClass('child-row-${pid}')) {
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
                url: '/layer_type/data/' + id,
                type: 'GET',
                data: currentSearchParams,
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
            html += '<td class="text-left">' + item.name + '</td>';
            html += '<td>' + '<img class="w-8 h-8" src="' + item.image64 + '" alt=""></td>';
            // html += '<td>' + (item.fill_color ? '<input type="color" value="' + item.fill_color + '" />' : '') +
            //     '</td>';
            // html += '<td>' + (item.opacity ? item.opacity : '') + '</td>';
            // html += '<td>' + (item.boundary_color ? '<input type="color" value="' + item.boundary_color +
            //     '" />' : '') + '</td>';
            // html += '<td>' + (item.boundary_width ? item.boundary_width : '') + '</td>';
            html += '<td class="text-center flex justify-center">' + (item.is_active ? '<div class="w-20 rounded-lg bg-lime-300 py-1 px-2">Тийм</div>' :
                '<div class="w-20 rounded-lg bg-emerald-300 py-1 px-2">Үгүй</div>') + '</td>';
            html += '<td>' + item.created_at + '</td>';
            html += '<td>' + '<a href="#" onclick="editLayerType(' + item.id +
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

    //toggle modal functions (for hide and show popup)
    function hide() {
        toggleModal(false, modal, backdrop);
    }

    var backdrop = $('.kt_modal_backdrop');
    var modal = $('#kt_modal_add_layer_type');

    $(document).on('click', '#close-button-layer', function() {
        toggleModal(false, modal, backdrop);
    });

    //add layer type
    function addLayerType() {
        toggleModal(true, modal, backdrop);
        $('#fmodal').html('');
        $.get('/layer_type/create', function(data) {
            $('#fmodal').html(data);
            jQuery.extend(jQuery.validator.messages, {
                required: "Заавал бөглөх шаардлагатай.",
                number: "Зөв тоо оруулна уу.",
                digits: "Please enter only digits.",
            });

            $('#kt_modal_add_layer_type_form').validate({
                messages: {
                    dynamic_select: {
                        required: "Давхаргын төрлөөс сонгоно уу."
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
                        url: '/layer_type',
                        type: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        beforeSend: function() {

                        },
                        success: function(response) {
                            toggleModal(false, modal, backdrop);
                            if (response) {
                                successSaveMessage();
                                layerTypeDatatable.draw();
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
        });
    }

    //edit layer type
    $(document).on('click', '.edit-btn', function() {
        var id = $(this).data('id');
        editLayerType(id);
    });

    function editLayerType(id) {
        toggleModal(true, modal, backdrop);
        $("#layerTypes-add").trigger('click');
        $('#fmodal').html('');
        $.get('/layer_type/' + id + '/edit', function(data) {
            $('#fmodal').html(data);
            jQuery.extend(jQuery.validator.messages, {
                required: "Заавал бөглөх шаардлагатай.",
                number: "Зөв тоо оруулна уу.",
                digits: "Please enter only digits.",
            });

            $('#kt_modal_edit_layer_type_form').validate({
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
                        url: '/layer_type/update',
                        type: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        beforeSend: function() {

                        },
                        success: function(response) {
                            toggleModal(false, modal, backdrop);
                            if (response) {
                                successEditMessage();
                                layerTypeDatatable.draw();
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

        }).fail(function(xhr) {
            if (xhr.status === 404) {
                alert('Layer type not found');
            } else {
                errorMessage();
                toggleModal(false, modal, backdrop);
            }
        });
    }

    //delete layer type
    function deletelayerType(id) {
        confirmDeletionMessage().then(function(result) {
            if (result.value) {
                $.ajax({
                    url: '/layer_type/' + id,
                    type: 'DELETE',
                    data: {
                        _token: "{{ csrf_token() }}"
                    },
                    beforeSend: function() {},
                    success: function(response) {
                        if (response) {
                            successDeleteMessage();
                            layerTypeDatatable.draw();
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
