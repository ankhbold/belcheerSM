<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="autdor" content="name">
    <meta name="description" content="description here">
    <meta name="keywords" content="keywords,here">
    <link rel="stylesheet" href="https://unpkg.com/tailwindcss@2.2.19/dist/tailwind.min.css" />
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss/dist/tailwind.min.css" rel="stylesheet" />
</head>

<body>
    <header id="default-header" aria-label="Header">
        <nav class="bg-white border-b border-gray-200 px-4 lg:px-6 py-2.5">
            <div id="popup_point" class="relative z-10 bg-white/70 rounded-lg shadow w-auto">
                <button id="popup-closer" type="button" class="absolute top-1 right-1 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1 ml-auto inline-flex items-center">
                    <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.56 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                    </svg>
                    <span class="sr-only">Close modal</span>
                </button>
                <div id="popup-content"></div>
            </div>
            <div class="w-full flex flex-wrap items-center justify-between">
                <button data-drawer-target="default-sidebar" data-drawer-toggle="default-sidebar" aria-controls="default-sidebar" type="button" class="inline-flex items-center p-2 mt-2 ms-3 text-sm text-gray-500 rounded-lg sm:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200">
                    <span class="sr-only">Open sidebar</span>
                    <svg class="w-6 h-6" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path clip-rule="evenodd" fill-rule="evenodd" d="M2 4.75A.75.75 0 012.75 4h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 4.75zm0 10.5a.75.75 0 01.75-.75h7.5a.75.75 0 010 1.5h-7.5a.75.75 0 01-.75-.75zM2 10a.75.75 0 01.75-.75h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 10z">
                        </path>
                    </svg>
                </button>
                <a href="" class="flex items-center rtl:space-x-reverse">
                    <img src="/images/logos/logo.png" class="mr-2 h-9 rounded-full" alt="Logo" />
                    <span class="self-center text-xl font-semibold whitespace-nowrap text-lime-700">Бэлчээр</span>
                </a>
                <div class="flex md:order-1">
                    <button type="button" data-collapse-toggle="navbar-search" aria-controls="navbar-search" aria-expanded="false" class="md:hidden text-gray-500 hover:bg-gray-100 focus:outline-none focus:ring-4 focus:ring-gray-200 rounded-lg text-sm p-2.5 me-1">
                        <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 18">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m2.133 2.6 5.856 6.9L8 14l4 3 .011-7.5 5.856-6.9a1 1 0 0 0-.804-1.6H2.937a1 1 0 0 0-.804 1.6Z" />
                        </svg>
                    </button>
                    <div class="relative hidden md:block">
                        <div class="flex items-center gap-2">
                            <select id="aimag_name" class="block py-2 px-2 mr-4 w-auto text-sm text-gray-500 bg-transparent border-0 border-b border-gray-200 appearance-none focus:outline-none focus:ring-0 focus:border-gray-200 peer">
                                <option value="" selected disabled>Аймаг сонгох</option>
                            </select>
                            <select id="asum" class="block py-2 px-2 mr-4 w-auto text-sm text-gray-500 bg-transparent border-0 border-b border-gray-200 appearance-none  focus:outline-none focus:ring-0 focus:border-gray-200 peer">
                                <option value="" selected disabled>Сум сонгох</option>
                            </select>
                        </div>
                    </div>
                    <button data-collapse-toggle="navbar-search" type="button" class="inline-flex items-center p-2 w-10 h-10 justify-center text-sm text-gray-500 rounded-lg md:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200" aria-controls="navbar-search" aria-expanded="false">
                        <span class="sr-only">Open main menu</span>
                        <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 17 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 1h15M1 7h15M1 13h15" />
                        </svg>
                    </button>
                </div>
                <div class="items-center justify-between hidden w-full md:flex md:w-auto md:order-2" id="navbar-search">
                    {{-- <div class="relative mt-3 md:hidden">
                        <select id="aimag_name" class="block py-2 px-2 mr-4 w-full text-sm text-gray-500 bg-transparent border-0 border-b border-gray-200 appearance-none focus:outline-none focus:ring-0 focus:border-gray-200 peer">
                            <option value="" selected disabled>Аймаг сонгох</option>
                        </select>
                        <select id="asum" class="block py-2 px-2 mr-4 w-full text-sm text-gray-500 bg-transparent border-0 border-b border-gray-200 appearance-none  focus:outline-none focus:ring-0 focus:border-gray-200 peer">
                            <option value="" selected disabled>Сум сонгох</option>
                        </select>
                    </div> --}}
                    <ul class="flex flex-col p-4 md:p-0 mt-4 font-medium border border-gray-100 rounded-lg bg-gray-50 md:space-x-8 rtl:space-x-reverse md:flex-row md:mt-0 md:border-0 md:bg-white">
                        <li class="flex gap-2">
                            @guest
                            <a href="/login" class="flex items-center gap-2 text-white bg-lime-700 hover:bg-lime-600 focus:ring-4 focus:ring-lime-700 font-medium rounded-xl text-sm px-4 lg:px-5 py-2 lg:py-2.5 mr-2 focus:outline-none">
                                <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="16" height="16" x="0" y="0" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512" xml:space="preserve" class="">
                                    <g>
                                        <switch>
                                            <g>
                                                <path d="M437 75C388.7 26.6 324.4 0 256 0c-49.2 0-97 14-138.2 40.5-40.1 25.8-72.2 62-92.8 104.9-6 12.4-.7 27.4 11.7 33.4s27.4.7 33.4-11.7c16.6-34.5 42.4-63.7 74.7-84.5C178 61.3 216.4 50 256 50c113.6 0 206 92.4 206 206s-92.4 206-206 206c-39.6 0-78-11.3-111.2-32.5-32.3-20.7-58.1-50-74.7-84.5-6-12.4-20.9-17.7-33.4-11.7-12.4 6-17.7 20.9-11.7 33.4 20.6 42.9 52.6 79.2 92.8 104.9C159 498 206.8 512 256 512c68.4 0 132.7-26.6 181-75 48.4-48.4 75-112.6 75-181s-26.6-132.7-75-181z" fill="#ffffff" opacity="1" data-original="#000000" class=""></path>
                                                <path d="M139.4 256c0 13.8 11.2 25 25 25h142.2l-36.9 36.9c-9.8 9.8-9.8 25.6 0 35.4 4.9 4.9 11.3 7.3 17.7 7.3s12.8-2.4 17.7-7.3l62.9-62.9c9.2-9.2 14.2-21.4 14.2-34.3s-5.1-25.2-14.2-34.3l-62.9-62.9c-9.8-9.8-25.6-9.8-35.4 0s-9.8 25.6 0 35.4l36.9 36.9H164.4c-13.8-.2-25 11-25 24.8z" fill="#ffffff" opacity="1" data-original="#000000" class=""></path>
                                            </g>
                                        </switch>
                                    </g>
                                </svg>
                                Нэвтрэх
                            </a>
                            @endguest
                            @auth
                            <!-- <button id="openPdfButton" class="flex items-center gap-2 text-white bg-slate-700 hover:bg-slate-600 focus:ring-4 focus:ring-lime-700 font-medium rounded-xl text-sm px-4 lg:px-5 py-2 lg:py-2.5 mr-2 focus:outline-none">
                                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="512" height="512" x="0" y="0" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512" xml:space="preserve" class="">
                                    <g>
                                        <path d="M91.159 369.237V0h-24.59C30.341 0 .867 29.474.867 65.702V390.1c15.051-12.985 34.624-20.864 56.015-20.864h34.277zM397.975 254.95c3.229 0 6.431.118 9.607.33V0H121.104v369.237H257.85c13.34-65.139 71.101-114.287 140.125-114.287zM211.984 88.171h100.22v29.945h-100.22zm-33.853 65.01h167.926v29.945H178.131zM274.506 470.091H76.751v-29.945h184.546c-4.099-13.257-6.318-27.33-6.344-41.909H56.882C25.517 398.237 0 423.754 0 455.118 0 486.483 25.517 512 56.882 512H311.74a144.108 144.108 0 0 1-37.234-41.909z" fill="currentColor" opacity="1" data-original="#000000" class=""></path>
                                        <path d="M397.975 283.95c-62.874 0-114.026 51.151-114.026 114.025S335.101 512 397.975 512C460.848 512 512 460.848 512 397.975c0-62.874-51.152-114.025-114.025-114.025zm-.011 45.762c8.409 0 14.636 6.873 15 15 .363 8.101-7.154 15-15 15-8.409 0-14.636-6.873-15-15-.363-8.101 7.154-15 15-15zm15.034 126.723h-30v-76.799h30z" fill="currentColor" opacity="1" data-original="#000000" class=""></path>
                                    </g>
                                </svg>
                                <span>{{ trans('display.manual') }}</span>
                            </button> -->
                            <a href="/logout" class="flex items-center gap-2 text-white bg-lime-700 hover:bg-lime-600 focus:ring-4 focus:ring-lime-700 font-medium rounded-xl text-sm px-4 lg:px-5 py-2 lg:py-2.5 mr-2 focus:outline-none">
                                <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="16" height="16" x="0" y="0" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512" xml:space="preserve" class="">
                                    <g>
                                        <switch>
                                            <g>
                                                <path d="M437 75C388.7 26.6 324.4 0 256 0c-49.2 0-97 14-138.2 40.5-40.1 25.8-72.2 62-92.8 104.9-6 12.4-.7 27.4 11.7 33.4s27.4.7 33.4-11.7c16.6-34.5 42.4-63.7 74.7-84.5C178 61.3 216.4 50 256 50c113.6 0 206 92.4 206 206s-92.4 206-206 206c-39.6 0-78-11.3-111.2-32.5-32.3-20.7-58.1-50-74.7-84.5-6-12.4-20.9-17.7-33.4-11.7-12.4 6-17.7 20.9-11.7 33.4 20.6 42.9 52.6 79.2 92.8 104.9C159 498 206.8 512 256 512c68.4 0 132.7-26.6 181-75 48.4-48.4 75-112.6 75-181s-26.6-132.7-75-181z" fill="#ffffff" opacity="1" data-original="#000000" class=""></path>
                                                <path d="M139.4 256c0 13.8 11.2 25 25 25h142.2l-36.9 36.9c-9.8 9.8-9.8 25.6 0 35.4 4.9 4.9 11.3 7.3 17.7 7.3s12.8-2.4 17.7-7.3l62.9-62.9c9.2-9.2 14.2-21.4 14.2-34.3s-5.1-25.2-14.2-34.3l-62.9-62.9c-9.8-9.8-25.6-9.8-35.4 0s-9.8 25.6 0 35.4l36.9 36.9H164.4c-13.8-.2-25 11-25 24.8z" fill="#ffffff" opacity="1" data-original="#000000" class=""></path>
                                            </g>
                                        </switch>
                                    </g>
                                </svg>
                                Гарах
                            </a>
                            @endauth
                        </li>
                    </ul>
                </div>
            </div>
            <div id="additionalDataContainer"></div>
            <div class="hidden loader" id="loader-div">
                <div class="flex items-center justify-center h-screen">
                    <div class="relative flex flex-col items-center justify-center">
                        <div class="h-24 w-24 rounded-full border-t-8 border-b-8 border-gray-200"></div>
                        <div class="absolute h-24 w-24 mb-7 rounded-full border-t-8 border-b-8 border-teal-700 animate-spin">
                        </div>
                        <p class="font-medium text-lg text-white text-center">Түр хүлээнэ үү....</p>
                    </div>
                </div>
            </div>
        </nav>
    </header>
