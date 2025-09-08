<div class="h-full">
    <div class="relative h-full overflow-auto">
        <div class="justify-between m-1">
            <div class="flex gap-2 justify-start items-center">
                <div class="relative">
                    <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none">
                        <svg class="w-5 h-5 text-gray-900" aria-hidden="true" fill="currentColor"
                            viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <input type="text" id="" class="block pr-2 py-2.5 pl-10 w-60 text-sm text-gray-900 bg-white rounded-lg border-gray-300 focus:ring-teal-500 focus:border-teal-500" placeholder="Хайх">
                </div>
                <select id="select-report" name="select-report" class="font-normal block pr-7 py-2.5 pl-5 w-auto text-sm rounded-lg border border-gray-300 focus:ring-teal-500 focus:border-teal-500">
                    <option selected value="1">Орон зайн давхаргууд</option>
                </select>
            </div>
            <div id="census1" class="mt-4">
            </div>
        </div>
    </div>
</div>
<script>
    var csrfToken = "{{ csrf_token() }}";
</script>
<script>
    function loadReport(reportValue) {
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            url: "/report/by/id",
            type: 'post',
            data: {
                reportValue: reportValue
            },
            beforeSend: function() {},
            success: function(response) {
                $("#census1").html(response);
            },
            error: function(xhr, textStatus, error) {
                console.log(xhr.statusText);
                console.log(textStatus);
                console.log(error);
            },
            async: false,
        });
    }

    $(document).ready(function() {
        loadReport(1);

        // $('#select-report-year').on('change', function() {
        //     var selectedSeason = $(this).val();
        //     //console.log(selectedSeason);

        //     $('#table_report0 tbody tr').hide();

        //     var visibleRows = $('#table_report0 tbody tr[data-season-id="' + selectedSeason + '"]');
        //     visibleRows.show();

        //     visibleRows.each(function(index) {
        //         $(this).find('.flex.items-center').text(index + 1);
        //     });


        //     if (visibleRows.length == 0) {
        //         $('#noDataFound').show();
        //     } else {
        //         $('#noDataFound').hide();
        //     }
        // });
        $('#select-report-year').trigger('change');
    });

    //for multiple reports 
    $("#select-report").on('change', function() {
        var value = $(this).val();
        $.ajax({
            url: "/report/by/id",
            type: 'post',
            // dataType: 'json',
            data: {
                reportValue: value
            },
            beforeSend: function() {

            },
            success: function(response) {
                $("#census1").html(response);
            },
            error: function(xhr, textStatus, error) {
                console.log(xhr.statusText);
                console.log(textStatus);
                console.log(error);
            },
            async: false,
        }).done(function(data) {})
    })
</script>
