<html>


<body class="">
    <div class="flex items-center font-medium text-md text-gray-600 px-4 py-2 justify-between mb-4">
        <div id="display-content" class=" gap-2 ">
            <h1>Хонин толгойд шилжүүлэх итгэлцүүр</h1>
        </div>
    </div>
    <div class="flex items-center font-medium text-sm text-gray-600 px-4 py-2 justify-between mb-4">
        <div id="display-content" class=" gap-2 ">
            Малын тэжээлийн хүрэлцээь хангамж, бэлчээрийн даацыг тодорхойлоход ашиглагдах итгэлцүүрийг хонин толгойд шилжүүлэх итгэлцүүр гэж ойлгоно.
        </div>
    </div>
    <div class="flex flex-row xl:flex-col gap-2 justify-between xl:items-center pb-4">
        <div class="flex gap-2">
            <div class="relative">
                <button type="submit" id="switch-edit-mode-livestock" class="bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center">{{ trans('display.edit_mode_on') }}</button>
            </div>
        </div>
        <div class="flex gap-2">
            <div class="relative">
                <button type="submit" id="save-livestock" class="bg-lime-700 hover:bg-gray-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center hidden">{{ trans('display.submit') }}</button>
            </div>
        </div>
    </div>
    <div class="">
        <div class="relative h-full overflow-auto">

            <table class="w-full text-sm text-center text-gray-500 bt-1" id="kt_table_use_days">
                <thead class="text-xs text-gray-700  bg-gray-50">
                    <tr>
                        <th scope="col" class="py-1 px-6">{{trans('display.general_no')}}</th>
                        <th scope="col" class="py-3 px-6">{{trans('display.livestock_type')}}</th>
                        <th scope="col" class="py-3 px-6">{{trans('display.coefficient')}}</th>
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
    var useDaysDatatable;
    var livestock_edit_mode = false;

    useDaysDatatable = $("#kt_table_use_days").DataTable({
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
            url: '/zone_pasture/livestock',
            dataType: "JSON",
            type: 'POST',
            data: function(d) {
                d.api_search = $('#use_days_username').val();
                d.edit_mode = livestock_edit_mode;
            },
        },
        columns: [{
            data: null,
            render: function(data, type, row, meta) {
                return meta.row + meta.settings._iDisplayStart + 1;
            },
            width: "30px"
        }, {
            data: 'name',
            defaultValue: ''
        }, {
            data: 'inter_no',
            defaultValue: ''
        }],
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
        }],
        order: [
            [1, "asc"]
        ],
    });
    useDaysDatatable.on('draw', function() {

    });
</script>
<script>
    var csrfToken = "{{ csrf_token() }}";
</script>

<script>
    $("#switch-edit-mode-livestock").on("click", function() {
        livestock_edit_mode = !livestock_edit_mode;
        useDaysDatatable.draw();

        $(this).html(livestock_edit_mode ? "{{ trans('display.edit_mode_off') }}" : "{{ trans('display.edit_mode_on') }}");
        if (livestock_edit_mode) {
            $('#save-livestock').removeClass("hidden");
        } else {
            $('#save-livestock').addClass("hidden");
        }

    });
    $('#save-livestock').on('click', function() {
        var livestock_data = [];

        $('input[type="number"][data-codelist]').each(function() {
            var id = $(this).data('codelist');
            var value = $('input[type="number"][data-codelist="' + id + '"]').val();

            livestock_data.push({
                "id": id,
                "value": value
            });
        });

        $.ajax({
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            url: '/zone_pasture/livestock/edit',
            type: 'POST',
            data: {
                data: livestock_data
            },
            beforeSend: function() {

            },
            success: function(response) {
                $("#switch-edit-mode-livestock").trigger("click")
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