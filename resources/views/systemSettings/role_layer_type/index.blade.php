<h1 class="text-lg border-b border-white font-medium pb-2 mb-3">Давхаргын эрхийн тохиргоо</h1>
<input hidden id="role_layer_type_id" value="{{ $role_id }}">
<div class="relative overflow-x-auto shadow-md sm:rounded-lg w-full">
    <div class="mb-4 d-flex justify-content-end " data-kt-role-menu-table-toolbar="base">
        <button onclick="saveRoleLayerType()"
            class="bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center whitespace-nowrap"
            type="button" data-modal-toggle="">
            {{ trans('display.submit') }}
        </button>
        <button id="roleLayertype-add" class="hidden" type="button" data-modal-toggle="">
        </button>
    </div>
    <table id="kt_table_role_layer_type" class="w-full text-sm text-left text-gray-500">
        <thead class="text-xs text-gray-700 bg-gray-50">
            <tr>
                <th scope="col" class="py-1 px-6">{{ trans('display.general_no') }}</th>
                <th scope="col" class="py-3 px-6">{{ trans('display.layer_type_name') }}</th>
                <th scope="col" class="py-3 px-6">{{ trans('display.action') }}</th>
            </tr>
        </thead>
    </table>
</div>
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

    var id = $("#role_layer_type_id").val();
    roleDatatable = $("#kt_table_role_layer_type").DataTable({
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
            url: '/role/layer_type/datalist/' + id,
            dataType: "JSON",
            type: 'POST',
            data: function(d) {
                d.role_layer_type_search = $('#layer_type_id').val();
            },
        },
        columns: [{
            data: null,
            render: function(data, type, row, meta) {
                return meta.row + meta.settings._iDisplayStart + 1;
            },
            width: "30px"
        }, {
            data: 'layer_type_id',
            defaultValue: ''
        }, {
            data: 'action',
            defaultValue: ''
        }, ],
        columnDefs: [{
            searchable: false,
            orderable: false,
            targets: [0, 2]
        }, {
            class: "text-center",
            targets: [0, 2]
        }, {
            class: "text-left",
            targets: [1]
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
    var element = document.getElementById('kt_modal_add_role_layer_type');
    document.addEventListener('DOMContentLoaded', function() {
        var form = document.querySelector('#kt_modal_add_role_layer_type_form');
    });
    var filterForm = document.querySelector('[data-kt-role-layer_type-type-table-filter="form"]');
    document.addEventListener('DOMContentLoaded', function() {
        var filterButton = filterForm.querySelector('[data-kt-role-layer_type-type-table-filter="filter"]');
    });
    var filterButton = document.getElementById('yourFilterButtonID');
    if (filterButton) {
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
    } else {}
    var elementEdit = document.getElementById('kt_modal_add_role_layer_type');
</script>
