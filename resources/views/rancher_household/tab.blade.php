<div class="flex flex-col lg:flex-row gap-2">
    <button type="button" id="back_to_list"
        class="bg-white hover:bg-lime-100 text-lime-700 rounded-lg px-4 py-2 shadow h-10 w-14">
        <div class="flex flex-row align-middle">
            <svg class="w-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd"
                    d="M7.707 14.707a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l2.293 2.293a1 1 0 010 1.414z"
                    clip-rule="evenodd"></path>
            </svg>
        </div>
    </button>
    <form id="main-form" class="p-4 rounded-lg bg-white/60 xl:w-1/3 h-full relative">
        <h1 class="text-lg border-b border-white font-medium pb-2 mb-3">{{ trans('display.household_general_info') }}
        </h1>
        <div class="text-start fv-plugins-bootstrap5 fv-plugins-framework flex flex-col gap-2">
            <div class="flex flex-col gap-2">
                <label for="group_members"
                    class="block text-sm font-medium text-gray-900">{{ trans('display.household_group_head') }}</label>
                <div class="flex flex-row gap-2 items-center">
                    <select id="group_members" name="group_members" requicyan=""
                        class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block p-1.5 w-2/3">
                        <option value="{{ @$rancher->group_name }}" data-selected-member-list="{{ @$member->id }}"
                            selected>{{ @$rancher->group_name }}</option>
                        @foreach ($members as $member)
                            <option value="{{ @$member->id }}" data-member-person-id="{{ @$member->member_person_id }}"
                                data-member-list="{{ @$member->id }}">{{ @$member->getName->name }}
                                {{ @$member->getName->first_name }}
                            </option>
                        @endforeach
                    </select>
                    <select id="head_member_role" name="head_member_role" requicyan=""
                        class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block p-1.5 w-1/3">
                        @foreach ($member_roles as $role)
                            <option value="{{ @$role->id }}"
                                {{ $rancherRole->member_type == $role->id ? 'selected' : '' }}>{{ @$role->name }}
                            </option>
                        @endforeach
                    </select>
                    <button id="member_head_save" type="submit" class="invisible flex justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" version="1.1"
                            xmlns:xlink="http://www.w3.org/1999/xlink" width="20" height="20" x="0" y="0"
                            viewBox="0 0 2.54 2.54" style="enable-background:new 0 0 512 512" xml:space="preserve"
                            fill-rule="evenodd" class="">
                            <g>
                                <circle cx="1.27" cy="1.27" r="1.27" fill="#00ba00" opacity="1"
                                    data-original="#00ba00" class=""></circle>
                                <path fill="#ffffff"
                                    d="M.873 1.89.41 1.391a.17.17 0 0 1 .008-.24.17.17 0 0 1 .24.009l.358.383.567-.53a.17.17 0 0 1 .016-.013l.266-.249a.17.17 0 0 1 .24.008.17.17 0 0 1-.008.24l-.815.76-.283.263-.125-.134z"
                                    opacity="1" data-original="#ffffff"></path>
                            </g>
                        </svg>
                    </button>
                </div>
            </div>
            <div class="flex flex-col gap-2">
                <label for="member" class="block text-sm font-medium text-gray-900">Гишүүн нэмэх</label>
                <div id="rancher_household_add_member_form" class="flex flex-row gap-2 items-center">
                    <input type="hidden" name="member_person_id" id="member_person_id" value="">
                    <input type="hidden" name="member_group_id" id="member_group_id" value="{{ $rancher->id }}">
                    <input type="text" id="member" name="member"
                        class="typeahead bg-white shadow border-0 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block p-1.5 w-full"
                        placeholder="Регистр хайх" value="">
                    <select id="add_member_role" name="add_member_role" requicyan=""
                        class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block p-1.5 w-1/3">
                        @foreach ($member_roles as $role)
                            <option value="{{ @$role->id }}">{{ @$role->name }}</option>
                        @endforeach
                    </select>
                    <button id="add_member" type="submit" class="flex justify-center">
                        <svg class="text-gray-900" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="20"
                            height="20" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M9.546.5a9.5 9.5 0 1 0 9.5 9.5 9.51 9.51 0 0 0-9.5-9.5ZM13.788 11h-3.242v3.242a1 1 0 1 1-2 0V11H5.304a1 1 0 0 1 0-2h3.242V5.758a1 1 0 0 1 2 0V9h3.242a1 1 0 1 1 0 2Z" />
                        </svg>
                    </button>
                </div>
            </div>
            <div class="flex flex-col gap-2">
                <label for="member"
                    class="block text-sm font-medium text-gray-900">{{ trans('display.member') }}</label>
                <div class="memberAppend flex flex-col gap-2">
                    @forelse($members as $member)
                        <div class="member-entry flex flex-row gap-2">
                            <input type="text" disabled
                                value="{{ @$member->getName->name }} {{ @$member->getName->first_name }}"
                                class="bg-white shadow border-0 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block p-1.5 w-2/3">
                            <select id="member_role" name="member_role" requicyan="" disabled
                                class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block p-1.5 w-1/3">
                                @foreach ($member_roles as $role)
                                    <option value="{{ @$role->id }}"
                                        {{ $member->member_type == $role->id ? 'selected' : '' }}>
                                        {{ @$role->name }}
                                    </option>
                                @endforeach
                            </select>
                            <button class="remove_member" data-member-id="{{ $member->id }}">
                                <svg xmlns="http://www.w3.org/2000/svg" version="1.1"
                                    xmlns:xlink="http://www.w3.org/1999/xlink" width="20" height="20" x="0"
                                    y="0" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512"
                                    xml:space="preserve" class="">
                                    <g>
                                        <path
                                            d="M256 0C114.836 0 0 114.836 0 256s114.836 256 256 256 256-114.836 256-256S397.164 0 256 0zm112 277.332H144c-11.777 0-21.332-9.555-21.332-21.332s9.555-21.332 21.332-21.332h224c11.777 0 21.332 9.555 21.332 21.332s-9.555 21.332-21.332 21.332zm0 0"
                                            fill="#000000" opacity="1" data-original="#000000" class="">
                                        </path>
                                    </g>
                                </svg>
                            </button>
                        </div>
                    @empty
                        <div class="no_members_message text-gray-900 text-sm">
                            {{ trans('display.no_members') }}
                        </div>
                    @endforelse
                </div>
            </div>
            <button type="button" id="close" class="hidden" data-modal-toggle="">
                <span class="sr-only">Close modal</span>
            </button>
        </div>
    </form>
    <div class="p-4 rounded-lg bg-white/60 xl:w-1/3">
        <h1 class="text-lg border-b border-white font-medium pb-2 font-medium mb-3">
            {{ trans('display.household_location') }}</h1>
        <form id="add-season-form" class="flex justify-between gap-2 mb-2 items-center">
            <h1 class="font-medium text-sm whitespace-nowrap">{{ trans('display.add_season') }} :</h1>
            <select id="location-year" name="location-year"
                class="block w-full p-1.5 text-sm text-gray-900 border-0 shadow rounded-lg bg-white focus:ring-lime-500 focus:border-lime-500">
                <option selected>{{ trans('display.select_year') }}</option>
            </select>
            <select id="location-season" name="location-season"
                class="block w-full p-1.5 text-sm text-gray-900 border-0 shadow rounded-lg bg-white focus:ring-lime-500 focus:border-lime-500">
                <option selected>{{ trans('display.select_season') }}</option>
                @foreach ($seasons as $season)
                    <option value="{{ $season->id }}">{{ $season->name }}</option>
                @endforeach
            </select>
            <button type="button" id="add_season" class="">
                <svg class="w-5 h-5 text-gray-900" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                    fill="currentColor" viewBox="0 0 20 20">
                    <path
                        d="M9.546.5a9.5 9.5 0 1 0 9.5 9.5 9.51 9.51 0 0 0-9.5-9.5ZM13.788 11h-3.242v3.242a1 1 0 1 1-2 0V11H5.304a1 1 0 0 1 0-2h3.242V5.758a1 1 0 0 1 2 0V9h3.242a1 1 0 1 1 0 2Z" />
                </svg>
            </button>
        </form>
        <div>
            <div class="relative overflow-x-auto shadow-md rounded-lg">
                <table id="rancher_household_season_table" class="w-full text-sm text-left text-gray-500">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3">{{ trans('display.general_no') }}</th>
                            <th scope="col" class="px-6 py-3">{{ trans('display.general_no') }}</th>
                            <th scope="col" class="px-6 py-3">{{ trans('display.general_year') }}</th>
                            <th scope="col" class="px-6 py-3">{{ trans('display.general_season') }}</th>
                            <th scope="col" class="px-6 py-3">{{ trans('display.address') }}</th>
                            <th scope="col" class="px-6 py-3">{{ trans('display.action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="p-4 rounded-lg bg-white/60 xl:w-1/3">
        <h1 class="text-lg border-b border-white font-medium pb-2 font-medium mb-3">
            {{ trans('display.household_livestock_number') }}</h1>
        <div class="flex justify-between mb-2">
            <div class="flex flex-row gap-2">
                <select id="select-livestock-year" name="select-livestock-year"
                    class="max-w-fit font-normal block pr-7 py-1.5 pl-5 text-sm rounded-lg border-0 bg-white shadow focus:ring-lime-500 focus:border-lime-500">
                    @if ($livestock_years->isEmpty())
                        <option selected value="{{ $last_livestock_year }}">{{ $last_livestock_year }}</option>
                    @else
                        @foreach ($livestock_years as $livestock)
                            <option value="{{ $livestock->current_year }}"
                                {{ $livestock->current_year == $last_livestock_year ? 'selected' : '' }}>
                                {{ $livestock->current_year }}
                            </option>
                        @endforeach
                    @endif
                </select>
                <button type="submit" id="search-button-livestock"
                    class="bg-white p-2 rounded-lg hover:bg-lime-400 shadow" data-kt-menu-dismiss="true"
                    data-kt-permission-type-table-filter="filter">
                    <svg class="w-5 h-5 text-gray-500" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20"
                        xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd"
                            d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                            clip-rule="evenodd"></path>
                    </svg>
                </button>
            </div>
            <div>
                <button id="updateLivestock"
                    class="bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-1.5 text-center inline-flex items-center whitespace-nowrap"
                    type="button">{{ trans('display.general_update') }}</button>
                <div id="livestock_container"></div>
                <div class="kt_modal_backdrop hidden fixed inset-0 bg-black bg-opacity-50 z-40"></div>
                <div id="kt_modal_update_livestock" tabindex="-1" aria-hidden="true"
                    class="hidden overflow-y-auto overflow-x-hidden fixed inset-0 z-50 w-full h-full flex justify-center items-center">
                    <div class="relative p-4 w-full max-w-md h-full md:h-auto">
                        <div class="relative bg-white rounded-xl shadow">
                            <button id="close" type="button"
                                class="absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center">
                                <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd"
                                        d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                        clip-rule="evenodd"></path>
                                </svg>
                                <span class="sr-only">Close modal</span>
                            </button>
                            <div class="p-0" id="fmodal">
                            </div>
                        </div>
                    </div>
                </div>
                <div id="kt_modal_add_household_location" tabindex="-1" aria-hidden="true"
                    class="hidden overflow-y-auto overflow-x-hidden fixed inset-0 z-50 w-full h-full flex justify-center items-center">
                    <div class="relative p-4 w-full max-w-md m-auto">
                        <div class="relative bg-white rounded-xl shadow">
                            <button onclick="hide()" id="close" type="button"
                                class="absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center">
                                <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd"
                                        d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                        clip-rule="evenodd"></path>
                                </svg>
                                <span class="sr-only">Close modal</span>
                            </button>
                            <div class="p-0" id="fmodal_location">
                                <h3
                                    class="p-2 pt-4 mb-2 rounded-t-lg items-center text-center text-xl font-medium text-white bg-gradient-to-r from-lime-700 to-lime-300">
                                    {{ trans('display.save_coordinate') }}</h3>
                                <div class="space-y-3 form px-6 pb-6" id="kt_modal_add_location" action="#"
                                    method="POST">
                                    <div class="fv-row">
                                        <label for="rancher_x_coordinate"
                                            class="block mb-2 text-sm font-medium text-gray-900">{{ trans('display.x_coordinate') }}</label>
                                        <input autocomplete="off" value="" name="x_coordinate"
                                            id="rancher_x_coordinate"
                                            placeholder="{{ trans('display.x_coordinate') }}" required=""
                                            class="bg-gray-50 border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5">
                                    </div>
                                    <div class="fv-row">
                                        <label for="rancher_y_coordinate"
                                            class="block mb-2 text-sm font-medium text-gray-900">{{ trans('display.y_coordinate') }}</label>
                                        <input autocomplete="off" name="y_coordinate" id="rancher_y_coordinate"
                                            placeholder="{{ trans('display.y_coordinate') }}" required=""
                                            value=""
                                            class="bg-gray-50 border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5">
                                    </div>
                                    <div class="flex gap-2 items-center">
                                        <button type="reset" onclick="hide()" id="reset-button"
                                            class=" w-1/2 text-lime-700 bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                                            <span class="indicator-label">{{ trans('display.cancel') }}</span>
                                        </button>
                                        <button type="submit" id="submit-button" onclick="saveLocationPoint()"
                                            class="w-1/2 text-white bg-gradient-to-r from-lime-700 to-lime-300 shadow font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                                            <span class="indicator-label">{{ trans('display.submit') }}</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <form id="livestock-form" class="text-start fv-plugins-bootstrap5 fv-plugins-framework">
            <div class="relative overflow-x-auto shadow-md rounded-lg">
                <table id="livestock_table" class="min-w-full leading-normal">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3">{{ trans('display.general_no') }}</th>
                            <th scope="col" class="px-6 py-3"></th>
                            <th
                                class="px-2 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider rounded-tl-lg">
                                {{ trans('display.livestock_type') }}</th>
                            <th
                                class="px-2 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider rounded-tr-lg">
                                {{ trans('display.household_livestock_number') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
            <button type="button" id="close" class="hidden" data-modal-toggle="">
                <span class="sr-only">Close modal</span>
            </button>
        </form>
    </div>
    <div>
        <input type="hidden" id="geojson_parcel" name="geojson_parcel" value="98765" />
        <input type="hidden" id="geojson_building" name="geojson_building" value="000" />
        <input type="hidden" id="parcel_id" name="parcel_id" value="12" />
        <input type="hidden" id="current_date" value="{{ Carbon\Carbon::now()->format('Y-m-d') }}" />
        <input type="hidden" id="app_right_type" value="1234" />
        <input type="hidden" id="title" value="{{ @$title }}" />
        <!-- <label class="control-label">{{ trans('display.address_information') }}: {{ @$parcel->au1_name }}-{{ @$parcel->au2_name }} {{ @$parcel->address_streetname }} {{ @$parcel->address_khashaa }}</label> -->
        <input type="hidden" id="parcel_au1" name="parcel_au1" value="1234" />
        <input type="hidden" id="parcel_au2" name="parcel_au2" value="555}" />
        <input type="hidden" id="parcel_au3" name="parcel_au3" value="666" />
        <input type="hidden" id="parcel_street" name="parcel_street" value="888" />
        <input type="hidden" id="parcel_khashaa" name="parcel_khashaa" value="9999" />
        <!-- <input type="hidden" id="parcel_khashaa" name="parcel_khashaa" value="{{ @$parcel->zip_code }}"/> -->
        <input type="hidden" id="old_parcel_street" name="old_parcel_street" value="111" />
        <input type="hidden" id="old_parcel_khashaa" name="old_parcel_khashaa" value="789" />
        <input type="hidden" id="cadastre_area" name="cadastre_area" value="6666" />
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/typeahead.js/0.11.1/typeahead.bundle.min.js"></script>
<script src="/js/plugins/datatables/media/js/jquery.dataTables.min.js"></script>
<script src="http://ajax.aspnetcdn.com/ajax/jquery.validate/1.11.1/jquery.validate.min.js"></script>
<script src="/js/map/map_measure.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.3.2/jspdf.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/1.3.3/FileSaver.min.js"></script>


<!-- <script src="/js/pdfmake/pdfmake.js.map"></script> -->
<!-- <script src="/js/pdfmake/pdfmake.min.js.map"></script> -->
<script src="/js/pdfmake/pdfmake.js"></script>
<script src="/js/pdfmake/vfs_fonts.js"></script>



<script>
    //back to prev tab
    $("#back_to_list").on("click", function() {
        $.ajax({
            url: '/household/registration/general',
            type: 'GET',
            success: function(response) {
                $('#rancher_household_container').html(response);
            },
            error: function(error) {
                console.log("Error:", error);
            }
        });

    });

    //popup show, hide
    var backdrop = $('.kt_modal_backdrop');
    var livestock_modal = $('#kt_modal_update_livestock');
    var location_modal = $('#kt_modal_add_household_location');

    $(document).on('click', '#close', function() {
        toggleModal(false, livestock_modal, backdrop);
    });

    function hide() {
        toggleModal(false, location_modal, backdrop);
    }

    var rancherSeasonDatatable;
    var memberId = $("#member_group_id").val();

    rancherSeasonDatatable = $("#rancher_household_season_table").DataTable({
        processing: true,
        serverSide: true,
        deferRender: true,
        autoWidth: false,
        responsive: true,
        lengthChange: false,
        filter: false,
        dataType: 'json',
        paginationType: "simple_numbers",
        info: false,
        language: {
            "emptyTable": "{{ trans('display.table_empty_table') }}",
            "infoEmpty": "{{ trans('display.table_no_result') }}",
            "infoFiltered": "{{ trans('display.table_sorted_from') }}",
            "infoThousands": ",",
            "loadingRecords": "{{ trans('display.table_loading') }}",
            "processing": "{{ trans('display.table_processing') }}",
            "search": "{{ trans('display.table_search') }}",
            "zeroRecords": "{{ trans('display.table_zero_record') }}",
            "paginate": {
                "next": "{{ trans('display.table_next') }}",
                "previous": "{{ trans('display.table_previous') }}"
            },
            "aria": {}
        },
        ajax: {

            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            url: '/household/datalist/season',
            dataType: "JSON",
            type: 'POST',
            data: {
                id: memberId,
            }
        },
        columns: [{
            data: 'id',
            visible: false
        }, {
            data: null,
            render: function(data, type, row, meta) {
                return meta.row + meta.settings._iDisplayStart + 1;
            },
            width: "30px"
        }, {
            data: 'current_year',
            defaultValue: ''
        }, {
            data: 'season',
            defaultValue: ''
        }, {
            data: 'action_show',
            defaultValue: ''
        }, {
            data: 'action_delete',
            defaultValue: ''
        }],
        columnDefs: [{
            searchable: false,
            orderable: false,
            targets: [1, 3, 4, 5]
        }, {
            class: "text-center",
            targets: [1, 4]
        }, {
            class: "text-left",
            targets: [2]
        }, {
            class: "text-center",
            targets: [3]
        }, {
            class: "text-left",
            targets: [4]
        }, ],

    });
</script>

<script>
    var livestockDatatable;
    var l_year = $("#select-livestock-year").val();

    var memberId = $("#member_group_id").val();

    var horseCode = @json(config('codelists.codelist')['horse']);
    var cattleCode = @json(config('codelists.codelist')['cattle']);
    var camelCode = @json(config('codelists.codelist')['camel']);
    var sheepCode = @json(config('codelists.codelist')['sheep']);
    var goatCode = @json(config('codelists.codelist')['goat']);

    livestockDatatable = $("#livestock_table").DataTable({
        processing: true,
        serverSide: true,
        deferRender: true,
        autoWidth: false,
        responsive: true,
        lengthChange: false,
        filter: false,
        dataType: 'json',
        paging: false,
        info: false,
        language: {
            "emptyTable": "{{ trans('display.table_empty_table') }}",
            "info": "{{ trans('display.table_info') }}",
            "infoEmpty": "{{ trans('display.table_no_result') }}",
            "infoFiltered": "{{ trans('display.table_sorted_from') }}",
            "infoThousands": ",",
            "loadingRecords": "{{ trans('display.table_loading') }}",
            "processing": "{{ trans('display.table_processing') }}",
            "search": "{{ trans('display.table_search') }}",
            "zeroRecords": "{{ trans('display.table_zero_record') }}",
            "aria": {}
        },
        ajax: {
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            url: '/household/datalist/livestock',
            dataType: "JSON",
            type: 'POST',
            data: function(d) {
                d.livestock_member_id = $("#member_group_id").val();
                d.livestock_year = $("#select-livestock-year").val()
            },
        },
        columns: [{
            data: 'order_no',
            visible: false
        }, {
            data: 'live_stock_type',
            width: '50px',
            render: function(data, type, row, meta) {
                if (data == horseCode) {
                    return '<svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="30" height="30" x="0" y="0" viewBox="0 0 162.136 162.136" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><path fill="#c3c3c3" d="M141.223 156.808c-3.25.229-6.333 1.123-9.547-.223.665-2.153 1.238-4.256 1.975-6.297.691-1.93 1.523-3.783.93-5.921-.132-.482.025-1.087.168-1.604 1-3.545.573-7.135.411-10.725-.224-5.16-1.493-10.034-3.388-14.808-.34-.868-.319-2.042-.056-2.956.528-1.812.33-3.493-.01-5.296-.854-4.494-2.311-8.79-3.95-13.025-.874-2.254-2.042-4.397-3.174-6.804-1.214 1.27-1.6 2.681-1.966 4.194-1.056 4.423.468 8.348 2.214 12.223.838 1.858 1.854 3.641 2.737 5.479.33.696.792 1.483.736 2.194-.224 2.854-.056 5.713-.573 8.571-.508 2.757-.569 5.596-.752 8.404-.102 1.563.371 3.296-.152 4.677-1.178 3.148.198 6.175-.066 9.236-.07.844-.152 1.687-.192 2.128-1.336.884-2.423 1.468-3.347 2.234-1.32 1.106-1.793 2.376-.898 4.144 1 2.001-.193 4.134-2.361 4.266-2.504.157-5.022.01-7.531-.041-.264-.005-.533-.264-1.021-.527.939-2.107 1.874-4.104 3.321-5.881 1.468-1.808 3.021-3.605 4.118-5.637.741-1.386.935-3.148 1.046-4.763.31-4.362.568-8.734.594-13.106.011-1.757-.518-3.55-1.021-5.266a90.617 90.617 0 0 0-2.584-7.566c-.676-1.736-1.366-3.545-2.453-5.037-1.98-2.722-3.133-5.748-4.194-8.887-.746-2.209-1.833-4.296-2.783-6.438-.223-.498-.508-.976-.767-1.458-.274.193-.554.387-.827.574.223.67-2.255.843-4.007 1.366-4.372 1.3-8.882 1.873-13.451 1.904-2.199.01-4.397-.021-6.594.07-2.216.092-2.508.498-2.549 2.712-.109 6.662-.302 13.319-.333 19.982-.016 2.736.307 5.469.447 8.2.03.63.104 1.325-.125 1.869-1.607 3.864-.625 7.733-.104 11.593.229 1.701.655 3.377 1.031 5.048.368 1.65-.104 3.143-.952 4.483-1.097 1.747-1.186 3.372.188 4.967 1.609 1.879.721 4.062.696 6.113-.005.315-.889.889-1.379.899-3.121.076-6.243.086-9.364.005-1.364-.036-1.722-.635-1.15-1.828 1.244-2.59 1.851-5.454 3.707-7.79.927-1.157 1.3-2.63 1.181-4.215-.076-.995.063-2.036.297-3.006 1.076-4.453.446-8.896.01-13.34-.051-.522-.333-1.046-.591-1.523-1.988-3.661-2.311-7.541-1.925-11.628.213-2.229-.048-4.54-.337-6.785-.495-3.808-1.12-7.602-1.815-11.374-.203-1.092-.843-2.107-1.28-3.148-.175.021-.353.046-.526.065-.259 1.275-.69 2.55-.744 3.834-.195 4.688-.279 9.385-.388 14.082-.016.619.119 1.249.099 1.879-.083 2.569-.271 5.139-.292 7.713-.041 5.551.016 11.105-.015 16.656-.01 1.549-.089 3.112-.333 4.636-.094.609-.645 1.203-1.112 1.676-1.863 1.904-3.179 3.899-1.711 6.657.576 1.087-.125 1.971-.353 3.001-.688 3.026-2.808 2.61-4.885 2.601-1.724 0-3.455.02-5.177-.051-.734-.036-1.458-.27-2.615-.503.612-.98 1.023-1.59 1.386-2.225 1.562-2.712 3.042-5.459 5.279-7.729 1.582-1.6 2.117-3.61 2.531-5.886.823-4.534.744-9.059.759-13.599.007-.7.033-1.442-.165-2.103-1.254-4.123-1.211-8.363-1.216-12.593-.005-4.646-1.211-9.115-3.125-13.183-1.81-3.85-2.465-7.724-2.734-11.821-.053-.772-.442-1.727-1.005-2.245-3.316-3.066-4.854-7.073-6-11.26-.254-.925-.119-2.029.104-2.988 1.003-4.37 1.939-8.732 1.429-13.256-.051-.462 0-.958-.134-1.394a92.094 92.094 0 0 0-8.191-18.443c-.061-.045-.165-.061-.488-.223-4.717 2.204-9.595 4.494-14.472 6.764-1.051.49-1.678 1.234-2.115 2.351-1.503 3.834-5.119 4.697-8.32 2.098-3.506-2.841-4.352-7.267-2.471-11.396 1.768-3.867 3.806-7.548 6.267-11.021.972-1.374 1.653-3.049 1.143-4.669-.914-2.907.396-5.228 1.612-7.566.937-1.8 2.147-3.458 3.283-5.238-1.432-3.425-3.844-6.675-2.991-11.318 2.823 2.739 5.299 5.142 7.794 7.566l2.501-.917c.227-2.436.45-4.823.694-7.392 1.78.729 2.387 2.107 3.016 3.532.912 2.059 1.935 4.07 2.813 5.901 1.562 0 2.768-.203 3.87.048 1.98.442 3.712 1.257 5.06 3.067 1.072 1.439 2.734 2.531 4.309 3.483a291.292 291.292 0 0 1 10.085 6.396c5.406 3.583 9.29 8.257 12.525 13.686.427.718.978 1.571 1.681 1.879 2.833 1.231 4.72 3.598 6.967 5.522 3.265 2.786 6.743 3.951 11.191 3.349 4.9-.668 9.359-2.58 14.056-3.775 4.154-1.057 8.344-1.326 12.563-.749 3.25.441 6.022 2.12 8.774 3.821 1.509.932 3.148 1.835 4.854 2.227 5.302 1.216 8.861 4.456 11.319 9.109 4.326 8.193 6.703 17.05 8.703 26.018.102.446.143.949.051 1.391-.497 2.529-1.086 5.043-.589 7.775-.279-.366-.554-.727-1.03-1.366.157 5.758.305 11.253.457 16.747l-.427.03-.259-2.813h-.336c0 .895-.005 1.788 0 2.682.025 2.787-.213 5.616.193 8.348.213 1.453-1.355 1.229-1.229 2.158.102.701.675 1.407.578 2.047-.162 1.106-1.025 1.32-2.143 1.224-1.285-.106-2.422-.086-2.193-1.899-.503.523-.868 1.184-1.376 1.336-.442.132-1.057-.325-1.61-.528-.233.3-.502.65-.863 1.107-.223-.457-.35-.731-.492-1.006-.106.061-.284.111-.31.203-.482 1.63-1.193 3.234-1.351 4.896-.3 3.188-.442 6.408-.341 9.607.051 1.67.635 3.361 1.198 4.966.752 2.133.691 4.175-.259 6.175-.808 1.706-.884 3.22.411 4.799 1.247 1.515.979 3.358.593 5.415zm8.632-54.406c.092 0 .193-.01.284-.01v-8.724c-.091 0-.192 0-.284.01v8.724z" opacity="1" data-original="#000000" class=""></path></g></svg>';
                } else if (data == cattleCode) {
                    return '<svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="30" height="30" x="0" y="0" viewBox="0 0 475.695 475.696" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><path fill="#c3c3c3" d="m473.006 155.496-51.252-53.468 22.307-14.227 1.302-11.088-10.347-.617-26.834 19.301-33.485.029-20.498-12.516-7.342 1.499.108 8.137 13.213 14.634-1.742 7.687-155.498 16.723-161.069-4.498-17.357 7.276-12.785 16.246-6.578 38-1.162 27.316L0 241.437l1.096 25.405 4.484.917 6.518-7.176 5.299-23.837-4.295-33.068 1.494-.225 10.096 50.342-6.877 43.69 6.279 87.196.598 9.656 6.119 5.22 27.055.042 8.718-2.637-24.205-39.417 12.008-50.056 6.289.011 21.943 66.553 11.311 17.086 5.58 3.435 29.865.022 3.832-4.795-25.853-15.881-17.529-53.984 4.394-8.764 10.297.956 6.465 15.83 9.365-15.43 9.074 15.496 7.686-16.826 22.623-17.39 80.279-7.688 13.474 16.473 11.356 80.53 5.974 11.571 27.354-.011 2.949-4.336-16.626-23.141-1.998-44.065 8.978 4.983 9.457 29.271 12.027 38.008 5.393 4.181 24.474.015 2.032-5.527-7.155-6.622-23.078-45.101 5.32-47.266 25.86-19.129 37.67-69.969 43.357-20.016 39.871-4.539 3.418-3.706 5.58-15.726z" opacity="1" data-original="#000000" class=""></path></g></svg>'
                } else if (data == camelCode) {
                    return '<svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="30" height="30" x="0" y="0" viewBox="0 0 552.83 552.83" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><path fill="#c3c3c3" d="M545.296 92.562c-1.399-1.758-2.823-3.852-4.732-4.777-8.87-4.309-17.83-8.47-26.933-12.256-4.268-1.775-7.49-4.035-8.735-8.65-.269-1-.755-2.084-1.473-2.799-4.492-4.455-4.533-4.447.808-7.854.698-.445 1.567-.624 1.73-.685-.412-2.179-.637-3.901-1.102-5.557-.225-.804-.755-1.681-1.408-2.179-3.211-2.419-7.021-4.264-9.629-7.193-2.566-2.885-5.186-2.742-8.307-2.448-1.044.098-2.513.13-3.146-.473-3.672-3.55-8.731-1.82-13.031-3.321-3.75-1.31-8.928 1.493-13.477 2.448-.633.13-1.399.293-1.946.065-7.797-3.284-14.378-1.281-19.689 4.859-.262 1.359-.625 2.905-1.596 3.66-3.696 2.864-7.854 5.182-11.326 8.274-2.424 2.158-4.981 5.01-5.708 7.984-.73 2.995-2.171 4.023-4.521 4.77-2.529.8-4.859 1.579-4.949 4.953-.024.841-1.562 1.55-1.885 2.497-.682 1.995-1.098 4.096-1.473 6.177-.208 1.154.253 2.554-.241 3.505-1.758 3.415-3.888 6.638-5.699 10.024-1.588 2.958-4.48 6.328-3.995 9.004.588 3.231-.216 6.389.531 9.335 1.252 4.961-1.191 8.45-3.48 12.24-1.869 3.088-3.729 6.259-5.002 9.612-1.122 2.966-3.428 5.826-1.616 9.531.453.926-.686 2.701-1.24 4.023-.51 1.216-1.615 2.301-1.763 3.525-.701 5.851-1.04 11.746-1.75 17.597-.89 7.34-2.86 14.223-8.939 19.213-6.328 5.194-12.896 5.194-18.445-.747a129.782 129.782 0 0 1-11.661-14.468c-9.938-14.288-19.62-28.76-29.372-43.179-.432-.636-.889-1.509-.804-2.203.58-4.569-2.194-7.499-5.3-9.8-3.297-2.444-3.929-4.765-.877-8.192-2.66-1.277-5.133-2.081-7.14-3.529-2.22-1.604-4.696-3.46-5.843-5.806-2.012-4.109-1.791-9.27-5.969-12.407-.294-.221-.029-1.082-.229-1.563-.849-2.044-1.722-4.08-2.689-6.071-.632-1.306-1.999-2.493-2.068-3.786-.236-4.513-.232-9.058.033-13.566.175-2.97.999-5.899 1.42-8.866.109-.759-.062-1.64-.355-2.362-1.257-3.093-2.827-6.075-3.839-9.237-.563-1.771-.253-3.823-.338-5.749.853-4.011-7.826-3.227-3.823-9.617-1.036-.816-2.244-1.518-3.104-2.517-.922-1.069-2.428-2.815-2.097-3.574 1.774-4.047-.979-4.562-3.631-5.496-3.113-1.098-6.161-2.387-9.237-3.595.123-.359.241-.718.363-1.073-4.79.653-9.633 2.513-14.21-.845-.608-.445-1.669-.844-2.281-.616-4.872 1.795-8.85-.461-12.705-2.129-1.828 1.354-3.685 2.231-5.643 2.66-4.386.967-8.817 1.713-13.231 2.554a.835.835 0 0 0-.371.167 2196.615 2196.615 0 0 0-5.651 4.945c2.464 4.762 1.175 4.398-3.043 5.557-1.277.351-2.501 1.179-3.542 2.036-.902.743-1.64 1.767-2.236 2.791-2.122 3.651-4.158 7.352-6.189 11.053-.069.126.212.485.379.693 2.86 3.542 1.338 7.197.767 11.073-.502 3.419.008 7.213 1.02 10.559.738 2.444 3.011 4.423 5.047 7.226 1.767-.249 4.296.119 4.019 4.076-.123 1.746-.114 3.533-.494 5.226-1.359 6.039-2.795 12.065-4.374 18.05-.216.82-1.273 1.665-2.134 2.028-5.333 2.24-14.647-2.677-15.667-9.042-1.212-7.548-1.126-15.3-1.853-22.938-.229-2.391-1.334-4.688-1.889-7.062-.261-1.126-.681-2.978-.155-3.395 2.607-2.068.579-3.639-.379-5.137-2.211-3.439-2.093-3.88 2.456-5.153l-5.863-8.576c1.118-.958 1.889-1.616 3.072-2.624-2.925-2.395-5.765-4.455-8.25-6.875-1.105-1.077-1.501-2.885-2.219-4.357-1.861-3.962-7.932-2.767-9.506-7.923-.127-.408-1.188-.792-1.783-.755-2.26.147-4.557.277-6.752.783-3.337.767-6.34 1.828-10.037.392-5.288-2.052-10.955-3.19-16.516-4.463-3.133-.718-5.826.114-7.466 3.333-.42.82-1.62 1.583-2.566 1.738-5.426.881-7.279 5.243-9.42 8.829 1.057 1.812 1.914 3.285 3.207 5.508-8.735.661-14.782 4.076-17.748 10.008.886 2.122 2.387 4.108 1.918 4.859-3.599 5.753-2.175 11.632-1.167 17.548 3.786.363 3.219.73 5.324 4.002 2.02 3.138 1.22 8.503 7.821 9.115-2.436 8.168-4.443 16.022-7.152 23.627-2.313 6.491-6.006 12.517-8.05 19.07-2.109 6.769-5.671 12.333-10.355 17.425-5.397 5.867-11.191 11.453-15.957 17.805-9.988 13.317-17.777 27.883-22.473 43.979-1.232 4.223-2.105 8.748-4.292 12.456-10.343 17.52-18.76 35.615-22.122 55.986-1.522 9.208-.828 17.577 3.386 25.635 2.428 4.639 2.452 8.895-.053 13.354-1.049 1.865-3.24 4.387-2.689 5.627 2.546 5.748-2.395 9.347-3.264 14.019-.412 2.211-.89 4.41-1.236 6.104 3.606-1.803 6.989-3.419 10.294-5.186 1.599-.853 3.631-1.636 4.484-3.044 6.785-11.228 8.894-17.784-.065-29.331-3.207-4.137-4.533-8.597-4.806-13.717-.433-8.221 1.171-16.104 3.729-23.774 1.685-5.055 4.084-9.886 6.373-14.72.408-.861 1.84-1.236 2.799-1.836.343.947.926 1.877.983 2.84.351 5.793.481 11.6.897 17.389.22 3.06.694 6.124 1.342 9.123 2.371 11.004 5.002 21.971 2.061 33.171 7.046 3.202-.4 7.005.881 10.347 4.341.897 4.415 1.15 2.46 5.129-2.187 4.446-4.524 8.854-6.247 13.479-1.195 3.211-3.092 6.822.367 10.095.375.354.4 1.57.09 2.097-4.557 7.744 4.92 12.982 3.558 20.127-.013.073.167.216.281.277 3.88 2.154 2.701 6.748 4.753 9.902 2.215 3.398 4.329 7.226 2.848 11.782-.171.519 1.098 1.437 1.562 2.244.845 1.478 1.869 2.934 2.326 4.541 2.828 9.911 2.84 19.604-2.366 28.915-1.493 2.677-2.505 5.618-3.791 8.413-2.701 5.88-2.586 11.665.526 17.349 1.808 3.296 3.831 6.479 5.476 9.853.897 1.853 1.758 4.015 1.681 6.002-.481 12.105 1.91 23.889 4.541 35.504 2.02 8.903 2.154 17.405-.09 26.104-1.734 6.72.233 10.542 7.075 11.848 12.709 2.424 25.529 5.312 38.173-.216.706-7.267-.017-8.964-5.838-12.465-9.731-5.854-17.777-13.374-21.641-24.215-2.583-7.241-4.382-14.847-5.691-22.432-.951-5.528-1.62-11.521-.486-16.903 2.31-10.95 3.134-21.587.041-32.493-.759-2.672-.094-5.838.277-8.727.73-5.68 5.186-8.731 8.751-12.607 5.166-5.622 9.405-12.093 14.142-18.123.632-.809 2.007-1.738 2.774-1.547.836.208 1.828 1.596 1.954 2.57.722 5.741 1.702 11.514 1.657 17.271-.057 7.667-1.004 15.325-1.501 22.991-.665 10.236 1.595 20.062 4.933 29.588 3.329 9.494 5.569 18.968 4.969 29.177-.542 9.208.004 18.478-.191 27.715-.069 3.248 1.485 5.65 3.958 6.487 11.538 3.904 23.003 9.27 35.643 4.296 2.064-.812 4.092-2.219 6.194-2.325 3.692-.188 3.884-2.358 2.811-4.59-.849-1.771-2.611-3.583-4.407-4.346-12.656-5.356-21.195-15.019-26.744-27.001-2.966-6.41-3.835-13.852-5.227-20.91-1.856-9.417-1.926-18.683.959-28.177 1.607-5.283 2.134-11.864.445-16.969-2.979-8.996-2.313-16.887 2.819-24.369 3.268-4.766 7.45-8.898 11.114-13.403 6.455-7.936 13.17-15.81 15.496-26.1 1.069-4.721 3.032-8.638 6.752-11.559 5.01-3.934 7.989-8.854 9.013-15.194.689-4.275 1.628-4.524 5.565-2.75 2.114-2.093 4.357-4.075 6.304-6.315 2.085-2.399 3.75-3.093 6.141-.232 4.006 4.798 9.086 7.507 15.614 6.989.95-.078 2.583.681 2.88 1.452 1.249 3.215 3.721 3.378 6.561 3.432 2.795.053 6.414-.515 8.213.967 4.7 3.867 10.347 3.357 15.553 4.483 3.08.665 3.468 1.954 3.203 4.333-.126 1.155-.494 2.285-.677 3.109 3.219.493 5.014 1.534 4.043 4.998-.792 2.819-1.702 5.646-2.044 8.535-.2 1.693.49 3.541.987 5.255.457 1.566 1.253 3.027 1.799 4.569 1.359 3.84 2.501 7.765 4.052 11.519.975 2.358 2.028 5.512 3.954 6.454 2.803 1.375 3.158 3.13 3.488 5.614.22 1.648.693 4.305 1.677 4.631 3.574 1.188 3.876 4.524 5.578 6.928 1.057 1.489 2.015 3.525 3.5 4.137 2.525 1.041 2.962 2.575 3.097 4.962.314 5.495.322 11.118 1.55 16.434 4.472 19.355 4.594 38.65.894 58.124-1.526 8.025-2.709 16.177-3.154 24.321-.302 5.5-.853 10.607-3.525 15.536-1.546 2.856-1.444 5.965 1.575 8.315 7.458 5.81 15.239 10.693 25.316 9.58 5.39-.596 10.824-.914 16.161-1.828 1.958-.335 3.925-1.75 5.463-3.142 1.938-1.755 1.836-3.778-.547-5.386-2.117-1.428-4.288-2.815-6.242-4.443-3.807-3.17-7.581-6.397-11.191-9.792-5.553-5.223-6.52-12.162-6.626-19.273-.155-10.596.465-21.245-.384-31.775-.653-8.074 1.032-15.039 5.194-21.714 1.701-2.726 3.513-5.442 4.745-8.384 3.112-7.438 5.435-15.17 4.1-23.33-1.077-6.572 2.844-12.064 3.256-18.271.049-.779.959-1.595 1.628-2.228 3.685-3.479 7.463-6.862 11.11-10.379 1.428-1.379 2.611-3.012 3.904-4.533 1.021 1.901 2.143 3.754 3.044 5.712 4.464 9.666 6.332 19.837 6.568 30.478.139 6.124 1.122 12.261 2.154 18.323 1.028 6.055 3.501 11.983 3.75 18.029.832 20.041 1.122 40.115 1.212 60.177.024 5.141-1.592 10.273-2.203 15.438-.273 2.297-2.444 4.92.763 6.939 4.573 2.885 9.212 5.492 14.888 5.264 7.43-.298 14.855-.697 22.289-.763 4.435-.037 8.878.428 13.305.774 3.28.258 3.745-1.562 3.02-4.055-.363-1.245-1-2.693-1.979-3.419-3.84-2.84-7.643-5.867-11.877-7.993-5.035-2.525-9.613-5.517-10.865-11.09-1.416-6.287-5.329-10.656-9.05-15.442-1.832-2.358-3.228-5.688-3.346-8.638-.399-10.175-.212-20.379-.118-30.571.024-2.688.094-5.495.849-8.037 3.656-12.322 4.676-24.99 5.761-37.704.674-7.895 2.044-15.842 9.445-20.885.648-.445 1.583-1.171 1.583-1.767.017-6.438 5.365-8.454 9.274-11.812 1.795-1.543 3.276-3.95 3.912-6.238 1.465-5.243 1.779-10.85 3.599-15.933 1.433-4.007 4.149-7.667 6.813-11.073 1.367-1.746 4.113-2.35 5.794-3.938 1.905-1.799 3.187-.86 4.39.445.76.819 1.057 2.064 1.592 3.174 4.361-3.162 9.759 2.053 13.741-2.224.103-.11.89.522 1.396.665.637.184 1.591.56 1.926.277 4.606-3.876 9.119-7.866 13.676-11.799 1.273-1.102 2.689-2.044 3.917-3.187 2.061-1.922 4.517-3.66 5.879-6.015 1.155-1.994 1.873-3.504 4.423-3.974 1.188-.216 2.216-1.941 3.064-3.162.746-1.068.979-2.492 1.714-3.569 5.985-8.765 13.986-15.826 18.996-25.639 3.101-6.079 5.479-12.073 6.911-18.52.592-2.656 1.058-4.59 3.656-4.627.6-2.823.514-5.671 1.767-7.69 3.966-6.406 3.488-14.395 7.748-20.645.637-.93.587-2.333.824-3.525 1.231-6.177 4.015-12.22 1.66-18.719-.041-.118-.045-.31.021-.4 3.562-4.684 1.641-9.641.779-14.565-.367-2.105-.723-4.239-.791-6.369-.127-3.766-.033-7.54-.037-11.313-.004-3.656-2.143-6.867.502-11.114 2.224-3.574 1.31-9.037 2.048-13.619.563-3.489 1.444-6.936 2.411-10.339.232-.82 1.343-1.396 2.044-2.081.584.775 1.171 1.55 1.384 1.832l2.525-5.096c.93.914 1.856 1.828 2.746 2.701 4.238-1.514 5.598-5.255 6.765-9.229.518-1.763 1.175-3.631 2.309-5.011.71-.865 2.424-.91 4.484-1.583 4.573-9.053 4.573-9.062 14.892-8.086.792.074 1.579.542 2.351.494 4.508-.29 10.102.857 13.252-1.396 4.626-3.305 7.58-9.004 11.048-13.827.531-.738.429-2.525-.109-3.345-2.193-3.308-4.592-6.523-7.081-9.652z" fill="#000000" opacity="1" data-original="#000000" class=""></path></g></svg>';
                } else if (data == sheepCode) {
                    return '<svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="30" height="30" x="0" y="0" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><path d="M136 391.8V448h-32v-66.1c7.8 6.4 17.7 10.1 28 10.1 1.4 0 2.7-.1 4-.2zM448 128c-11.5 0-22.4-4.9-30-13.5-7.4 5-16.5 6.7-25.2 4.7-.6 4.1-1.4 8.2-2.5 12.2 10.9 5.4 17.8 16.5 17.8 28.7 14.6 0 28 7.9 35 20.7 8.8 4.5 26.2 12.8 32.9 8.8 3.6-2.2 4.1-9.3 4.1-13.4 0-22.8-11.6-39.9-20.5-49.7-3.8.9-7.7 1.5-11.6 1.5zm-16 24c-4.4 0-8-3.6-8-8s3.6-8 8-8 8 3.6 8 8-3.6 8-8 8zM369.3 139.6c7.3-11 8.8-27.6 8.5-40.7l-48.9 54.4c14.6-.1 33.2-2.7 40.4-13.7z" fill="#a6a6a6" opacity="1" data-original="#000000" class=""></path><path d="M429.2 224c-3-2.7-3.6-7.2-1.3-10.5 7.5-11 4.6-25.9-6.4-33.4-4-2.7-8.7-4.2-13.5-4.2-2.7.2-5.3.7-7.9 1.3-4.3 1.2-8.7-1.3-9.9-5.6-.5-1.6-.4-3.3.2-4.9.7-2.2 1.2-4.5 1.5-6.8 0-5.7-3-11-7.9-13.8-.4.8-.9 1.5-1.4 2.2-11.5 17.4-36.3 20.8-53.5 20.8-6.2 0-12.3-.4-18.4-1.3-4.4-.7-7.3-4.8-6.7-9.1.2-1.5.9-3 2-4.1l72-80c3-3.3 8-3.5 11.3-.6 1.3 1.2 2.2 2.7 2.5 4.5 1.4 8 2 16.1 2 24.2 6.8 2.8 14.7.7 19.1-5.3 2.6-3.6 7.6-4.3 11.2-1.7 1 .8 1.8 1.7 2.4 2.9 5.9 11.9 20.3 16.7 32.2 10.8s16.7-20.3 10.8-32.2C464.5 67 453 61.8 442 64.6c-4.3 1.1-8.6-1.4-9.8-5.7-.2-.7-.3-1.5-.3-2.3v-.8c0-8.8-7.2-16-16-16-4.7 0-9.2 2.1-12.3 5.7-2.8 3.4-7.9 3.8-11.3 1-.9-.8-1.7-1.8-2.2-2.9-4.5-10.1-16.3-14.6-26.4-10.1-5.5 2.5-9.6 7.3-11.2 13.1-1.1 4.3-5.5 6.8-9.8 5.7-.8-.2-1.5-.5-2.2-1-11.2-7-26-3.6-33.1 7.6-6.3 10-4.3 23.1 4.6 30.9 3.3 2.9 3.7 8 .8 11.3-1.7 1.9-4.2 2.9-6.8 2.7-.8-.1-1.5-.1-2.3-.1-13.2 0-24 10.8-24 24 0 .8 0 1.7.1 2.5.5 4.4-2.6 8.4-7 8.9-1.4.2-2.9-.1-4.2-.6-4.1-1.8-8.5-2.7-12.9-2.7-7.5 0-14.7 2.6-20.4 7.4-3.2 2.6-7.8 2.4-10.7-.5-9.4-9.3-24.7-9.2-34 .3-2.8 2.9-4.9 6.4-6 10.3-1.2 4.3-5.6 6.7-9.9 5.5-1.3-.4-2.6-1.1-3.6-2.1-6.1-6.3-16.3-6.5-22.6-.3-.8.8-1.6 1.7-2.2 2.7-2.4 3.7-7.4 4.7-11.1 2.3-.9-.6-1.7-1.4-2.3-2.3-4.9-7.4-14.8-9.4-22.2-4.5-3.2 2.1-5.5 5.2-6.5 8.8-1.2 4.2-5.7 6.7-9.9 5.5-12.8-3.7-26.1 3.6-29.8 16.4-1.3 4.4-1.3 9 0 13.4 1.2 4.2-1.2 8.7-5.4 9.9-6.8 2-11.5 8.3-11.5 15.3 0 3.2.9 6.3 2.7 8.9 2.5 3.7 1.5 8.6-2.2 11.1-.2.1-.3.2-.5.3-15.3 8.8-20.6 28.4-11.8 43.7 3.7 6.5 9.6 11.4 16.6 14 4.1 1.5 6.3 6.1 4.7 10.3-.3.9-.9 1.8-1.5 2.5-11.3 13.3-10 33.6 3.2 45.3 11 9.7 27.2 10.7 39.3 2.4 3.6-2.5 8.5-1.6 11.1 1.9 9 12.6 26.5 15.5 39 6.5 1.7-1.2 3.3-2.6 4.7-4.2 2.9-3.3 8-3.6 11.3-.7.3.3.7.6 1 1 8.2 10.4 23.4 12.1 33.8 3.9 3.1-2.5 5.6-5.7 7.2-9.4 1.7-4.1 6.4-5.9 10.5-4.2 1.3.6 2.5 1.5 3.3 2.6 6.5 8.9 19.1 10.8 28 4.3.8-.6 1.6-1.3 2.3-2 3.1-3.1 8.2-3.1 11.3 0 .3.3.5.6.8.9 6 8.2 15.6 13 25.7 13 12.3 0 23.4-7 28.8-18 1.9-4 6.7-5.6 10.7-3.7 1.6.8 2.9 2.1 3.7 3.7 7.7 15.9 26.8 22.6 42.7 14.9 11-5.3 18.1-16.5 18.1-28.8 0-2.2-.2-4.3-.6-6.4-.9-4.3 1.9-8.5 6.3-9.4.6-.1 1.2-.2 1.9-.2h.5c13.2 0 24-10.8 24-24 0-5.4-1.8-10.6-5.2-14.9-2.7-3.5-2.2-8.5 1.3-11.2.5-.4 1-.7 1.5-1 16-7.6 22.8-26.6 15.2-42.6-1.9-4-4.6-7.5-7.8-10.4zM104 464l8 16h32l-8-16zM368 391.3V448h-32v-62.4c7.3 4.2 15.6 6.4 24 6.4 2.7 0 5.4-.2 8-.7zM336 464l8 16h32l-8-16z" fill="#a6a6a6" opacity="1" data-original="#000000" class=""></path></g></svg>';
                } else if (data == goatCode) {
                    return '<svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="30" height="30" x="0" y="0" viewBox="0 0 64 64" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><path d="M39.895 3.84c.17-.07.334-.143.512-.21 3.365-1.267 6.124-1.032 8.525.049-1.03-.816-2.248-1.347-3.655-1.565-3.39-.524-7.205.877-9.02 2.06.706.038 1.927-.008 3.638-.333z" fill="#a6a6a6" opacity="1" data-original="#000000" class=""></path><path d="M61.26 16.6c-.18-.9-1.21-1.63-2.21-2.33-.68-.48-1.33-.93-1.76-1.47l-.4-.48c-4.45-5.44-8.65-10.58-16.13-7.76-2.16.81-3.53 1.83-4.27 3.18.57-.15 1.54-.55 2.13-.79.76-.32 1.41-.59 1.8-.66 3.1-.56 4.7.22 6.36 2.12 0 .01.01.01.02.02.26.31.53.63.8.99a.5.5 0 0 1 .02.55c-.5-.31-1.05-.62-1.5-.82-1.05-.5-3.45-.82-4.86-.18-.55.25-.88.61-1 1.09-.2.79-.05 1.42.5 1.9 1.74 1.53 4.81 1.32 6.66.93-.06.1-.16.17-.28.2-2.62.64-4.3 2.48-6.09 4.42-.57.64-1.17 1.29-1.8 1.9-3.22 3.12-7.49 5.19-11.44 5.54-2.1.18-4.19.14-6.21.11-2.74-.06-5.57-.11-8.39.41l-.45.08c-1.03.18-2.32.4-3.02.94-.23.17-.43.42-.64.68-.42.53-.9 1.13-1.78 1.26-1.58.21-3.06-1.11-3.76-2.43-.03-.07-.1-.24-.19-.47-.05-.12-.12-.32-.21-.53-1.41 3.63.77 4.98 2.88 6.29.95.58 1.85 1.14 2.34 1.88.85 1.3 1.57 4.19 2.02 8.14.38 3.41-.06 5.7-.54 8.12-.37 1.93-.76 3.93-.78 6.68-.03 2.78-.04 5.18.54 5.77.09.08.18.12.32.12h5.58c.18 0 .28-.04.31-.11.1-.28-.2-1.13-.86-1.72-.27-.24-.63-.44-.97-.63-.58-.32-1.08-.6-1.19-1.11-.78-3.61-.77-6.31-.14-10.96.32-2.34 1.68-3.97 3.08-4.73.6-.33 1.23-.68 1.8-1.16 1.59-1.32 2.88-3.82 3.28-6.36a.496.496 0 0 1 .98.15c-.35 2.2-1.49 5.19-3.62 6.97-.12.1-.23.18-.35.27 2.18 1.86 5.43 2.69 9.01 2.24 4.22-.53 8.1-2.73 9.88-5.6.14-.23.45-.3.68-.16.23.14.3.45.16.68-.49.79-1.11 1.53-1.84 2.2 2.22 4.08 2.91 11.37 3.37 16.25.07.83.14 1.58.21 2.24.13 1.16.42 1.41.49 1.41.54 0 1.31.03 2.17.06 1.05.03 2.23.07 3.26.07.09 0 .19-.01.21-.05.09-.17-.04-.76-.59-1.5-.34-.47-.95-.72-1.49-.94-.56-.23-1.04-.43-1.18-.89-1.32-4.41-1.84-8.11-1.54-10.97.29-2.75 1.76-5.71 3.17-8.56.72-1.44 1.39-2.8 1.87-4.05 2.01-5.24 2.64-9.95 2.13-15.76-.01-.17.06-.34.2-.44.14-.1.31-.13.46-.06 3.22 1.24 6.98 1.52 10.08.74 1.26-.31 2.99-1.46 2.71-2.92zm-8.78-3.01c.03 0 .06-.01.08-.02a.807.807 0 0 1-1.39-.56c0-.45.36-.81.81-.81.39 0 .7.27.78.63a.464.464 0 0 0-.28-.11.435.435 0 0 0 0 .87z" fill="#a6a6a6" opacity="1" data-original="#000000" class=""></path></g></svg>';
                }
            },
        }, {
            data: 'livestock',
            defaultValue: ''
        }, {
            data: 'current_value',
            defaultValue: ''
        }, ],
        columnDefs: [{
            searchable: false,
            orderable: false,
            targets: [2]
        }, {
            class: "flex justify-center",
            targets: [1],
            orderable: false,
        }, {
            class: "text-center",
            targets: [2]
        }, {
            class: "text-center",
            targets: [3]
        }, ],
    });

    var livestockFilter = document.getElementById("search-button-livestock");
    livestockFilter.addEventListener('click', function() {
        livestockDatatable.draw();
    });
</script>

<script>
    $(document).ready(function() {
        $('#kt_modal_add_location').on('submit', saveLocationPoint);

        var locationYear = document.getElementById("location-year");
        var currentYear = (new Date()).getFullYear();

        for (var i = currentYear - 5; i <= currentYear; i++) {
            var option = document.createElement("OPTION");
            option.innerHTML = i;
            option.value = i;
            locationYear.append(option);
        }
    });

    var selectedMemberId;
    $(document).ready(function() {
        var searchValue = new Bloodhound({
            datumTokenizer: Bloodhound.tokenizers.whitespace,
            queryTokenizer: Bloodhound.tokenizers.whitespace,
            remote: {
                url: '/household/search?query=%QUERY',
                wildcard: '%QUERY'
            }
        })

        $('#member').typeahead({
            hint: true,
            highlight: true,
            minLength: 2
        }, {
            source: searchValue.ttAdapter(),
            display: function(data) {
                return data.person_register + ': ' + data.first_name;
            },
            templates: {
                empty: [
                    '<div class="px-2 py-1 text-xs text-gray-700 bg-gray-100 rounded-lg" role="alert">' +
                    '<span class="font-medium">{!! trans('display.search_no_result ') !!}</span>' + '</div>'
                ],
                suggestion: function(data) {
                    if (data.first_name !== null) {
                        return '<div class="px-2 py-2 text-xs text-gray-700 bg-gray-100 rounded-md hover:bg-gray-200" role="alert">' +
                            '<span class="font-medium">' + data.person_register + ': ' + data.name +
                            ' ' + data.first_name + '</span>' +
                            '</div>'
                    } else {
                        return '<div class="p-4 text-xs text-gray-700 bg-gray-100 rounded-lg">' +
                            data.person_register + ': ' + data.name + '</div>'
                    }
                }
            }
        }).on('typeahead:selected', function(evt, data, name) {
            $("#member_person_id").val(data.person_id);
        }).on('typeahead:change', function(evt, data) {
            if (data === '') {
                $("#member_person_id").val('');
            }
        });

        $('#group_members').change(function() {
            var changeHeadBtn = $("#member_head_save");
            changeHeadBtn.removeClass("invisible");

            var selectedOption = $(this).find('option:selected');
            selectedMemberId = selectedOption.data('member-person-id');
        });
    });

    //sum,duureg; bag,khoroo songoh
    $("#admin_unit1").on('change', function() {
        $("#admin_unit2").html('');
        var aimagCode = $(this).val();
        if (aimagCode) {
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                url: "/sum_duureg",
                type: 'post',
                data: {
                    auLevel1Code: aimagCode
                },
                success: function(response) {
                    $("#admin_unit2").append(response);
                },
                error: function(xhr, textStatus, error) {
                    console.log(xhr.statusText);
                    console.log(textStatus);
                    console.log(error);
                },
                async: false,
            }).done(function(data) {});
        } else {
            $("#admin_unit2").val(null).trigger('change');
        }
    });

    $("#admin_unit2").on('change', function() {
        $("#admin_unit3").html('');
        var sumCode = $(this).val();
        if (sumCode) {
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                url: "/bag_khoroo",
                type: 'post',
                data: {
                    auLevel2Code: sumCode
                },
                beforeSend: function() {

                },
                success: function(response) {
                    $("#admin_unit3").append(response);
                },
                error: function(xhr, textStatus, error) {
                    console.log(xhr.statusText);
                    console.log(textStatus);
                    console.log(error);
                },
                async: false,
            }).done(function(data) {});
        } else {
            $("#admin_unit3").val(null).trigger('change');
        }
    });


    //malchin orhiin gishuun nemeh, ustgah; 
    $(document).on('click', '#add_member', function() {
        $(this).prop('disabled', true);
        event.preventDefault();
        var formData = $('#main-form').serialize();

        $.ajax({
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            url: '/household/registration/storeMember',
            type: 'POST',
            data: formData,
            beforeSend: function() {},
            success: function(response) {
                if (response.status && response.member) {
                    var memberRoles = @json($member_roles);
                    var rolesArray = Object.values(memberRoles);

                    var member = response.member;
                    var memberId = response.member.id;
                    var firstname = response.firstname;
                    var optionsHtml = "";
                    rolesArray.forEach(function(role) {
                        var isSelected = member.member_type == role.id ? 'selected' : '';
                        optionsHtml += '<option value="' + role.id + '" ' + isSelected +
                            '>' + role.name + '</option>';
                    });
                    var newMemberHTML =
                        `<div class="member-entry flex flex-row gap-2">
                                <input type="text" disabled value="${firstname}" class="bg-white shadow border-0 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-2/3 p-1.5">
                                <select id="member_role" disabled name="member_role" class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-1/3 p-1.5">
                                    ${optionsHtml}
                                </select>
                                <button class="remove_member" data-member-id="${memberId}">
                                    <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="20" height="20" x="0" y="0" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512" xml:space="preserve" class="">
                                        <g>
                                            <path d="M256 0C114.836 0 0 114.836 0 256s114.836 256 256 256 256-114.836 256-256S397.164 0 256 0zm112 277.332H144c-11.777 0-21.332-9.555-21.332-21.332s9.555-21.332 21.332-21.332h224c11.777 0 21.332 9.555 21.332 21.332s-9.555 21.332-21.332 21.332zm0 0" fill="#000000" opacity="1" data-original="#000000" class=""></path>
                                        </g>
                                    </svg>               
                                </button>
                            </div>`;
                    $(".no_members_message").hide();
                    $(".memberAppend").append(newMemberHTML);
                    $('#add_member').prop('disabled', false);
                }
            },
            error: function(xhr, textStatus, error) {
                console.log(xhr.statusText);
                console.log(textStatus);
                console.log(error);
            },
        }).done(function(data) {});
    });

    $(document).on('click', '.remove_member', function() {
        event.preventDefault();
        var memberId = $(this).data('member-id');
        var _this = this;
        confirmDeletionMessage().then(function(result) {
            if (result.value) {
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    },
                    url: '/household/registration/deleteMember/' + memberId,
                    type: 'DELETE',
                    success: function(response) {
                        if (response) {
                            $(_this).closest('.member-entry').remove();
                            $("#group_members option[value='" + memberId + "']").remove();
                        } else {
                            errorDeleteMessage();
                        }
                    },
                    error: function(xhr, textStatus, error) {
                        console.log(xhr.statusText);
                        console.log(textStatus);
                        console.log(error);
                    },
                }).done(function(data) {});
            } else if (result.dismiss === 'cancel') {
                cancelDeleteMessage();
            }
        });
    });

    //malchin orhiin terguun solih
    $(document).on('click', '#member_head_save', function() {
        event.preventDefault();
        var memberId = $("#member_group_id").val();
        var _this = this;
        var group_head = $("#group_members").val();
        var formData = $('#main-form').serialize();
        formData += '&boss_person_id=' + encodeURIComponent(selectedMemberId);

        $.ajax({
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            url: '/household/registration/updateBoss/' + memberId,
            data: formData,
            type: 'POST',
            success: function(response) {
                successSaveMessage();
            },
            error: function(xhr, textStatus, error) {
                console.log(xhr.statusText);
                console.log(textStatus);
                console.log(error);
            },
        }).done(function(data) {});
    });

    //malchin orhiin bairshliin urliral nemeh
    $(document).on('click', '#add_season', function() {
        var button = $(this);
        button.prop('disabled', true);
        event.preventDefault();

        var formData = $('#add-season-form').serialize();
        var memberId = $("#member_group_id").val();
        formData += '&member_group_id=' + encodeURIComponent(memberId);

        $.ajax({
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            url: '/household/registration/storeSeason',
            type: 'POST',
            data: formData,
            success: function(response) {
                if (response.status) {
                    rancherSeasonDatatable.draw();
                }
                button.prop('disabled', false);
            },
            error: function(xhr, textStatus, error) {
                console.log(xhr.statusText);
                console.log(textStatus);
                console.log(error);
            },
        }).done(function(data) {});
    });
