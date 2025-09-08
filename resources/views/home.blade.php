<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="author" content="name">
    <meta name="description" content="description here">
    <meta name="keywords" content="keywords,here">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="stylesheet" href="https://unpkg.com/tailwindcss@2.2.19/dist/tailwind.min.css" />
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/ol@v9.2.1/ol.css">
    {{-- <link href="/js/plugins/ol/ol.css" rel="stylesheet" type="text/css" /> --}}

    <link rel="stylesheet" href="/css/map/map_measure.css">
    <link href="/css/resizable_panel.css?v=1" rel="stylesheet" type="text/css" />
    <link href="/css/button.css?v=1" rel="stylesheet" type="text/css" />
    <link href="/css/table.css?v=1" rel="stylesheet" type="text/css" />
    <link href="/css/datatable/jquery.dataTables.css" rel="stylesheet" type="text/css" />

    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.2.1/flowbite.min.css" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.2.1/flowbite.min.js"></script>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <!-- dashboard script -->
    <script src="https://cdn.amcharts.com/lib/5/index.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/xy.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/themes/Animated.js"></script>

    <script src="https://unpkg.com/alpinejs@3.13.10/dist/cdn.min.js" defer></script>
    <script src="/js/swal_messages.js"></script>
    <script src="/js/utilities.js"></script>
</head>

