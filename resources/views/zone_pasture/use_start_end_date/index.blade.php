<html>

<body class="">
    <div class="flex items-center font-medium text-md text-gray-600 px-4 py-2 justify-between mb-4">
        <div id="display-content" class="flex gap-2 items-center justify-center text-center">
            Ургамалжлын бүс, бүслүүр тус бүр дэх улирлын үргэлжлэх хугацаа
        </div>
    </div>
    <div class="flex flex-row xl:flex-col gap-2 justify-between xl:items-center pb-4">
        <div class="flex gap-2">
            <div class="relative">
                <button type="submit" id="switch-edit-mode-use-start-end" class="bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center" data-kt-menu-dismiss="true" data-kt-uses-percent-type-table-filter="filter">{{ trans('display.edit_mode_on') }}</button>
            </div>
        </div>
        <div class="flex gap-2">
            <div class="relative">
                <button type="submit" id="save-use-start-end" class="bg-lime-700 hover:bg-gray-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center hidden" data-kt-menu-dismiss="true">{{ trans('display.submit') }}</button>
            </div>
        </div>
    </div>
    <div class="">
        <div class="relative h-full overflow-auto">

            <table class="w-full text-sm text-center text-gray-500 bt-1" id="kt_table_use_start_end_date">
                <thead class="text-xs text-gray-700  bg-gray-50">
                    <tr>
                        <th scope="col" class="py-1 px-6 text-center border border-1">{{trans('display.general_no')}}</th>
                        <th scope="col" class="py-3 px-6 text-center border border-1">{{trans('display.layer_classify_name')}}</th>
                        <th scope="col" class="py-1 px-6 text-center border border-1" style="text-align: center;" colspan=3>{{trans('display.summer')}}</th>
                        <th scope="col" class="py-3 px-6 text-center border border-1" style="text-align: center;" colspan=3>{{trans('display.fall')}}</th>
                        <th scope="col" class="py-3 px-6 text-center border border-1" style="text-align: center;" colspan=3>{{trans('display.winter')}}</th>
                        <th scope="col" class="py-3 px-6 text-center border border-1" style="text-align: center;" colspan=3>{{trans('display.spring')}}</th>
                    </tr>
                    <tr>
                        <th scope="col" class="py-1 px-6"></th>
                        <th scope="col" class="py-3 px-6"></th>
                        <th scope="col" class="py-1 px-6">{{trans('display.start')}}</th>
                        <th scope="col" class="py-3 px-6">{{trans('display.end')}}</th>
                        <th scope="col" class="py-3 px-6">{{trans('display.duration')}}</th>
                        <th scope="col" class="py-1 px-6">{{trans('display.start')}}</th>
                        <th scope="col" class="py-3 px-6">{{trans('display.end')}}</th>
                        <th scope="col" class="py-3 px-6">{{trans('display.duration')}}</th>
                        <th scope="col" class="py-1 px-6">{{trans('display.start')}}</th>
                        <th scope="col" class="py-3 px-6">{{trans('display.end')}}</th>
                        <th scope="col" class="py-3 px-6">{{trans('display.duration')}}</th>
                        <th scope="col" class="py-1 px-6">{{trans('display.start')}}</th>
                        <th scope="col" class="py-3 px-6">{{trans('display.end')}}</th>
                        <th scope="col" class="py-3 px-6">{{trans('display.duration')}}</th>
                    </tr>
                </thead>
                <tbody class="bg-white border-b">
                </tbody>
            </table>
        </div>
    </div>
</body>

