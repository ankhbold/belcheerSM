<html>


<body class="">
    <div class="flex items-center font-medium text-md text-gray-600 px-4 py-2 justify-between mb-4">
        <div id="display-content" class="flex gap-2 items-center justify-center text-center">
            Зуны бэлчээрийн биологийн ургацыг сарын дундаж ургацад шилжүүлэх итгэлцүүр
        </div>
    </div>
    <div class="">
        <div class="relative h-full overflow-auto">
            <div class="flex flex-row xl:flex-col gap-2 justify-between xl:items-center pb-4">
                <div class="flex gap-2">
                    <div class="relative">
                        <button type="submit" id="switch-edit-mode-monthly-coeff" class="bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center" data-kt-menu-dismiss="true" data-kt-monthly-coeff-type-table-filter="filter">{{ trans('display.edit_mode_on') }}</button>
                    </div>
                </div>
                <div class="flex gap-2">
                    <div class="relative">
                        <button type="submit" id="save-monthly-coeff" class="bg-lime-700 hover:bg-gray-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center hidden" data-kt-menu-dismiss="true">{{ trans('display.submit') }}</button>
                    </div>
                </div>
            </div>
            <table class="w-full text-sm text-center text-gray-500 bt-1" id="kt_table_monthly_coeff">
                <thead class="text-xs text-gray-700  bg-gray-50">
                    <tr>
                        <th scope="col" class="py-1 px-6">{{trans('display.general_no')}}</th>
                        <th scope="col" class="py-3 px-6">{{trans('display.layer_classify_name')}}</th>
                        <th scope="col" class="py-1 px-6">{{trans('display.june')}}</th>
                        <th scope="col" class="py-3 px-6">{{trans('display.july')}}</th>
                        <th scope="col" class="py-3 px-6 flex flex-col">{{trans('display.august')}}</th>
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
    var monthlyCoeffDatatable;
    var monthly_edit_mode = false;

    monthlyCoeffDatatable = $("#kt_table_monthly_coeff").DataTable({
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
            url: '/zone_pasture/monthly_coeff_value',
            dataType: "JSON",
            type: 'POST',
            data: function(d) {
                d.api_search = $('#monthly_coeff_username').val();
                d.edit_mode = monthly_edit_mode;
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
                data: 'june',
                defaultValue: ''
            },
            {
                data: 'july',
                defaultValue: ''
            },
            {
                data: 'august',
                defaultValue: ''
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
        }],
        order: [
            [1, "asc"]
        ],
    });
    monthlyCoeffDatatable.on('draw', function() {

    });
</script>
<script>
    var csrfToken = "{{ csrf_token() }}";
</script>

<script>
    $("#switch-edit-mode-monthly-coeff").on("click", function() {
        monthly_edit_mode = !monthly_edit_mode;
        monthlyCoeffDatatable.draw();

        if (monthly_edit_mode) {
            $('#save-monthly-coeff').removeClass("hidden");
            $(this).html("{{ trans('display.edit_mode_off') }}");
        } else {
            $('#save-monthly-coeff').addClass("hidden");
            $(this).html("{{ trans('display.edit_mode_on') }}");
        }

    });
    $('#save-monthly-coeff').on('click', function() {
        // Get the values of data-pasture-type and data-zone-type
        // var inputs = $('#kt_table_monthly_coeff').querySelectorAll('input');
        var monthly_coeff_data = [];

        $('input[type="number"]').each(function() {
            var pastureType = $(this).data('pasture-type');
            var zoneType = $(this).data('zone-type');
            var value = $(this).val();

            monthly_coeff_data.push({
                "pastureType": pastureType,
                "zoneType": zoneType,
                "value": value
            });
        });

        $.ajax({
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            url: '/zone_pasture/season_coeff/edit',
            type: 'POST',
            data: {
                data: monthly_coeff_data
            },
            beforeSend: function() {

            },
            success: function(response) {
                $("#switch-edit-mode-monthly-coeff").trigger("click")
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