</script>
<script>
    var location_id;
    var draw;
    var source;
    var coords;

    //malchin orhiin bairshil nemeh
    function addLocation(id) {
        location_id = id;
        source = new ol.source.Vector({
            wrapX: false
        });
        var pointStyle = new ol.style.Style({
            image: new ol.style.Circle({
                radius: 6,
                fill: new ol.style.Fill({
                    color: '#3bceff'
                }),

            })
        });
        var vector = new ol.layer.Vector({
            source: source,
            style: pointStyle
        });

        map.addLayer(vector);

        draw = new ol.interaction.Draw({
            source: source,
            type: 'Point'
        });
        map.addInteraction(draw);
        var x;
        var y;
        draw.on('drawend', function(evt) {
            var feature = evt.feature;
            var geometry = feature.getGeometry();
            var coordinates = geometry.getCoordinates();
            var transformedCoordinates = ol.proj.transform(coordinates, 'EPSG:3857', 'EPSG:4326');
            var joinedCoords = [...transformedCoordinates, 0];
            coords = joinedCoords.join(' ');
            x = transformedCoordinates[0];
            y = transformedCoordinates[1];

            var input_x = $("#rancher_x_coordinate");
            var input_y = $("#rancher_y_coordinate");

            input_x.val(x);
            input_y.val(y);

            toggleModal(true, location_modal, backdrop);
        });

    }

    //tsegtei mouse map-aas garval tseg arilgah
    map.on('postrender', function() {
        map.getViewport().addEventListener('mouseout', function() {
            if (draw) {
                draw.setActive(false);
            }
        });
    });

    //malchin orh location save
    function saveLocationPoint() {
        var x_coordinate = $("#rancher_x_coordinate").val();
        var y_coordinate = $("#rancher_y_coordinate").val();
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            url: '/household/location/store',
            type: 'POST',
            data: {
                id: location_id,
                coords: coords
            },
            success: function(response) {
                successSaveMessage();
                rancherSeasonDatatable.draw();
                toggleModal(false, location_modal, backdrop);
            },
            error: function(xhr, textStatus, error) {
                console.log(xhr.statusText);
                console.log(textStatus);
                console.log(error);
            },
        }).done(function(data) {});
    }

    var showPointStyle = new ol.style.Style({
        image: new ol.style.Circle({
            radius: 6,
            fill: new ol.style.Fill({
                color: '#22c55e'
            }),

        })
    });

    var vectorSource = new ol.source.Vector({
        wrapX: false
    });

    var vectorLayer = new ol.layer.Vector({
        source: vectorSource,
        style: showPointStyle,
    });
    map.addLayer(vectorLayer);

    //malchin orhiin bairshil, uliral ustgah
    function deleteSeason(id) {
        event.preventDefault();
        confirmDeletionMessage().then(function(result) {
            if (result.value) {
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    },
                    url: '/household/registration/deleteSeason/' + id,
                    type: 'DELETE',
                    success: function(response) {
                        if (response) {
                            rancherSeasonDatatable.draw();
                        } else {
                            errorDeleteMessage();
                        }
                    },
                    error: function(xhr, textStatus, error) {
                        console.log(xhr.statusText);
                        console.log(textStatus);
                        console.log(error);
                    },
                }).done(function(data) {});
            } else if (result.dismiss === 'cancel') {
                cancelDeleteMessage();
            }
        });
    }


    function getUtmZoneFromPosition(lon, lat) {
        return (Math.floor((lon + 180) / 6) % 60) + 1;
    }

    function getCurrentUtmZone() {
        var position = ol.proj.transform(map_ol.getView().getCenter(), map_ol.getView().getProjection(), "EPSG:4326");
        return getUtmZoneFromPosition(position[0]);
    }

    $(document).ready(function() {
        $(document).off('click', '#updateLivestock').on('click', '#updateLivestock', function() {
            event.preventDefault();
            toggleModal(true, livestock_modal, backdrop);
            $('#fmodal').html('');
            var livestockYear = $("#select-livestock-year").val();
            var memberId = $("#member_group_id").val();
            $.get('/livestock/' + memberId + '/' + livestockYear + '/edit', function(data) {
                $('#fmodal').html(data);
                $('#kt_modal_update_livestock_form').validate({
                    ignore: [],
                    highlight: function(element) {
                        $(element).parents('.form-group').addClass(
                            'has-error has-feedback');
                    },
                    unhighlight: function(element) {
                        $(element).parents('.form-group').removeClass('has-error');
                    },
                    submitHandler: function(form) {
                        var formData = $(form).serialize();
                        formData += '&livestockYear=' + encodeURIComponent(
                            livestockYear);
                        $.ajax({
                            headers: {
                                'X-CSRF-TOKEN': csrfToken
                            },
                            url: '/livestock/update/' + memberId,
                            type: 'PUT',
                            data: formData,
                            success: function(response) {
                                toggleModal(false, livestock_modal, backdrop);
                                livestockDatatable.draw();
                            },
                            error: function(xhr, textStatus, error) {
                                console.log(xhr.statusText);
                                console.log(textStatus);
                                console.log(error);
                            },
                        }).done(function(data) {});
                    },
                    errorPlacement: function(error, element) {
                        error.insertAfter(element);
                    }
                });
                
            });
        });
    });
</script>
<script>
    var scaleLineControl = new ol.control.ScaleLine();
    scaleLineControl.setUnits('metric');

    var map_ol = new ol.Map({
        // interactions: ol.interaction.defaults({mouseWheelZoom: false}).extend([i]),

        // layers: [new ol.layer.Tile({
        //             source: new ol.source.OSM()
        //         })],
        target: 'mapid',
        controls: [
            new ol.control.Zoom(),
            scaleLineControl
        ],
        tilePixelRatio: 1,
        view: view
    });
    var view_around = new ol.View({
        center: [0, 0],
        zoom: 0.05
    });

    var map_around = new ol.Map({
        // interactions: ol.interaction.defaults({mouseWheelZoom: false}).extend([i]),

        // layers: [new ol.layer.Tile({
        //             source: new ol.source.OSM()
        //         })],
        target: 'mapid',
        controls: [
            new ol.control.Zoom(),
            new ol.control.ScaleLine(),
            // new ol.control.FullScreen(),
            new ol.control.FullScreen({
                source: 'mapid'
            }),
            mousePositionControl,
        ],
        view: view_around
    });

</script>
