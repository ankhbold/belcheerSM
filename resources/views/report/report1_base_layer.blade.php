<div>
    <div class="flex flex-col ">
        <div class="flex flex-row gap-2">
            {{-- <select id="select-report-year" name="select-report-year" class="max-w-fit mb-3 font-normal block pr-7 pl-5  text-sm rounded-lg border border-gray-300 focus:ring-teal-500 focus:border-teal-500">
                <option selected disabled>Он</option>
            </select> --}}
            <button id="export_report1"
                class="absolute top-0 right-10 bg-white hover:bg-lime-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center whitespace-nowrap flex">
                <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink"
                    width="18" height="18" x="0" y="0" viewBox="0 0 515.283 515.283"
                    style="enable-background:new 0 0 512 512" xml:space="preserve" class="">
                    <g>
                        <path
                            d="M400.775 515.283H114.507c-30.584 0-59.339-11.911-80.968-33.54C11.911 460.117 0 431.361 0 400.775v-28.628c0-15.811 12.816-28.628 28.627-28.628s28.627 12.817 28.627 28.628v28.628c0 15.293 5.956 29.67 16.768 40.483 10.815 10.814 25.192 16.771 40.485 16.771h286.268c15.292 0 29.669-5.957 40.483-16.771 10.814-10.815 16.771-25.192 16.771-40.483v-28.628c0-15.811 12.816-28.628 28.626-28.628s28.628 12.817 28.628 28.628v28.628c0 30.584-11.911 59.338-33.54 80.968-21.629 21.629-50.384 33.54-80.968 33.54zM257.641 400.774a28.538 28.538 0 0 1-19.998-8.142l-.002-.002-.057-.056-.016-.016c-.016-.014-.03-.029-.045-.044l-.029-.029a.892.892 0 0 0-.032-.031l-.062-.062-114.508-114.509c-11.179-11.179-11.179-29.305 0-40.485 11.179-11.179 29.306-11.18 40.485 0l65.638 65.638V28.627C229.014 12.816 241.83 0 257.641 0s28.628 12.816 28.628 28.627v274.408l65.637-65.637c11.178-11.179 29.307-11.179 40.485 0 11.179 11.179 11.179 29.306 0 40.485L277.883 392.39l-.062.062-.032.031-.029.029c-.014.016-.03.03-.044.044l-.017.016a1.479 1.479 0 0 1-.056.056l-.002.002c-.315.307-.634.605-.96.895a28.441 28.441 0 0 1-7.89 4.995l-.028.012c-.011.004-.02.01-.031.013a28.5 28.5 0 0 1-11.091 2.229z"
                            fill="currentColor" opacity="1" data-original="#000000"></path>
                    </g>
                </svg>
                <span class="pl-2">Татаж авах</span>
            </button>
        </div>
    </div>
    <div class="relative overflow-x-auto shadow-md rounded-lg">
        <table id="table_report1" class="w-full text-sm text-center text-gray-500">
            <thead class="text-xs text-gray-700 bg-gray-50">
                <th class="p-4 font-normal">
                    <div class="flex items-center">
                        {{ trans('display.general_no') }}
                    </div>
                </th>
                <th class="py-3 px-3 font-normal text-center">
                    {{ trans('display.base_layer') }}
                </th>
                <th class="py-3 px-3 font-normal text-center">
                    {{ trans('display.layer') }}
                </th>
                <th class="py-3 px-3 font-normal text-center">
                    {{ trans('display.layer_code_classify') }}
                </th>
                <th class="py-3 px-3 font-normal text-center">
                    {{ trans('display.area_m2') }}
                </th>
                <th class="py-3 px-3 font-normal text-center">
                    {{ trans('display.attribute_value') }}
                </th>
                <th class="py-3 px-3 font-normal text-center">
                    {{ trans('display.attributes_name') }}
                </th>
            </thead>
            <tbody class="overflow-auto text-center">
            </tbody>
        </table>
    </div>
</div>
{{-- <button id="export_report1" class="absolute top-0 right-10 bg-white hover:bg-lime-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center whitespace-nowrap">Татаж авах</button> --}}

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="/js/plugins/datatables/media/js/jquery.dataTables.min.js"></script>

<script>
    var csrfToken = "{{ csrf_token() }}";
</script>

<script>
    var layerTypeDatatable;
    layerTypeDatatable = $('#table_report1').DataTable({
        ordering: true,
        processing: true,
        serverSide: true,
        deferRender: true,
        autoWidth: false,
        responsive: true,
        lengthChange: false,
        pageLength: 20,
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
            url: '/report/base_layer/datalist',
            dataType: "JSON",
            type: 'POST',
            data: function(d) {
                // d.layer_type_name = $('#layer_type_name_search').val();
            },
        },
        columns: [{
            data: null,
            render: function(data, type, row, meta) {
                return meta.row + meta.settings._iDisplayStart + 1;
            },
            width: "30px"
        }, {
            data: 'base_layer_name',
            defaultValue: '',

        }, {
            data: 'layer_type',
            defaultValue: '',

        }, {
            data: 'layer_code_classify',
            defaultValue: '',
        }, {
            data: 'area_m2',
            defaultValue: '',
        }, {
            data: 'attr_value',
            defaultValue: ''
        }, {
            data: 'attr_name',
            defaultValue: ''
        }, ],
        columnDefs: [{
            searchable: false,
            orderable: false,
            targets: [0]
        }, {
            class: "text-left",
            targets: [1, 2, 3, 5, 6]
        }, {
            class: "text-center",
            targets: [0, 1, 3, 4, 5]
        }, ],
        order: [
            [0, "asc"]
        ],
    });
</script>
<script>
    $('#export_report1').click(function() {
        var selectedSeason = $('#select-report-year').val();

        var downloadUrl = `/report/export?report_type=1`;
        window.open(downloadUrl, '_blank');

    });
</script>