</body>
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
<script src="/js/plugins/sweetalert/sweetalert2.all.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/typeahead.js/0.11.1/typeahead.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="/js/map/map_measure.js"></script>


</html>

<script>
    var select = $("#aimag_name")[0]; // Use [0] to get the actual DOM element
    var asumSelect = $("#asum");
    var aimags = [];
    var sums = [];

    $(document).ready(function() {
        $.ajax({
            url: '/get/stat/byaimag',
            type: 'GET',
            success: function(data) {
                handleAimagData(data);
                aimags = data;
            },
            error: function(xhr, status, error) {
                console.error("Error fetching aimag data:", error);
            }
        });
    });

    select.addEventListener("change", function() {
        var selectedId = select.value;
        var selectedAimag = aimags.find(aimag => aimag.id == selectedId);

        if (selectedAimag) {
            zoomToGeomID(selectedId);

            $.ajax({
                url: '/get/stat/bysum/' + selectedId,
                type: 'GET',
                data: {
                    aimagId: selectedId
                },
                success: function(childData) {
                    console.log("Child Data (Sums):", childData);

                    asumSelect.empty().append('<option value="" selected>Сум сонгох</option>');

                    childData.forEach(sum => asumSelect.append(
                        `<option value="${sum.id}">${sum.name}</option>`));

                    sums = childData;
                    console.log(sums);
                },
                error: function(xhr, status, error) {
                    console.error("Error fetching child data (sums):", error);
                }
            });
        }
    });

    function zoomToGeomID(id) {
        $.ajax({
            url: '/water_land/get_geometry/' + id,
            type: 'GET',
            data: {
                aimagId: id
            },
            success: function(data) {
                console.log(data[0].geometry);
                var headerInfo = {
                    geom_json: data[0].geometry
                };
                zoomToGeom(headerInfo);
            },
            error: function(xhr, status, error) {
                console.error("Error fetching child data (sums):", error);
            }
        });
    }

    asumSelect.on("change", function() {
        var selectedSumID = asumSelect.val();
        var selectedSum = sums.find(sum => sum.id == selectedSumID);

        if (selectedSum) {
            zoomToGeomID(selectedSumID);
        }
    });

    function handleAimagData(data) {
        if (data && Array.isArray(data) && data.length > 0) {
            select.options.length = 1;
            data.forEach(aimag => select.append(new Option(aimag.name, aimag.id)));
        } else {
            console.error("Invalid aimag data: Aimags not found");
        }
    }

    document.getElementById('openPdfButton').addEventListener('click', function() {
        window.open('/manual/belcheer_gariin_avlaga.pdf', '_blank');
    });
</script>