<body class="font-sans leading-normal tracking-normal h-screen">
    
    @include('sidebar')

    <div class="sm:ml-80 h-[100%]">

        @include('header')

        <div class="h-[calc(100%-100px)]">
            <div class="h-[100%] w-[100%] relative mapid" id="mapid">
                <!-- <div id="legend" class="block absolute bottom-0 right-0 mb-2 mr-2 z-10 p-4 bg-white border shadow rounded-lg max-h-[300px] overflow-y-auto">
                    <h3 class="text-sm font-bold mb-2">Таних тэмдэг</h3>
                    <ul id="legend-list" class="space-y-2"></ul>
                    <div class="p-3 text-xs border bg-gray-50 rounded-lg items-center justify-center mb-2">
                        <div id="" class="flex items-center justify-center space-x-4">
                            <div class="w-64">
                                <div class="justify-between flex">
                                    <label class="">Бага</label>
                                    <label class="">Их</label>
                                </div>
                                <div class="flex w-full h-1.5 rounded overflow-hidden mt-1">
                                    <div class="flex flex-col justify-center overflow-hidden bg-[#350801]" role="progressbar" style="width: 5.5%" aria-valuemin="0" aria-valuemax="100"></div>
                                    <div class="flex flex-col justify-center overflow-hidden bg-[#7e1805]" role="progressbar" style="width: 5.5%" aria-valuemin="0" aria-valuemax="100"></div>
                                    <div class="flex flex-col justify-center overflow-hidden bg-[#af3a03]" role="progressbar" style="width: 5.5%" aria-valuemin="0" aria-valuemax="100"></div>
                                    <div class="flex flex-col justify-center overflow-hidden bg-[#ecb225]" role="progressbar" style="width: 5.5%" aria-valuemin="0" aria-valuemax="100"></div>
                                    <div class="flex flex-col justify-center overflow-hidden bg-[#fcd731]" role="progressbar" style="width: 5.5%" aria-valuemin="0" aria-valuemax="100"></div>
                                    <div class="flex flex-col justify-center overflow-hidden bg-[#fee85f]" role="progressbar" style="width: 5.5%" aria-valuemin="0" aria-valuemax="100"></div>
                                    <div class="flex flex-col justify-center overflow-hidden bg-[#fefe00]" role="progressbar" style="width: 5.5%" aria-valuemin="0" aria-valuemax="100"></div>
                                    <div class="flex flex-col justify-center overflow-hidden bg-[#f2f900]" role="progressbar" style="width: 5.5%" aria-valuemin="0" aria-valuemax="100"></div>
                                    <div class="flex flex-col justify-center overflow-hidden bg-[#c4e700]" role="progressbar" style="width: 5.5%" aria-valuemin="0" aria-valuemax="100"></div>
                                    <div class="flex flex-col justify-center overflow-hidden bg-[#97d500]" role="progressbar" style="width: 5.5%" aria-valuemin="0" aria-valuemax="100"></div>
                                    <div class="flex flex-col justify-center overflow-hidden bg-[#5fc100]" role="progressbar" style="width: 5.5%" aria-valuemin="0" aria-valuemax="100"></div>
                                    <div class="flex flex-col justify-center overflow-hidden bg-[#379f00]" role="progressbar" style="width: 5.5%" aria-valuemin="0" aria-valuemax="100"></div>
                                    <div class="flex flex-col justify-center overflow-hidden bg-[#1c8300]" role="progressbar" style="width: 5.5%" aria-valuemin="0" aria-valuemax="100"></div>
                                    <div class="flex flex-col justify-center overflow-hidden bg-[#0b6400]" role="progressbar" style="width: 5.5%" aria-valuemin="0" aria-valuemax="100"></div>
                                    <div class="flex flex-col justify-center overflow-hidden bg-[#064b0a]" role="progressbar" style="width: 5.5%" aria-valuemin="0" aria-valuemax="100"></div>
                                    <div class="flex flex-col justify-center overflow-hidden bg-[#033a0f]" role="progressbar" style="width: 5.5%" aria-valuemin="0" aria-valuemax="100"></div>
                                    <div class="flex flex-col justify-center overflow-hidden bg-[#02310c]" role="progressbar" style="width: 5.5%" aria-valuemin="0" aria-valuemax="100"></div>
                                    <div class="flex flex-col justify-center overflow-hidden bg-[#02310c]" role="progressbar" style="width: 6.5%" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="p-3 text-xs border bg-gray-50 rounded-lg items-center justify-center">
                        <div id="" class="flex items-center justify-center space-x-4">
                            <div class="w-64">
                                <span class="flex items-center text-sm font-medium text-gray-900 dark:text-white me-3"><span class="flex w-2.5 h-2.5 bg-blue-600 rounded-full me-1.5 flex-shrink-0"></span>Visitors</span>
                                <span class="flex items-center text-sm font-medium text-gray-900 dark:text-white me-3"><span class="flex w-2.5 h-2.5 bg-purple-500 rounded-full me-1.5 flex-shrink-0"></span>Sessions</span>
                                <span class="flex items-center text-sm font-medium text-gray-900 dark:text-white me-3"><span class="flex w-2.5 h-2.5 bg-indigo-500 rounded-full me-1.5 flex-shrink-0"></span>Customers</span>
                                <span class="flex items-center text-sm font-medium text-gray-900 dark:text-white me-3"><span class="flex w-2.5 h-2.5 bg-teal-500 rounded-full me-1.5 flex-shrink-0"></span>Revenue</span>
                            </div>
                        </div>
                    </div>
                </div> -->

                <div class="absolute top-0 left-0 z-10 ml-10 mt-2">
                    <div id="mouse-position" class="bg-white rounded px-3 py-1 border border-lime-500 w-auto text-center text-xs font-medium text-gray-600"></div>
                </div>
                <div class="absolute top-0 left-0 ml-2 mt-28 z-10">
                    <div class="border-2 border-lime-500/50 rounded bg-white hover:border-red-500 mb-2">
                        <div class="flex items-center">
                            <input id="track" type="checkbox" value="" class="w-4 h-4 text-lime-500 bg-gray-100 border-gray-300 rounded hidden">
                            <label for="track" class="w-full p-1 text-sm font-medium text-gray-900">
                                <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="15" height="15" x="0" y="0" viewBox="0 0 682.667 682.667" style="enable-background:new 0 0 512 512" xml:space="preserve" class="">
                                    <g>
                                        <defs>
                                            <clipPath id="a" clipPathUnits="userSpaceOnUse">
                                                <path d="M0 512h512V0H0Z" fill="#3f3f46" opacity="1" data-original="#000000" class=""></path>
                                            </clipPath>
                                        </defs>
                                        <g clip-path="url(#a)" transform="matrix(1.33333 0 0 -1.33333 0 682.667)">
                                            <path d="M0 0c-60 90-165 212-165 317 0 90.981 74.019 165 165 165s165-74.019 165-165C165 212 60 90 0 0Z" style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1" transform="translate(256 15)" fill="none" stroke="#3f3f46" stroke-width="30" stroke-linecap="round" stroke-linejoin="round" stroke-miterlimit="10" stroke-dasharray="none" stroke-opacity="" data-original="#000000" opacity="1" class=""></path>
                                            <path d="M0 0c-41.353 0-75 33.647-75 75s33.647 75 75 75 75-33.647 75-75S41.353 0 0 0Z" style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1" transform="translate(256 257)" fill="none" stroke="#3f3f46" stroke-width="30" stroke-linecap="round" stroke-linejoin="round" stroke-miterlimit="10" stroke-dasharray="none" stroke-opacity="" data-original="#000000" opacity="1" class=""></path>
                                        </g>
                                    </g>
                                </svg>
                            </label>
                        </div>
                    </div>
                    <ul id="measure_type" class="items-center w-full flex flex-col gap-2 mb-2">
                        <li id="measure_length" name="measure_length" class="border-2 border-lime-500/50 rounded bg-white hover:border-red-500 measure_length">
                            <div class="flex items-center">
                                <label for="measure_length_lbl" class="w-full p-1 text-sm font-medium text-gray-900">
                                    <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="15" height="15" x="0" y="0" viewBox="0 0 16 16" style="enable-background:new 0 0 512 512" xml:space="preserve" class="">
                                        <g>
                                            <path d="M0 16h3v-3H0zm1-2h1v1H1zM13 0v3h3V0zm2 2h-1V1h1zM4.353 12.355l-.707-.707 2-2 .706.708zM7.354 9.355l-.707-.707 2-2 .706.708zM10.355 6.355l-.707-.707 2-2 .706.708z" fill="#3f3f46" opacity="1" data-original="#000000" class=""></path>
                                        </g>
                                    </svg>
                                </label>
                            </div>
                        </li>
                        <li id="measure_area" name="measure_area" class="border-2 border-lime-500/50 rounded bg-white hover:border-red-500 measure_area">
                            <div class="flex items-center">
                                <label for="measure_area_lbl" class="w-full p-1 text-sm font-medium text-gray-900">
                                    <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="15" height="15" x="0" y="0" viewBox="0 0 24 24" style="enable-background:new 0 0 512 512" xml:space="preserve" class="">
                                        <g transform="matrix(1.3099999999999998,0,0,1.3099999999999998,-3.719999999999997,-3.719999999999997)">
                                            <path fill="#3f3f46" d="M18 20H6a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1v-1a1 1 0 0 1 1-1V6a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h1a1 1 0 0 1 1 1h12a1 1 0 0 1 1-1h1a1 1 0 0 1 1 1v1a1 1 0 0 1-1 1v12a1 1 0 0 1 1 1v1a1 1 0 0 1-1 1h-1a1 1 0 0 1-1-1zm0-1a1 1 0 0 1 1-1V6a1 1 0 0 1-1-1H6a1 1 0 0 1-1 1v12a1 1 0 0 1 1 1zM4 4v1h1V4zm0 15v1h1v-1zM19 4v1h1V4zm0 15v1h1v-1z" opacity="1" data-original="#000000" class=""></path>
                                        </g>
                                    </svg>
                                </label>
                            </div>
                        </li>
                        <li id="measure_trash" name="measure_trash" class="border-2 border-lime-500/50 rounded bg-white hover:border-red-500 measure_trash">
                            <div class="flex items-center">
                                <label for="measure_trash_lbl" class="w-full p-1 text-sm font-medium text-gray-900">
                                    <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="15" height="15" x="0" y="0" viewBox="0 0 409.601 409.601" style="enable-background:new 0 0 512 512" xml:space="preserve" class="">
                                        <g>
                                            <path d="m409.5 395.6-20.6-130.9v-57.1c-.1-23-18.8-41.5-41.8-41.5h-95.2V49.6c0-26-21-47-47-47s-47 21-47 47V166H62.7c-23 0-41.7 18.5-41.8 41.5v57.1L.1 395.5c-.4 2.9.4 5.8 2.3 8s4.7 3.5 7.7 3.5h389.4c5.6 0 10.1-4.5 10.1-10.1 0-.5 0-1-.1-1.3zm-368.6-188c.1-11.9 9.8-21.5 21.8-21.5h105.4c5.5-.1 9.9-4.6 9.9-10.1V49.6c0-14.9 12.1-27 27-27s27 12.1 27 27V176c-.1 5.5 4.3 10 9.9 10.1h105.4c11.9 0 21.7 9.6 21.8 21.5V255H40.9v-47.4zm257 179.4v-46.8c0-5.5-4.5-10-10-10s-10 4.5-10 10V387h-63v-67.6c0-5.5-4.5-10-10-10s-10 4.5-10 10V387h-63v-46.8c0-5.5-4.5-10-10-10s-10 4.5-10 10V387H21.8l17.9-112h330.5l17.9 112h-90.2z" fill="#3f3f46" opacity="1" data-original="#000000" class=""></path>
                                        </g>
                                    </svg>
                                </label>
                            </div>
                        </li>
                    </ul>
                    <div id="info_tool" name="info_tool" class="border-2 border-lime-500/50 rounded bg-white hover:border-red-500 info_tool">
                        <div class="flex items-center">
                            <label for="info_tool_lbl" class="w-full p-1 text-sm font-medium text-gray-900">
                                <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="15" height="15" x="0" y="0" viewBox="0 0 60 60" style="enable-background:new 0 0 512 512" xml:space="preserve" class="">
                                    <g>
                                        <path d="M12.6 44.611a3.945 3.945 0 0 0 3.43 2.779c.138.013.275.02.409.02a3.939 3.939 0 0 0 3.492-2.084L28.9 28.9l16.426-8.97a4 4 0 0 0-.715-7.326L5.207.189A4 4 0 0 0 .189 5.207zM2.591 2.59a1.97 1.97 0 0 1 1.4-.59 2.021 2.021 0 0 1 .614.1L44.01 14.512a2 2 0 0 1 .357 3.663l-16.026 8.751-15.735-15.734a1 1 0 0 0-1.414 1.414L26.927 28.34l-8.752 16.027a2 2 0 0 1-3.662-.357L2.1 4.605a1.968 1.968 0 0 1 .491-2.015z" fill="#000000" opacity="1" data-original="#000000" class=""></path>
                                        <path d="M28 44a16 16 0 1 0 16-16 16.019 16.019 0 0 0-16 16zm30 0a14 14 0 1 1-14-14 14.015 14.015 0 0 1 14 14z" fill="#000000" opacity="1" data-original="#000000" class=""></path>
                                        <path d="M47 43a3 3 0 0 0-3-3h-3a3 3 0 0 0 0 6v3a3 3 0 0 0 0 6h6a3 3 0 0 0 0-6zm1 9a1 1 0 0 1-1 1h-6a1 1 0 0 1 0-2h1a1 1 0 0 0 1-1v-5a1 1 0 0 0-1-1h-1a1 1 0 0 1 0-2h3a1 1 0 0 1 1 1v7a1 1 0 0 0 1 1h1a1 1 0 0 1 1 1zM41 35a3 3 0 1 0 3-3 3 3 0 0 0-3 3zm4 0a1 1 0 1 1-1-1 1 1 0 0 1 1 1z" fill="#000000" opacity="1" data-original="#000000" class=""></path>
                                    </g>
                                </svg>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="absolute top-0 right-0 mr-2 mt-2 z-10">
                    <button onclick="layerEditButton()" id="popup-modal" type="button" class="text-gray-900 bg-white border-2 outline-auto border-lime-500/50 focus:border-red-500 font-medium rounded-full text-sm p-2 text-center inline-flex items-center">
                        <svg class="w-5 h-5 text-gray-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 19 20">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2 9.376v.786l8 3.925 8-3.925v-.786M1.994 14.191v.786l8 3.925 8-3.925v-.786M10 1.422 2 5.347l8 3.925 8-3.925-8-3.925Z"></path>
                        </svg>
                        <div id="selected-layer-count" class="absolute inline-flex items-center justify-center w-6 h-6 text-xs font-bold text-white bg-red-500 border-2 border-white rounded-full -top-2 -right-2">0</div>
                    </button>
                    <button onclick="layerLegendButton()" id="popup-modal" type="button" class="text-gray-900 bg-white border-2 outline-auto border-lime-500/50 focus:border-red-500 font-medium rounded-full text-sm p-2 text-center inline-flex items-center">
                        <svg class="w-5 h-5 text-gray-600" xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="512" height="512" x="0" y="0" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><path d="M92.1 24.124c-4.681 0-8.809 2.64-10.777 6.89L27.384 147.73a11.822 11.822 0 0 0 2.768 13.747 11.842 11.842 0 0 0 13.947 1.513L92.1 135.241l48.001 27.747a11.818 11.818 0 0 0 13.938-1.506 11.826 11.826 0 0 0 2.779-13.751L102.875 31.012c-1.966-4.248-6.094-6.888-10.775-6.888zm3.379 97.469c-1.044-.605-2.212-.906-3.379-.906s-2.335.301-3.379.906L41.81 148.711 92.1 39.896l50.292 108.815zM481.123 87.611H214.612a6.754 6.754 0 0 0 0 13.508h266.511a6.754 6.754 0 0 0 0-13.508zM481.123 251.977H214.612a6.754 6.754 0 0 0 0 13.508h266.511a6.754 6.754 0 0 0 0-13.508zM481.123 413.146H214.612a6.754 6.754 0 0 0 0 13.508h266.511a6.754 6.754 0 0 0 0-13.508zM37.875 326.707h108.452c7.58 0 13.749-6.169 13.749-13.749V204.505c0-7.582-6.169-13.751-13.749-13.751H37.875c-7.582 0-13.751 6.169-13.751 13.751v108.452c0 7.581 6.169 13.75 13.751 13.75zm0-122.446h108.452c.132 0 .242.112.242.244l-.241 108.695-108.696-.242zM92.1 487.876c37.482 0 67.976-30.495 67.976-67.976s-30.495-67.976-67.976-67.976-67.976 30.494-67.976 67.976 30.495 67.976 67.976 67.976zm0-122.445c30.035 0 54.469 24.434 54.469 54.469s-24.434 54.469-54.469 54.469-54.469-24.434-54.469-54.469 24.434-54.469 54.469-54.469z" fill="currentColor" opacity="1" data-original="#000000"></path></g></svg>
                        <div id="selected-layer-count" class="absolute inline-flex items-center justify-center w-6 h-6 text-xs font-bold text-white bg-red-500 border-2 border-white rounded-full -top-2 -right-2">0</div>
                    </button>
                </div>

                <div id="layer-edit" class="hidden bg-white p-2 rounded-lg absolute right-0 top-0 mt-12 z-20 h-[calc(100%-220px)] w-56">
                    <div class="h-10 flex items-center justify-center border-b border-gray-200">
                        <div class="flex flex-row items-center">
                            <div class="text-sm font-semibold tracking-wide text-gray-400">{{ trans('display.selected_layers') }}</div>
                        </div>
                    </div>
                    <div class="py-3 flex flex-col gap-2 h-[calc(100%-40px)] overflow-y-auto items-center">
                        <ul id="selected-layers-list" class="py-2 flex flex-col gap-2"></ul>
                    </div>
                    <div x-data="{ open: false }" class="relative">
                        <div @click="open = !open" class="flex p-2 m-2 ml-0 text-xs text-lime-700 rounded-lg bg-lime-50 absolute bottom-0 right-0" role="alert">
                            <svg class="flex-shrink-0 inline w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z" />
                            </svg>
                        </div>
                        <div x-show="open" @click.away="open = false" class="absolute z-50 right-0 bottom-0 mr-12 bg-lime-50 rounded-lg shadow-md text-xs w-40">
                            <div class="p-4 text-lime-700">
                                <span class="font-medium">Нэгж давхаргын дэлгэрэнгүй харах:</span>
                                <ul class="mt-1.5 list-disc list-inside">
                                    <li>Сонгогдсон давхаргууд дундаас нэгж давхаргыг сонгох</li>
                                    <li> Газрын зургын зүүн дээд буланд байрших хамгийн доод талын товч дээр дарах</li>
                                    <li>Газрын зураг дээр дэлгэрэнгүй харах байршлыг сонгон дарах</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="layer-legend-show" class="hidden bg-white p-2 rounded-lg absolute right-0 top-0 mt-12 z-20 h-[calc(100%-60px)] w-80">
                    <div class="h-10 flex items-center justify-center border-b border-gray-200">
                        <div class="flex flex-row items-center">
                            <div class="text-sm font-semibold tracking-wide text-gray-400">Сонгогдсон давхаргын таних тэмдэг</div>
                        </div>
                    </div>
                    <div class="flex flex-col gap-2 h-[calc(100%-40px)] overflow-y-auto items-center">
                        <ul id="selected-layers-legend-list" class="py-2 flex flex-col w-full"></ul>
                    </div>
                    <div x-data="{ open: false }" class="relative">
                        <div @click="open = !open" class="flex p-2 m-2 ml-0 text-xs text-lime-700 rounded-lg bg-lime-50 absolute bottom-0 right-0" role="alert">
                            <svg class="flex-shrink-0 inline w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z" />
                            </svg>
                        </div>
                        <div x-show="open" @click.away="open = false" class="absolute z-50 right-0 bottom-0 mr-12 bg-lime-50 rounded-lg shadow-md text-xs w-40">
                            <div class="p-4 text-lime-700">
                                <span class="font-medium">Нэгж давхаргын дэлгэрэнгүй харах:</span>
                                <ul class="mt-1.5 list-disc list-inside">
                                    <li>Сонгогдсон давхаргууд дундаас нэгж давхаргыг сонгох</li>
                                    <li> Газрын зургын зүүн дээд буланд байрших хамгийн доод талын товч дээр дарах</li>
                                    <li>Газрын зураг дээр дэлгэрэнгүй харах байршлыг сонгон дарах</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="map_selection absolute z-10 bottom-0 left-0 m-2">
                    <div class="image-checkbox">
                        <form action="#" class="flex items-center gap-2">
                            <div class="">
                                <input type="radio" id="image-checkbox4" class="map_select hidden" name="map_select" value="topoMap" checked onClick="changeBaseMap('topoMap');" />
                                <label for="image-checkbox4" class="w-24 h-14 p-1"><img src="images/base_map_logos/topomap.png" title="Topo Map" class="border-4 border-gray-50/50 rounded w-[100%] h-[60px]" /></label>
                            </div>
                            <!-- <div class="">
                                <input type="radio" id="image-checkbox3" class="map_select hidden" name="map_select" value="masterMap" onClick="changeBaseMap('masterMap');" />
                                <label for="image-checkbox3" class="w-24 h-14 p-1"><img src="images/base_map_logos/master_map.png" title="Байр зүйн зураг (1:100000)" class="border-4 border-gray-50/50 rounded w-[100%] h-[60px]" /></label>
                            </div> -->
                            <div class="">
                                <input type="radio" id="image-checkbox2" class="map_select hidden" name="map_select" value="googleMap" onClick="changeBaseMap('googleMap');" />
                                <label for="image-checkbox2" class="w-24 h-14 p-1"><img src="images/base_map_logos/google_map.png" title="Google Map" class="border-4 border-gray-50/50 rounded w-[100%] h-[60px]" /></label>
                            </div>
                            <div class="">
                                <input type="radio" id="image-checkbox1" class="map_select hidden" name="map_select" value="openStreetMap" checked onClick="changeBaseMap('openStreetMap');" />
                                <label for="image-checkbox1" class="w-24 h-14 p-1"><img src="images/base_map_logos/openstreetmap.png" title="Open Street Map" class="border-4 border-gray-50/50 rounded w-[100%] h-[60px]" /></label>
                            </div>
                            <div class="clearfix"></div>
                        </form>
                    </div>
                </div>

                @if(@$user != null)
                <div id="menuContainer" class="resizable_tab absolute bottom-0 w-full h-0 duration-300 bg-gradient-to-r from-lime-700 to-lime-300 rounded-t-lg z-20 overflow-hidden">
                    <div id="resizeHandle" class="resize-handle"></div>
                    <div class="flex items-center font-medium text-md text-white px-4 py-2 justify-between">
                        <div id="display-content" class="flex gap-2 items-center justify-center text-center">
                            <i class=""></i>
                        </div>
                        <button type="button" class="text-gray-400 bg-transparent bg-white rounded-lg text-sm w-8 h-8 ml-auto inline-flex justify-center items-center close-button" data-target="menuContainer">
                            <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                            </svg>
                        </button>
                        <!-- <button class="font-semibold bg-white rounded-full p-3 text-gray-600 text-lg cursor-pointer close-button" data-target="menuContainer">&times;</button> -->
                    </div>
                    <div id="contentOrLoading" class="overflow-auto h-full mx-4 my-0">
                        <div id="loadingIndicator" class="flex mt-20 justify-center">
                            <div role="status">
                                <svg aria-hidden="true" class="w-8 h-8 text-gray-200 animate-spin fill-lime-600" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z" fill="currentColor" />
                                    <path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" fill="currentFill" />
                                </svg>
                                <span class="sr-only">Loading...</span>
                            </div>
                        </div>
                        <div id="dynamicContent" class="pb-16">

                        </div>
                    </div>
                </div>
                <div id="map-tooltip" class="map-tooltip" style="position: absolute; display: none; z-index: 5;"></div>
                @endif
                <div id="mappopup" class="ol-popup" style="overflow-y: scroll;">
                    <a href="#" id="mappopup-closer" class="ol-popup-closer"></a>
                    <div id="mappopup-content"></div>
                </div>
            </div>
        </div>
        @include('footer')
    </div>
