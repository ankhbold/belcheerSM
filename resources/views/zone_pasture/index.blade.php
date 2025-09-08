<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://unpkg.com/flowbite@1.4.5/dist/flowbite.min.css" />
    <link href="/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css" />
    <!-- <link href="/css/datatables.bundle.css" rel="stylesheet" type="text/css" /> -->
    <link href="/css/button.css" rel="stylesheet" type="text/css" />
</head>
<body>
    <div class="px-4 mx-auto">
        <div class="mb-4">
            <ul class="flex flex-wrap -mb-px text-sm font-medium text-center" id="zoneTab" data-tabs-toggle="#zone-type-tab" role="tablist">
                <li class="mr-2" role="presentation">
                    <button class="inline-block p-4 rounded-t-lg border-b-2 hover:text-gray-600 hover:border-gray-300 focus:border-lime-700 text-gray-300 focus:text-white" id="table1-tab" data-tabs-target="#table1" type="button" role="tab" aria-controls="table1-tab" aria-selected="false">
                        Хүснэгт 1
                    </button>
                </li>
                <li class="mr-2" role="presentation">
                    <button class="inline-block p-4 rounded-t-lg border-b-2 hover:text-gray-600 hover:border-gray-300 focus:border-lime-700 text-gray-300 focus:text-white" id="table2-tab" data-tabs-target="#table2" type="button" role="tab" aria-controls="table2-tab" aria-selected="false">Хүснэгт 2
                    </button>
                </li>
                <li class="mr-2" role="presentation">
                    <button class="inline-block p-4 rounded-t-lg border-b-2 hover:text-gray-600 hover:border-gray-300 focus:border-lime-700 text-gray-300 focus:text-white" id="table3-tab" data-tabs-target="#table3" type="button" role="tab" aria-controls="table3-tab" aria-selected="false">Хүснэгт 3
                    </button>
                </li>
                <li class="mr-2" role="presentation">
                    <button class="inline-block p-4 rounded-t-lg border-b-2 hover:text-gray-600 hover:border-gray-300 focus:border-lime-700 text-gray-300 focus:text-white" id="table4-tab" data-tabs-target="#table4" type="button" role="tab" aria-controls="table4-tab" aria-selected="false">Хүснэгт 4
                    </button>
                </li>
                <li class="mr-2" role="presentation">
                    <button class="inline-block p-4 rounded-t-lg border-b-2 hover:text-gray-600 hover:border-gray-300 focus:border-lime-700 text-gray-300 focus:text-white" id="table5-tab" data-tabs-target="#table5" type="button" role="tab" aria-controls="table5-tab" aria-selected="false">Хүснэгт 5
                    </button>
                </li>
                <li class="mr-2" role="presentation">
                    <button class="inline-block p-4 rounded-t-lg border-b-2 hover:text-gray-600 hover:border-gray-300 focus:border-lime-700 text-gray-300 focus:text-white" id="table6-tab" data-tabs-target="#table6" type="button" role="tab" aria-controls="table6-tab" aria-selected="false">Хүснэгт 6
                    </button>
                </li>
            </ul>
        </div>
        <div id="zone-type-tab">
            <div class=" p-4 bg-gray-50 rounded-lg" id="table1" role="tabpanel" aria-labelledby="table1-tab">
                @include('zone_pasture.season_coeff.index')
            </div>
            <div class="hidden p-4 bg-gray-50 rounded-lg" id="table2" role="tabpanel" aria-labelledby="table2-tab">
                @include('zone_pasture.monthly_coeff_value.index')
            </div>
            <div class="hidden p-4 bg-gray-50 rounded-lg" id="table3" role="tabpanel" aria-labelledby="table3-tab">
                @include('zone_pasture.uses_percent.index')
            </div>
            <div class="hidden p-4 bg-gray-50 rounded-lg" id="table4" role="tabpanel" aria-labelledby="table4-tab">
                @include('zone_pasture.use_start_end_date.index')
            </div>
            <div class="hidden p-4 bg-gray-50 rounded-lg" id="table5" role="tabpanel" aria-labelledby="table5-tab">
                @include('zone_pasture.sheep_unit_crop.index')
            </div>
            <div class="hidden p-4 bg-gray-50 rounded-lg" id="table6" role="tabpanel" aria-labelledby="table6-tab">
                @include('zone_pasture.use_days.index')
            </div>
        </div>
    </div>
</body>
<script src="/js/scripts.bundle.js"></script>
<script>
    $('button[role="tab"][aria-selected="false"]').on('click', function() {
        $('button[role="tab"][aria-selected="true"]').attr("aria-selected", "false");
        $(this).attr("aria-selected", "true");
        var ariaControlsValue = $(this).attr('aria-controls');

        $('#zone-type-tab>div[role="tabpanel"]').addClass("hidden");
        $('div[role="tabpanel"][aria-labelledby="' + ariaControlsValue + '"]').removeClass("hidden");

    });

    $(document).ready(function() {
        $('#popup_point').addClass('hidden');
    })
</script>
<script src="/js/plugins/jquery-validation/dist/jquery.validate.js"></script>
<script src="/js/plugins/datatables/media/js/jquery.dataTables.min.js"></script>
<script src="/js/plugins/jquery-typeahead/dist/bloodhound.min.js"></script>
<script src="/js/plugins/jquery.inputmask/dist/jquery.inputmask.bundle.min.js"></script>
<script src="/js/plugins/jquery.inputmask/dist/jquery.inputmask.bundle.min.js"></script>
<script src="/js/plugins/jquery-typeahead/dist/typeahead.bundle.js"></script>
<script src="/js/plugins/jquery-typeahead/dist/bloodhound.min.js"></script>
<script src="/js/plugins/jquery-validation/dist/jquery.validate.js"></script>
<script src="/js/confirm/jquery-impromptu.js"></script>
<script src="https://cdn.tailwindcss.com"></script>

</html>