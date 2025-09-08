<aside id="default-sidebar" class="fixed top-0 left-0 z-40 w-80 h-screen transition-transform -translate-x-full sm:translate-x-0" aria-label="Sidebar">
    <div class="kt_modal_backdrop hidden fixed inset-0 bg-black bg-opacity-50 z-40"></div>
    <div class="h-full overflow-y-auto bg-white border-r">
        <div class="overflow-hidden flex-grow h-[100%]">
            <div class="flex flex-col space-y-1 h-full">
                <div class="px-4 py-1">
                    <ul class="flex -mb-px text-sm font-medium text-center" id="myTab" data-tabs-toggle="#myTabContent" role="tablist">
                        <li class="mr-2" role="presentation">
                            <button class="inline-block p-4 border-b-2" id="layer-tab" data-tabs-target="#layer" type="button" role="tab" aria-controls="layer" aria-selected="false">
                                <div class="text-sm font-semibold tracking-wide text-gray-900 flex">
                                    <svg class="w-5 h-5 text-lime-700 mr-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 19 20">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2 9.376v.786l8 3.925 8-3.925v-.786M1.994 14.191v.786l8 3.925 8-3.925v-.786M10 1.422 2 5.347l8 3.925 8-3.925-8-3.925Z" />
                                    </svg>{{ trans('display.layer') }}
                                </div>
                            </button>
                        </li>
                        @if(@$user != null)
                        <li class="mr-2" role="presentation">
                            <button class="inline-block p-4 border-b-2" id="menu-tab" data-tabs-target="#menu" type="button" role="tab" aria-controls="menu" aria-selected="false">
                                <div class="text-sm font-semibold tracking-wide text-gray-900 flex">
                                    <svg class="w-5 h-5 text-lime-700 mr-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 17 10">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-width="1.5" d="M6 1h10M6 5h10M6 9h10M1.49 1h.01m-.01 4h.01m-.01 4h.01" />
                                    </svg>{{ trans('display.general_menu') }}
                                </div>
                            </button>
                        </li>
                        @endif
                    </ul>
                </div>
                <div id="myTabContent" class="h-[calc(100%-65px)] overflow-y-auto">
                    <div class="hidden" id="layer" role="tabpanel" aria-labelledby="layer-tab">
                        <div class="w-full px-3 space-y-3" id="accordion-open" data-accordion="open" data-active-classes="text-lime-700" data-inactive-classes="text-lime-600">
                            <div class="px-4 py-2">
                                <div class="flex flex-row items-center">
                                    <div class="text-sm font-semibold tracking-wide text-gray-400">{{ trans('display.base_layers') }}</div>
                                </div>
                            </div>
                            @if(@$layers != null)
                                @foreach(@$layers->where('parent_id', null)->sortBy('order_no') as $value)
                                <h2 id="accordion-open-heading-parent-{{$value->id}}">
                                    <button type="button" class="relative flex gap-2 justify-between items-center w-full block px-4 py-2 text-sm accordion font-medium focus:outline-none hover:bg-lime-700/10 hover:rounded-lg text-lime-700 border-b border-gray-300" data-accordion-target="#accordion-open-body-parent-{{$value->id}}" aria-expanded="false" aria-controls="accordion-open-body-parent-{{$value->id}}">
                                        <div class="flex items-center">
                                            <img src="{{ $value->image64 }}" class="h-5 w-5" alt="Logo">
                                            <span class="text-left ml-3">{{$value->name}}</span>
                                        </div>
                                        <svg data-accordion-icon class="w-2.5 h-2.5 rotate-180 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5 5 1 1 5" />
                                        </svg>
                                    </button>
                                </h2>
                                <div id="accordion-open-body-parent-{{$value->id}}" class="hidden" aria-labelledby="accordion-open-heading-parent-{{$value->id}}">
                                    <div class="">
                                        @if($value->id == 149)
                                            <div id="datacube_date" class="relative p-2">
                                                <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none">
                                                    <svg aria-hidden="true" class="ml-4 w-5 h-5 text-gray-500" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                                        <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path>
                                                    </svg>
                                                </div>
                                                <input id="layers-date" name="layers_date" class="bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-teal-500 focus:border-teal-500 block w-full pl-10 p-2.5" placeholder="Давхаргын огноо сонгох" value="" />
                                            </div>
                                        @endif
                                        <ul class="grid grid-cols-3 gap-2">
                                            @foreach($layers->where('parent_id', '=', $value->id)->sortBy('order_no') as $child_value)
                                            <li class="hover:bg-lime-500/10 check_lbl_layer_{{$child_value->id}} rounded-lg p-1">
                                                <label class="flex flex-col items-center">
                                                    <input type="checkbox" id="check_layer_{{$child_value->id}}" name="layer-type-{{ $child_value->id }}" class="hidden peer p-1.5 rounded-lg show-layer-data" data-layertypeid="{{ $child_value->id }}" data-layername="{{$child_value->geo_layer_name}}" data-groupid="{{ $child_value->parent_id }}" onclick="base_layer_show({{$child_value}})">
                                                    <div class="text-xs text-center hyphens-auto mb-1 line-clamp-1 hover:line-clamp-none" lang="de">{{$child_value->name}}</div>
                                                    <img src="{{ $child_value->image64 }}" class="rounded-lg border-0 shadow w-full" alt="Logo" />
                                                </label>
                                            </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                    @if(@$user != null)
                    <div class="hidden" id="menu" role="tabpanel" aria-labelledby="menu-tab">
                        <div class="h-full px-3 py-4 overflow-y-auto">
                            <div class="toplist">
                                <ul class="space-y-2 font-medium">
                                    @if($menus != null)
                                    @foreach($menus->where('parent_id', null)->sortBy('sort_order') as $value)
                                    @if($value->child_count == 0)
                                    <li class="menu-item" onclick="changeContent('{{ trans('menu.'.$value->name) }}', '{{ $value->menu_icon }}')">
                                        <a data-folder="{{ $value->menu_url }}" data-custom-content-height="{{ $value->custom_content_height }}" data-view="index" class="button flex items-center px-4 py-2 cursor-pointer text-gray-400 rounded-lg border-2 border-white hover:border-2 hover:text-lime-900 hover:border-lime-400 group focus:ring-4 focus:ring-lime-200 focus:outline-none">
                                            {!! $value->menu_icon !!}
                                            <span class="ml-3 text-sm font-medium">{{ trans('menu.'.$value->name) }}</span>
                                        </a>
                                    </li>
                                    @else
                                    <li>
                                        <button type="button" class="flex items-center w-full px-4 py-2 text-base text-gray-400 transition duration-75 rounded-lg group border-2 border-white hover:border-2 hover:text-lime-900 hover:border-lime-400 focus:ring-4 focus:ring-lime-200 focus:outline-none" aria-controls="parent_menu_{{$value->menu_id}}" data-collapse-toggle="parent_menu_{{$value->menu_id}}">
                                            {!! $value->menu_icon !!}
                                            <span class="flex-1 ml-3 text-sm text-left font-medium">{{ trans('menu.'.$value->name) }}</span>
                                            <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 4 4 4-4" />
                                            </svg>
                                        </button>
                                        <ul id="parent_menu_{{$value->menu_id}}" class="hidden py-2 space-y-2">
                                            @foreach($menus->where('parent_id', '=', $value->menu_id)->sortBy('sort_order') as $childValue)
                                            <li class="menu-item" onclick="changeContent('{{ trans('menu.'.$childValue->name) }}', '{{ $childValue->menu_icon }}')">
                                                <a data-folder="{{ $childValue->menu_url }}" data-custom-content-height="{{ $childValue->custom_content_height }}" data-view="index" class="button flex items-center px-4 py-1.5 cursor-pointer text-sm font-medium text-gray-400 transition duration-75 rounded-lg ml-11 group hover:border-2 hover:text-lime-900 hover-border-lime-400 focus:ring-4 focus:ring-lime-200 focus:outline-none">{{ trans('menu.'.$childValue->name) }}</a>
                                            </li>
                                            @endforeach
                                        </ul>
                                    </li>
                                    @endif
                                    @endforeach
                                    @endif
                                </ul>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</aside>
