<div class="absolute top-0 right-0 mr-2 mt-2 z-10">
    <button onclick="layerEditButton()" id="popup-modal" type="button" class="text-gray-900 bg-white border-4 outline-auto border-lime-700 font-medium rounded-full text-sm p-1.5 text-center inline-flex items-center">
        <svg class="w-5 h-5 text-gray-900" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 19 20">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2 9.376v.786l8 3.925 8-3.925v-.786M1.994 14.191v.786l8 3.925 8-3.925v-.786M10 1.422 2 5.347l8 3.925 8-3.925-8-3.925Z"></path>
        </svg>
        <div class="absolute inline-flex items-center justify-center w-6 h-6 text-xs font-bold text-white bg-red-500 border-2 border-white rounded-full -top-2 -right-2 dark:border-gray-900">20</div>
    </button>
</div>
<div id="layer-edit" class="hidden bg-white p-2 rounded-lg absolute right-0 top-0 mt-12 z-50 h-[calc(100%-48px)] w-60">
<div class="h-10 flex items-center justify-center border-b border-gray-200">
    <div class="flex flex-row items-center">
        <div  class="text-sm font-semibold tracking-wide text-gray-400">Сонгогдсон давхарга</div>
    </div>
</div>
<div class="py-3 flex flex-col gap-2 h-[calc(100%-40px)] overflow-y-auto">
    <div class="p-2 hover:bg-lime-700/10 rounded-lg flex flex flex-col gap-2">
        <div class="">
            <img src="/images/map.png" class="mb-2 w-full rounded-lg border-2 border-lime-500" alt="Logo" />
            <div class="text-xs text-center">Аймаг, хотын хил, зааг</div>
        </div>
        <div class="flex flex-row gap-4 items-center justify-center">
            <div class="bg-white border-2 outline-auto border-lime-700 rounded-full p-1">
                <svg class="w-4 h-4 text-gray-900" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 20">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.1" d="M1 5h16M7 8v8m4-8v8M7 1h4a1 1 0 0 1 1 1v3H6V2a1 1 0 0 1 1-1ZM3 5h12v13a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V5Z" />
                </svg>
            </div>
            <div>
                <input id="small-range" type="range" min="0" max="100" value="100" class="w-full h-1 mb-6 bg-gray-200 rounded-lg appearance-none cursor-pointer range-sm">
            </div>
            <div class="bg-white border-2 outline-auto border-lime-700 rounded-full p-1">
                <svg class="w-4 h-4 text-gray-900" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 14">
                    <g stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.1">
                        <path d="M10 10a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" />
                        <path d="M10 13c4.97 0 9-2.686 9-6s-4.03-6-9-6-9 2.686-9 6 4.03 6 9 6Z" />
                    </g>
                </svg>
            </div>
        </div>
    </div>
</div>
</div>