</body>

{{-- resizable tab --}}
<link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<script src="//code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="//code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">

<script>
    var pointVectorSources = [];

    var tabPane = document.querySelector(".resizable_tab");
    var gutter = document.querySelector(".resize-handle");

    function resizer(e) {
        window.addEventListener('mousemove', mousemove);
        window.addEventListener('mouseup', mouseup);

        let prevX = e.y;
        const tabPanel = tabPane.getBoundingClientRect();

        function mousemove(e) {
            let newX = prevX - e.y;
            tabPane.style.height = tabPanel.height + newX + "px";
        }

        function mouseup() {
            window.removeEventListener('mousemove', mousemove);
            window.removeEventListener('mouseup', mouseup);

        }
    }

    if(gutter !== null){
        gutter.addEventListener('mousedown', resizer);
    }
</script>
<script>
    // Get all menu buttons and the close button
    const menuButtons = document.querySelectorAll('.menu-item');
    const closeButton = document.querySelector('.close-button');

    // Get the shared menu container
    const menuContainer = document.getElementById('menuContainer');

    // Add click event listeners to show/hide the shared menu
    menuButtons.forEach(menuButton => {
        menuButton.addEventListener('click', () => {
            const childWithDataAttribute = menuButton.querySelector('[data-custom-content-height]');

            if (childWithDataAttribute) {
                const dataFolderValue = childWithDataAttribute.getAttribute('data-custom-content-height');
                if (dataFolderValue) {
                    menuContainer.style.height = dataFolderValue;
                    const dynamicAttribute = menuContainer.querySelector('#contentOrLoading');
                    dynamicAttribute.classList.remove('h-80');
                    dynamicAttribute.style.height = '100%';
                    menuContainer.classList.remove('hidden');
                    return;
                }
            }
            menuContainer.style.height = '384px';
            menuContainer.classList.remove('hidden');
        });
    });

    if (closeButton) {
        closeButton.addEventListener('click', () => {
            menuContainer.style.height = '0';
            menuContainer.classList.add('hidden');
        });
    }
