<html>


<body class="">
    <div class="flex items-center font-medium text-md text-gray-600 px-4 py-2 justify-between mb-4">
        <div id="display-content" class="flex gap-2 items-center justify-center text-center">
            Бэлчээрээс 1 хонин толгой малын өдөрт идэх өвсний хэмжээ, кг
        </div>
    </div>
    <div class="">
        <div class="relative h-full overflow-auto">
            <div class="flex flex-row xl:flex-col gap-2 justify-between xl:items-center pb-4">
                <div class="flex gap-2">
                    <div class="relative">
                        <button type="submit" id="switch-edit-mode-sheep" class="bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center">{{ trans('display.edit_mode_on') }}</button>
                    </div>
                </div>
                <div class="flex gap-2">
                    <div class="relative">
                        <button type="submit" id="save-sheep" class="bg-lime-700 hover:bg-gray-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center hidden">{{ trans('display.submit') }}</button>
                    </div>
                </div>
            </div>
            <table class="w-full text-sm text-center text-gray-500 bt-1" id="kt_table_sheep_unit_crop">
                <thead class="text-xs text-gray-700  bg-gray-50">
                    <tr>
                        <th scope="col" class="py-1 px-6">{{trans('display.general_no')}}</th>
                        <th scope="col" class="py-3 px-6">{{trans('display.layer_classify_name')}}</th>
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
    var sheepUnitCropDatatable;
    var sheep_edit_mode = false;

    sheepUnitCropDatatable = $("#kt_table_sheep_unit_crop").DataTable({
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
            url: '/zone_pasture/sheep_unit_crop',
            dataType: "JSON",
            type: 'POST',
            data: function(d) {
                d.api_search = $('#sheep_unit_crop_username').val();
                d.edit_mode = sheep_edit_mode;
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
            },
            {
                data: 'summer_fall',
                defaultValue: ''
            },
            {
                data: 'winter_spring',
                defaultValue: ''
            }
        ],
        columnDefs: [{
            searchable: false,
            orderable: false,
            targets: [0, ]
        }, {
            class: "text-center",
            targets: [0, ]
        }, {
            class: "text-left",
            targets: [1]
        }, {
            class: "text-left",
            targets: [2]
        }, {
            class: "text-left",
            targets: [3]
        }, ],
        order: [
            [1, "asc"]
        ],
    });
    sheepUnitCropDatatable.on('draw', function() {

    });
</script>
<script>
    var csrfToken = "{{ csrf_token() }}";
</script>

<script>
    $("#switch-edit-mode-sheep").on("click", function() {
        sheep_edit_mode = !sheep_edit_mode;
        sheepUnitCropDatatable.draw();

        if (sheep_edit_mode) {
            $('#save-sheep').removeClass("hidden");
            $(this).html("{{ trans('display.edit_mode_off') }}");
        } else {
            $('#save-sheep').addClass("hidden");
            $(this).html("{{ trans('display.edit_mode_on') }}");
        }

    });
    $('#save-sheep').on('click', function() {
        // Get the values of data-pasture-type and data-zone-type
        var sheep_data = [];

        $('input[type="number"]').each(function() {
            var pastureType = $(this).data('pasture-type');
            var zoneType = $(this).data('zone-type');
            var value = $(this).val();

            sheep_data.push({
                "pastureType": pastureType,
                "zoneType": zoneType,
                "value": value
            });
        });

        $.ajax({
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            url: '/zone_pasture/sheep_unit_crop/edit',
            type: 'POST',
            data: {
                data: sheep_data
            },
            beforeSend: function() {

            },
            success: function(response) {
                $("#switch-edit-mode-sheep").trigger("click")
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