<script>
    var layer_data_cube = "{{Config::get('codelists.codelist.layer_data_cube')}}";

    function changeContent(title, iconClass) {
        const displayContent = document.getElementById('display-content');

        // Create a new <i> element
        const iconElement = document.createElement('i');
        iconElement.className = iconClass; // Set the class

        // Append the icon element and title to the content element
        displayContent.innerHTML = iconClass; // Clear previous content
        displayContent.appendChild(iconElement);
        displayContent.appendChild(document.createTextNode(title));
    }
</script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    var loadingIndicator = $("#loadingIndicator");
    $(document).ready(function() {
        $(".button").click(function() {
            var folder = $(this).data("folder");
            var view = $(this).data("view");
            loadBladeView(folder, view);
        });

        function loadBladeView(folder, view) {
            if (typeof pointVectorSources !== 'undefined' && pointVectorSources !== null && pointVectorSources.length > 0) {
                pointVectorSources.forEach(function(source) {
                    source.clear();
                });
                pointVectorSources = [];
            }

            $("#loadingIndicator").show();
            $("#dynamicContent").html("");
            $.get(folder + '?fullview=true', function(data) {
                $("#loadingIndicator").hide();
                $("#dynamicContent").html(data).show();
            });
        }
    });

    $(document).ready(function() {
        $("#layers-date").datepicker({
            beforeShowDay: function(date) {
                return [date.getDate() == 1 || date.getDate() == 11 || date.getDate() == 21];
            }
        });
    });
</script>