</script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.0/jquery.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
<script>
    var egazar_url = "{{Config::get('services.base_urls.egazar_url')}}";
    var geoserver_url = "{{Config::get('app.geoserver')}}";
    var geoserver_sub_url = "{{Config::get('services.base_urls.geoserver_sub_url')}}";
</script>
{{-- <script src="https://cdn.rawgit.com/openlayers/openlayers.github.io/master/en/v6.5.0/build/ol.js"></script> --}}
<script src="https://cdn.jsdelivr.net/npm/ol@v9.2.1/dist/ol.js"></script>
{{-- <script src="/js/plugins/ol/ol.js"></script> --}}
<script src="/js/map/baselayers.js"></script>
<script src="/js/map/sidebar.js"></script>
<script src="/js/map/map_select_layer.js"></script>
<script src="/js/map/map_measure.js"></script>
<script src="/js/map/map_geolocation.js"></script>

<!-- layer edit script -->
<script>
    $(document).ready(function() {
        // Make the list sortable
        $("#selected-layers-list").sortable({
            axis: 'y', // Allow sorting only in the vertical direction
            placeholder: "bg-white p-1.5", // Style for the placeholder while dragging
            stop: function(event, ui) {
                // Array to store the values of list items
                var itemValues = [];
                var index_i = 1;
                // Loop through each list item
                $('#selected-layers-list li').each(function() {
                    // Get the text (or any other attribute/value) of the item
                    var itemValue = $(this).data('layername'); // or .attr('value') if your items have a 'value' attribute

                    if (typeof itemValue !== "undefined" && itemValue != undefined) {
                        itemValues.push(itemValue);

                        map.getLayers().forEach(function(layer) {
                            if (typeof layer !== "undefined" && (layer.get("name") != undefined) & (layer.get("name") === itemValue)) {
                                layer.setZIndex(index_i);
                            }
                        });

                        index_i++;
                    }
                });
                // Do something with itemValues, like logging or sending to server
                console.log(itemValues);
            }
        });
    });

    var layer_edit_container = document.getElementById("layer-edit");
    var layer_legend_container = document.getElementById("layer-legend-show");


    function layerEditButton() {
        if (layer_edit_container.style.display === "block") {
            layer_edit_container.style.display = "none"; 
        } else {
            layer_edit_container.style.display = "block";
            layer_legend_container.style.display = "none";
        }
    }

    function layerLegendButton() {
        if (layer_legend_container.style.display === "block") {
            layer_legend_container.style.display = "none";
        } else {
            layer_legend_container.style.display = "block";
            layer_edit_container.style.display = "none";
        }
    }


    $(document).ready(function() {
        $('.opacity-slider1').on("change", function() {
            console.log("Slider value changed:", $(this).val());
            $('#slider-value').html($(this).val());
            $('.wrapper img').css({
                'opacity': $(this).val()
            });
        });
    });
    console.log()
</script>

</html>