<script src="/js/plugins/jquery-validation/dist/jquery.validate.js"></script>
<script src="/js/plugins/datatables/media/js/jquery.dataTables.min.js"></script>
<script src="/js/plugins/datatables/plugin/dataRender/datetime.js"></script>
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
    var startEndDateDatatable;
    var use_start_end_edit_mode = false;

    startEndDateDatatable = $("#kt_table_use_start_end_date").DataTable({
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
            url: '/zone_pasture/use_start_end_date',
            dataType: "JSON",
            type: 'POST',
            data: function(d) {
                d.api_search = $('#use_start_end_date_username').val();
                d.edit_mode = use_start_end_edit_mode;
            },
        },
        columns: [{
            data: null,
            render: function(data, type, row, meta) {
                return meta.row + meta.settings._iDisplayStart + 1;
            },
            width: "30px"
        }, {
            data: 'zone_type',
            defaultValue: ''
        }, {
            data: 'summer',
            defaultValue: '',
        }, {
            data: 'summer_end',
            defaultValue: ''
        }, {
            data: 'summer_days',
            defaultValue: ''
        }, {
            data: 'fall',
            defaultValue: ''
        }, {
            data: 'fall_end',
            defaultValue: ''
        }, {
            data: 'fall_days',
            defaultValue: ''
        }, {
            data: 'winter',
            defaultValue: ''
        }, {
            data: 'winter_end',
            defaultValue: ''
        }, {
            data: 'winter_days',
            defaultValue: ''
        }, {
            data: 'spring',
            defaultValue: ''
        }, {
            data: 'spring_end',
            defaultValue: ''
        }, {
            data: 'spring_days',
            defaultValue: ''
        }],
        columnDefs: [{
            searchable: false,
            orderable: false,
            targets: [0]
        }, {
            class: "text-center border border-1",
            targets: [0]
        }, {
            class: "text-left border border-1",
            targets: [1],
        }, {
            class: "text-left border border-1",
            targets: [2, 3, 5, 6, 8, 9, 11, 12],
            render: function(data, type, row, meta) {
                return type === 'display' && data.length == 10 ?
                    '<span title="' + data + '">' + data.substr(5, 2) + ' сарын ' + data.substr(8, 2) + '</span>' :
                    data;
            }
        }, {
            class: "text-left border border-1",
            targets: [4, 7, 10, 13],
            render: function(data, type, row, meta) {
                return type === 'display' ?
                    '<span title="' + data + '">' + data + ' хоног' + '</span>' :
                    data;
            }
        }],
        order: [
            [1, "asc"]
        ],
    });
    startEndDateDatatable.on('draw', function() {

    });
</script>
<script>
    var csrfToken = "{{ csrf_token() }}";
</script>

<script>
    $("#switch-edit-mode-use-start-end").on("click", function() {
        use_start_end_edit_mode = !use_start_end_edit_mode;
        startEndDateDatatable.draw();

        $(this).html(use_start_end_edit_mode ? "{{ trans('display.edit_mode_off') }}" : "{{ trans('display.edit_mode_on') }}");
        if (use_start_end_edit_mode) {
            $('#save-use-start-end').removeClass("hidden");
        } else {
            $('#save-use-start-end').addClass("hidden");
        }

    });
    $('#save-use-start-end').on('click', function() {
        // Get the values of data-pasture-type and data-zone-type
        // var inputs = $('#kt_table_season_coeff').querySelectorAll('input');
        var use_start_end_data = [];


        $('input[type="date"][data-start="true"]').each(function() {
            var pastureType = $(this).data('pasture-type');
            var zoneType = $(this).data('zone-type');
            var start = $(this).val();
            var end = $('input[type="date"][data-start="false"][data-pasture-type=' + pastureType + '][data-zone-type=' + zoneType + ']').val();

            use_start_end_data.push({
                "pastureType": pastureType,
                "zoneType": zoneType,
                "start": start,
                "end": end
            });
            console.log(use_start_end_data);
        });

        $.ajax({
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            url: '/zone_pasture/use_start_end_date/edit',
            type: 'POST',
            data: {
                data: use_start_end_data
            },
            beforeSend: function() {

            },
            success: function(response) {
                $("#switch-edit-mode-use-start-end").trigger("click")
            },
            error: function(xhr, textStatus, error) {
                console.log(xhr.statusText);
                console.log(textStatus);
                console.log(error);
            },
            async: false
        }).done(function(data) {});

    });
</script>

</html>