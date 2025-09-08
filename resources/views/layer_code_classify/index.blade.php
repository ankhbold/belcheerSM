<div class="h-full">
    <div class="relative h-full overflow-auto min-h-[600px]">
        <div class="flex flex-row gap-2 justify-between">
        <div class="flex" data-kt-layer-code-classify-table-filter="form">
            <div class="flex flex-row justify-between xl:items-center pb-4">
                <div class="flex flex-row gap-2">
                    <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none w-full xl:w-auto">
                        <svg class="w-5 h-5 text-gray-500" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <div class="flex items-center justify-center">
                        <button id="dropdownToggle" data-dropdown-toggle="dropdown" class="bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center" type="button">
                            {{trans('display.filter')}}
                          <svg class="w-4 h-4 ml-2" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                          </svg>
                        </button>

                        <!-- Dropdown filter -->
                        <div id="dropdown" class="absolute top-12 left-0 z-10 hidden p-3 bg-zinc-100 rounded-lg shadow">
                          <ul class="space-y-2 text-sm" aria-labelledby="dropdownDefault">
                            <li class="flex gap-4 p-2 rounded-md items-center justify-between border-b border-gray-300 pr-2 toggle">
                              <label for="apple" class="text-md font-semibold text-gray-500">
                                {{trans('display.search_by_type')}}
                              </label>
                            </li>
                            <li class="">
                                <div class="flex flex-col gap-2">
                                    <select id="search-lcc-type" class="w-[251px] bg-white border-0 shadow text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block p-2.5">
                                        <option value="" selected>{{ trans('display.select_layer_classify') }}</option>
                                        @foreach ($layerCodeClassifies as $type)
                                            <option value="{{ $type->id }}">({{$type->code}}){{ $type->name }}</option>
                                        @endforeach
                                    </select>
                                    <div class="flex gap-2">
                                        <select id="search-l-type" class="w-[251px] bg-white border-0 shadow text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block p-2.5">
                                            <option value="" selected>{{ trans('display.select_layer_type') }}</option>
                                            @foreach ($layerTypes as $type)
                                                <option value="{{ $type->id }}">{{ $type->name }}</option>
                                            @endforeach
                                        </select>
                                        <div class="select-container relative">
                                            <div id="child_layer_type_container" class="fv-row flex flex-col items-center gap-2 w-full">
                                        
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="flex gap-4 p-2 rounded-md items-center justify-between border-b border-gray-300 pr-2 toggle">
                                <label for="apple" class="text-md font-semibold text-gray-500">
                                   {{ trans('display.search_layer_classify_name') }}
                                </label>
                            </li>
                            <li class="">
                                <div class="flex gap-2">
                                    <div class="relative">
                                        <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none xl:w-auto">
                                            <svg class="w-5 h-5 text-gray-500" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"></path>
                                            </svg>
                                        </div>
                                        <input type="text" id="search-lcc-name" autocomplete="false" class="placeholder-text-medium block pr-2 py-2.5 pl-10 w-full text-sm rounded-lg shadow border-0 focus:ring-0" placeholder="{{ trans('display.search_layer_classify_name')}}">
                                    </div>
                                    <div class="relative">
                                        <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none xl:w-auto">
                                            <svg class="w-5 h-5 text-gray-500" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"></path>
                                            </svg>
                                        </div>
                                        <input type="text" id="search-lcc-sub-name" class="placeholder-text-medium block pr-2 py-2.5 pl-10 w-full text-sm rounded-lg shadow border-0 focus:ring-0" placeholder="{{ trans('display.search_sub_layer_classify_name')}}">
                                    </div>
                                </div>
                            </li>
                            <li class="flex gap-4 p-2 rounded-md items-center justify-between border-b border-gray-300 pr-2 toggle">
                                <label for="apple" class="text-md font-semibold text-gray-500">
                                    {{ trans('display.search_code') }}
                                </label>
                            </li>
                            <li class="">
                                <div class="flex gap-2">
                                    <div class="relative">
                                        <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none xl:w-auto">
                                            <svg class="w-5 h-5 text-gray-500" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"></path>
                                            </svg>
                                        </div>
                                        <input type="text" id="search-lcc-code" class="placeholder-text-medium block pr-2 py-2.5 pl-10 w-full text-sm rounded-lg shadow border-0 focus:ring-0" placeholder="{{ trans('display.search_code')}}">
                                    </div>
                                    <div class="relative">
                                        <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none xl:w-auto">
                                            <svg class="w-5 h-5 text-gray-500" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"></path>
                                            </svg>
                                        </div>
                                        <input type="text" id="search-lcc-sub-code" class="placeholder-text-medium block pr-2 py-2.5 pl-10 w-full text-sm rounded-lg shadow border-0 focus:ring-0" placeholder="{{ trans('display.search_sub_code')}}">
                                    </div>
                                </div>
                            </li>
                            <li class="flex justify-end gap-2">
                                <div class="flex inset-y-0 left-0 items-center bg-lime-400 hover:bg-lime-500 shadow font-medium rounded-lg text-white text-sm px-5 py-2.5 text-center inline-flex items-center">
                                    <button type="submit" id="search-btn-lcc" class="" data-kt-menu-dismiss="true" data-kt-layer-code-classify-table-filter="filter">{{ trans('Хайх') }}</button>
                                </div>
                            </li>
                          </ul>
                        </div>
                    </div>
                </div>
                <div class="flex ml-2 inset-y-0 left-0 items-center text-lime-700 bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-sm px-5 py-2.5 text-center inline-flex items-center">
                    <button type="submit" id="search-cancel-lcc" class="">{{ trans('display.clear') }}</button>
                </div>
            </div>
            <!-- Add this backdrop div -->
            <div class="kt_modal_backdrop hidden fixed inset-0 bg-black bg-opacity-50 z-40"></div>
            <div id="kt_modal_add_layer_code_classify" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 w-full flex justify-center items-center">
                <div class="relative rounded-xl p-4 w-full max-w-md h-full md:h-auto">
                    <div class="relative bg-white rounded-xl shadow">
                        <button id="close" type="button" class="absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center" data-modal-toggle="kt_modal_add_layer_code_classify">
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
            <div class="d-flex justify-content-end ">
                <button onclick="addLayerCodeClassify()" class="bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center" type="button" data-modal-toggle="kt_modal_add_layer_code_classify">
                    {{trans('display.general_add')}}
                </button>
                <button id="layerCodeClassify-add" class="hidden" type="button" data-modal-toggle="kt_modal_add_layer_code_classify">
                </button>
            </div>
        </div>
        <div class="relative overflow-x-auto shadow-md rounded-lg">
            <table class="w-full text-sm text-center text-gray-500 mt-1" id="kt_table_layerCodeClassify">
                <thead class="text-xs text-gray-700 bg-gray-50">
                    <tr>
                        <th scope="col" class="py-1 px-6"></th>
                        <th scope="col" class="py-3 px-6">{{trans('display.layer_classify_name')}}</th>
                        <th scope="col" class="py-3 px-6">{{trans('display.layer_type')}}</th>
                        <th scope="col" class="py-3 px-6">{{trans('display.general_code')}}</th>
                        <th scope="col" class="py-3 px-6">{{trans('display.fill_color')}}</th>
                        <th scope="col" class="py-3 px-6">{{trans('display.opacity')}}</th>
                        <th scope="col" class="py-3 px-6">{{trans('display.boundary_color')}}</th>
                        <th scope="col" class="py-3 px-6">{{trans('display.boundary_width')}}</th>
                        <th scope="col" class="py-3 px-6">{{trans('display.general_is_active')}}</th>
                        <th scope="col" class="py-3 px-6">{{trans('display.general_created_at')}}</th>
                        <th scope="col" class="py-3 px-6">{{trans('display.action')}}</th>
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
    //filter dropdown
    // $(document).ready(function() {
    //     $('.toggle').click(function(event) {
    //         event.stopPropagation();
    //         $(this).closest('li').next().slideToggle();
    //     });

    //     $(document).click(function(event) {
    //         var $toggle = $('.toggle');
    //         if (!$toggle.is(event.target) && $toggle.has(event.target).length === 0) {
    //             $('.toggle').next().slideUp();
                
    //         }
    //     });
    // });

    $(document).ready(function() {
        $('#dropdownToggle').click(function(event) {
            event.stopPropagation();
            $('#dropdown').toggleClass('hidden');
        });

        $(document).click(function() {
            if (!$('#dropdown').hasClass('hidden')) {
                $('#dropdown').addClass('hidden');
            }
        });

        $('#dropdown').click(function(event) {
            event.stopPropagation();
        });
    });


    //datatable
    "use strict";
    var __webpack_exports__ = {};
    var layerCodeClassifyDatatable;

    layerCodeClassifyDatatable = $("#kt_table_layerCodeClassify").DataTable({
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
                // "sortAscending": ": цагаан толгойн дарааллаар эрэмбэлэх",
                // "sortDescending": ": цагаан толгойн эсрэг дарааллаар эрэмбэлэх"
            }
        },
        ajax: {
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            url: '/layer_code_classify/datalist',
            dataType: "JSON",
            type: 'POST',
            data: function(d) {
                d.lcc_name = $('#search-lcc-name').val();
                d.lcc_code = $('#search-lcc-code').val();
                d.lcc_type = $('#search-lcc-type').val();
                d.lcc_sub_name = $('#search-lcc-sub-name').val();
                d.lcc_sub_code = $('#search-lcc-sub-code').val();
                d.l_type = $('#search-l-type').val();
                d.l_sub_type = $('#search-sub-l-type').val();
            },
        },
        columns: [{
                data: 'hasChildren',
                className: 'details-control text-start',
                render: function(data, type, row, meta) {
                    if (data) { // Check if the row has children
                        return '<button class="toggle-btn pl-2" data-id="' + row.id + '" data-child-shown="false" data-toggle="layer"><img src="/images/arrow-right.png" class="w-2.5 h-2.5" alt=""></button>';
                    } else {
                        return '<span class="spacer"></span>'; // Or return an empty string
                    }              
                },
                width: "30px",
            }, {
                data: 'name',
                defaultValue: '',
                
            }, {
                data: 'layer_type_id',
                defaultValue: ''
            }, {
                data: 'code',
                defaultValue: ''
            }, { data: 'fill_color',
                render: function(data, type, row) {
                    return '<input type="color" value="' + data + '" />';
                },
                defaultValue: ''
            }, {
                data: 'opacity',
                defaultValue: ''
            }, {
                data: 'boundary_color',
                render: function(data, type, row) {
                    return '<input type="color" value="' + data + '" />';
                },
                defaultValue: ''
            }, {
                data: 'boundary_width',
                defaultValue: ''
            }, {
                data: 'is_active',
                render: function(data, type, row){
                    if(data == 1){
                        return '<div class="w-20 rounded-lg bg-lime-300 py-1 px-2">Тийм</div>'
                    }else {
                        return '<div class="w-20 rounded-lg bg-emerald-300 py-1 px-2">'+data+'</div>'
                    }
                },
                defaultValue: ''
            }, {
                data: 'created_at',
                defaultValue: ''
            }, {
                data: 'action',
                width: "150px"
            }
        ],
        createdRow: function(row, data, dataIndex){
            $(row).attr('data-row-id', data.id);
        },
        columnDefs: [{
            searchable: false,
            orderable: false,
            targets: [0, 5]
        }, {
            class: "text-left",
            targets: [0, 1, 2]
        }, {
            class: "text-center",
            targets: [3, 4, 5]
        }, ],
        order: [
            [1, "asc"]
        ],
    });

    //layer_type search
    var lastSelectedLayerTypeId = null;
    $(document).ready(function() {
        $('#search-l-type').on('change', function() {
            var selectedValue = $(this).val();
            $('#child_layer_type_container').empty();  
            if (selectedValue) {
                loadChildSelect(selectedValue, $('#child_layer_type_container'), 1);  
            }
        });

        function loadChildSelect(selectedValue, container, level) {
            lastSelectedLayerTypeId = selectedValue;
            $.ajax({
                url: '/get-child-types/' + selectedValue,
                type: 'GET',
                success: function(data) {
                    if (data.trim() !== '') {  
                        var childSelect = $(
                            '<select id="search-sub-l-type" class="bg-white border-0 shadow text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block p-2.5" data-level="' + level + '" class="bg-white border-0 shadow text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block p-2.5"><option value="" disabled selected hidden>{{ trans('display.select_sub_layer_type') }}</option>'
                        );
                        childSelect.html(data);
                        container.append(childSelect);
                        childSelect.on('change', function() {
                            removeLowerLevels(container, level);  
                            loadChildSelect($(this).val(), container, level + 1); 
                        });
                    }
                },
                error: function() {
                    alert('Error occurred while fetching child types.');
                }
            });
        }

        function removeLowerLevels(container, level) {
            container.find('select').each(function() {
                if ($(this).data('level') > level) {
                    $(this).remove();
                }
            });
        }
    });

    var currentSearchParams = {
        lcc_name: '',
        lcc_code: '',
        lcc_type: '',
        l_type: '',
        l_sub_type: '',
    };
    layerCodeClassifyDatatable.on('draw', function() {

    });

    var search_btn = document.getElementById("search-btn-lcc");

    $('#search-lcc-name, #search-lcc-sub-name, #search-lcc-code, #search-lcc-sub-code, #search-lcc-type, #search-l-type, #search-sub-l-type').on('keypress', function(e) {
        if (e.which == 13) {
            search_btn.click(); 
        }
    });

    search_btn.addEventListener('click', function(){
        $('#dropdownToggle').trigger('click');
        currentSearchParams.lcc_name = $('#search-lcc-sub-name').val();
        currentSearchParams.lcc_code = $('#search-lcc-code').val();
        currentSearchParams.lcc_type = $('#search-lcc-type').val();
        currentSearchParams.l_type = $('#search-l-type').val();
        currentSearchParams.l_sub_type = $('#search-sub-l-type').val();
        layerCodeClassifyDatatable.draw();

    });

    var search_cancel = document.getElementById("search-cancel-lcc");
    search_cancel.addEventListener('click', function() {
        $('#dropdownToggle').trigger('click');
        $('#search-lcc-name').val('');
        $('#search-lcc-sub-name').val('');
        $('#search-lcc-code').val('');
        $('#search-lcc-sub-code').val('');
        $('#search-lcc-type').val('');
        $('#search-l-type').val('');
        $('#search-l-sub-type').val('');
        layerCodeClassifyDatatable.draw();
    })

    $('#close').on('click', function(){
        toggleModal(false, modal, backdrop);
    });

    $('#kt_table_layerCodeClassify').on('click', '.toggle-btn', function() {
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

    function hideDescendantRows($childRows){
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
                url: '/layer_code_classify/data/' + id,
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
                html += '<td class="details-control w-[30px]"><button class="toggle-btn pl-4" data-id="' + item.id + '" data-child-shown="false" data-toggle="layer"><img src="/images/arrow-right.png" class="w-2.5 h-2.5" alt=""></button></td>';
            } else {
                html += '<td class="details-control w-[30px]"><span class="spacer"></span></td>';
            }                
            html += '<td >' + item.name + '</td>';
            html += '<td class="text-start">' + item.layer_type_name + '</td>';
            html += '<td>' + item.code + '</td>';
            html += '<td>' + '<input type="color" value="' + item.fill_color + '" />'  + '</td>';
            html += '<td>' + item.opacity + '</td>';
            html += '<td>' + '<input type="color" value="' + item.boundary_color + '" />' + '</td>';
            html += '<td>' + item.boundary_width + '</td>';
            html += '<td>' + (item.is_active ? '<div class="w-20 rounded-lg bg-lime-300 py-1 px-2">Тийм</div>' : '<div class="w-20 rounded-lg bg-emerald-300 py-1 px-2">Үгүй</div>') + '</td>';
            html += '<td>' + item.created_at + '</td>';
            html += '<td>' + '<a href="#" onclick="editLayerCodeClassify(' + item.id + ')" class="btn btn-icon btn-sm">';
            html += '<svg class="w-4 h-4 text-green-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17v1a.97.97 0 0 1-.933 1H1.933A.97.97 0 0 1 1 18V5.828a2 2 0 0 1 .586-1.414l2.828-2.828A2 2 0 0 1 5.828 1h8.239A.97.97 0 0 1 15 2M6 1v4a1 1 0 0 1-1 1H1m13.14.772 2.745 2.746M18.1 5.612a2.086 2.086 0 0 1 0 2.953l-6.65 6.646-3.693.739.739-3.692 6.646-6.646a2.087 2.087 0 0 1 2.958 0Z"/></svg>';
            html += '</a> <a href="#" onclick="deleteLayerCodeClassify(' + item.id + ')" class="btn btn-icon btn-sm">';

            html +=	'<svg class="w-4 h-4 text-red-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 20"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M1 5h16M7 8v8m4-8v8M7 1h4a1 1 0 0 1 1 1v3H6V2a1 1 0 0 1 1-1ZM3 5h12v13a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V5Z"/></svg></a>' + '</td>';             
            html += '</tr>';
        });
        return html;
    }

    //select layer code classify
    var lastSelectedCodeId = null;
    var backdrop = $('.kt_modal_backdrop');
    var modal = $('#kt_modal_add_layer_code_classify');

    toggleModal(false, modal, backdrop);

    function addLayerCodeClassify() {
        toggleModal(true, modal, backdrop);
        $('#fmodal').html('');
        
        $.get('/layer_code_classify/create', function(data) {
            $('#fmodal').html(data);
            jQuery.extend(jQuery.validator.messages, {
                required: "Заавал бөглөх шаардлагатай.",
                number: "Зөв тоо оруулна уу.",
                digits: "Please enter only digits.",
            });

            $('#kt_modal_add_layer_code_classify_form').validate({
                messages: {
                    input_layer_classify_type: {
                        required: "Давхаргын ангилалаас сонгоно уу."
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
                        url: '/layer_code_classify',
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
                                layerCodeClassifyDatatable.draw();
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
            var elementEdit = $('#kt_modal_add_layer_code_classify');
            const cancelButtonAdd = elementEdit.find('[data-kt--type-add-modal-action="cancel"]');
            if (cancelButtonAdd) {
                cancelButtonAdd.on('click', function(e) {
                    e.preventDefault();
                    toggleModal(false, modal, backdrop);
                });
            }
        });
    }
    
    var elementEdit = $('#kt_modal_add_layer_code_classify');
    function editLayerCodeClassify(id) {
        $('#fmodal').html('');
        toggleModal(true, modal, backdrop);
        $.get('/layer_code_classify/' + id + '/edit', function(data) {
            $('#fmodal').html(data);
            jQuery.extend(jQuery.validator.messages, {
                required: "Заавал бөглөх шаардлагатай.",
                number: "Зөв тоо оруулна уу.",
                digits: "Please enter only digits.",
            });

            $('#kt_modal_edit_layer_code_classify_form').validate({
                messages: {
                    input_layer_classify_type: {
                        required: "Давхаргын ангилалаас сонгоно уу."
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
                        url: '/layer_code_classify/update',
                        type: 'POST',
                        data: formData,
                        processData: false,  
                        contentType: false,
                        beforeSend: function() {

                        },
                        success: function(response) {
                            toggleModal(false, modal, backdrop);
                            if(response){
                                layerCodeClassifyDatatable.draw();
                                successEditMessage();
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
            var elementEdit = $('#kt_modal_add_layer_code_classify');
            const cancelButtonAdd = elementEdit.find('[data-kt--type-add-modal-action="cancel"]');
            if (cancelButtonAdd) {
                cancelButtonAdd.on('click', function(e) {
                    e.preventDefault();
                    toggleModal(false, modal, backdrop);
                });
            }

            var elementEdit = $('#kt_modal_add_layer_code_classify');
            const cancelButtonEdit = elementEdit.find('[data-kt--type-edit-modal-action="cancel"]');
            if (cancelButtonEdit) {
                cancelButtonEdit.on('click', function(e) {
                    e.preventDefault();
                    toggleModal(false, modal, backdrop);
                });
            }
        }).fail(function(xhr) {
            if (xhr.status === 404) {
                alert('Layer code classify not found');
            } else {
                toggleModal(false, modal, backdrop);
                errorMessage();
            }
        });

    }

    function deleteLayerCodeClassify(id) {
        var hasChildren = $('#layer_classify_type_table tr[data-row-id="' + id + '"]').data('has-children');
        var swalMessage = hasChildren ? "{{ trans('messages.warning_confirm_delete_with_children') }}" : "{{ trans('messages.warning_confirm_delete') }}";

        confirmDeletionMessage().then(function(result) {
            if (result.value) {
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    },
                    url: '/layer_code_classify/' + id,
                    type: 'DELETE',
                    beforeSend: function() {},
                    success: function(response) {
                        if (response) {
                            successDeleteMessage();
                            layerCodeClassifyDatatable.draw();
                        } else {
                            errorDeleteMessage();                    
                        }
                    },
                    error: function(xhr, textStatus, error) {
                        console.log(xhr.statusText);
                        console.log(textStatus);
                        console.log(error);
                    },
                });
            } 
            else if (result.dismiss === 'cancel') {
                cancelDeleteMessage();
            }
        });
    };
</script>