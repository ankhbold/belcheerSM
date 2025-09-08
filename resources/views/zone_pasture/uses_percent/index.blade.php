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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/1.8.1/flowbite.min.css" rel="stylesheet" />
</head>

<body class="">
    <div class="flex items-center font-medium text-md text-gray-600 px-4 py-2 justify-between mb-4">
        <div id="display-content" class="flex gap-2 items-center justify-center text-center">
            Малын бэлчээрийн биологийн ургацыг бодит ургацад шилжүүлэн тооцох ашиглалтын итгэлцүүр
        </div>
    </div>
    <div class="">
        <div class="relative h-full overflow-auto">
            <div class="flex flex-row xl:flex-col gap-2 justify-between xl:items-center pb-4">
                <div class="flex gap-2">
                    <div class="relative">
                        <button type="submit" id="switch-edit-mode-uses-percent" class="bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center" data-kt-menu-dismiss="true" data-kt-uses-percent-type-table-filter="filter">{{ trans('display.edit_mode_on') }}</button>
                    </div>
                </div>
                <div class="flex gap-2">
                    <div class="relative">
                        <button type="submit" id="save-uses-percent" class="bg-lime-700 hover:bg-gray-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center hidden" data-kt-menu-dismiss="true">{{ trans('display.submit') }}</button>
                    </div>
                </div>
            </div>
            <table class="w-full text-sm text-center text-gray-500 bt-1" id="kt_table_uses_percent">
                <thead class="text-xs text-gray-700  bg-gray-50">
                    <tr>
                        <th scope="col" class="py-1 px-6">{{trans('display.general_no')}}</th>
                        <th scope="col" class="py-3 px-6">{{trans('display.layer_classify_name')}}</th>
                        <th scope="col" class="py-1 px-6">{{trans('display.summer')}}</th>
                        <th scope="col" class="py-3 px-6">{{trans('display.fall')}}</th>
                        <th scope="col" class="py-3 px-6 flex flex-col">{{trans('display.winter')}}</th>
                        <th scope="col" class="py-3 px-6">{{trans('display.spring')}}</th>
                        <th scope="col" class="py-3 px-6">{{trans('display.summer_fall')}}</th>
                        <th scope="col" class="py-3 px-6">{{trans('display.winter_spring')}}</th>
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
    var usesPercentDatatable;
    var uses_percent_edit_mode = false;

    usesPercentDatatable = $("#kt_table_uses_percent").DataTable({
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
            url: '/zone_pasture/uses_percent',
            dataType: "JSON",
            type: 'POST',
            data: function(d) {
                d.api_search = $('#uses_percent_username').val();
                d.edit_mode = uses_percent_edit_mode;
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
                defaultValue: '',
                width: "250px"
            }, {
                data: 'summer',
                defaultValue: '',
                render: function(data, type, row) {
                    return uses_percent_edit_mode ? data : data + "%";
                }
            },
            {
                data: 'fall',
                defaultValue: '',
                render: function(data, type, row) {
                    return uses_percent_edit_mode ? data : data + "%";
                }
            },
            {
                data: 'winter',
                defaultValue: '',
                render: function(data, type, row) {
                    return uses_percent_edit_mode ? data : data + "%";
                }
            },
            {
                data: 'spring',
                defaultValue: '',
                render: function(data, type, row) {
                    return uses_percent_edit_mode ? data : data + "%";
                }
            },
            {
                data: 'summer_fall',
                defaultValue: '',
                render: function(data, type, row) {
                    return uses_percent_edit_mode ? data : data + "%";
                }
            },
            {
                data: 'winter_spring',
                defaultValue: '',
                render: function(data, type, row) {
                    return uses_percent_edit_mode ? data : data + "%";
                }
            }
        ],
        columnDefs: [{
            searchable: false,
            orderable: false,
            targets: [0]
        }, {
            class: "text-center",
            targets: [0]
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
    });
    usesPercentDatatable.on('draw', function() {

    });
</script>
<script>
    var csrfToken = "{{ csrf_token() }}";
</script>
<script>
    $("#switch-edit-mode-uses-percent").on("click", function() {
        uses_percent_edit_mode = !uses_percent_edit_mode;
        usesPercentDatatable.draw();

        $(this).html(uses_percent_edit_mode ? "{{ trans('display.edit_mode_off') }}" : "{{ trans('display.edit_mode_on') }}");
        if (uses_percent_edit_mode) {
            $('#save-uses-percent').removeClass("hidden");
        } else {
            $('#save-uses-percent').addClass("hidden");
        }

    });
    $('#save-uses-percent').on('click', function() {
        // Get the values of data-pasture-type and data-zone-type
        // var inputs = $('#kt_table_season_coeff').querySelectorAll('input');
        var season_coeff_data = [];

        $('input[type="number"]').each(function() {
            var pastureType = $(this).data('pasture-type');
            var zoneType = $(this).data('zone-type');
            var value = $(this).val();

            season_coeff_data.push({
                "pastureType": pastureType,
                "zoneType": zoneType,
                "value": value
            });
        });

        $.ajax({
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            url: '/zone_pasture/uses_percent/edit',
            type: 'POST',
            data: {
                data: season_coeff_data
            },
            beforeSend: function() {

            },
            success: function(response) {
                $("#switch-edit-mode-uses-percent").trigger("click")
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