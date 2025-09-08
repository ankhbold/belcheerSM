<div class="w-full">
    <div class="flex">
        <button type="button" id="back_to_list" class="bg-white hover:bg-lime-100 text-lime-700 rounded-lg px-4 py-2 shadow h-10 w-14">
            <div class="flex flex-row align-middle">
                <svg class="w-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" d="M7.707 14.707a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l2.293 2.293a1 1 0 010 1.414z" clip-rule="evenodd"></path>
                </svg>
            </div>
        </button>
        <div class="w-full ">
            <div class="mb-4 border-b border-gray-200">
                <ul class="flex flex-wrap -mb-px text-sm font-medium text-center" id="myTab" data-tabs-toggle="#main-info-tab" role="tablist">
                    <li class="mr-2" role="presentation">
                        <button id="tab1" class="inline-block p-4 rounded-t-lg border-b-2 border-white" id="profile-tab" data-tabs-target="#profile" type="button" role="tab" aria-controls="profile" aria-selected="false">Мэргэжлийн байгууллагын мэдээлэл</button>
                    </li>
                    <li class="mr-2" role="presentation">
                        <button id="tab2" class="inline-block p-4 rounded-t-lg border-b-2 border-white" id="employee-tab" data-tabs-target="#employee" type="button" role="tab" aria-controls="employee-tab" aria-selected="false">Ажилтан</button>
                    </li>
                </ul>
            </div>
            <div id="main-info-tab">
                <div class="bg-white/60 p-4 rounded-lg" id="profile" role="tabpanel" aria-labelledby="profile-tab" id="mainTab">
                    <form id="main-form" class="w-1/3">
                        <div class="mb-6 fv-row">
                            <label for="register" class="block mb-2 text-sm font-medium text-gray-900">{{trans('display.register_company')}}</label>
                            <input type="register" readonly id="register" name="company_register" class="bg-white border-0 shadow text-gray-900 text-sm rounded-lg focus:ring-lime-700 block w-full p-2.5" placeholder="" value="{{@$legalEntities->person_register}}">
                        </div>
                        <div class="mb-6 fv-row">
                            <label for="name" class="block  mb-2 text-sm font-medium text-gray-900">{{trans('display.name_company')}}</label>
                            <input type="name" readonly id="name" name="name" class="bg-white border-0 shadow text-gray-900 text-sm rounded-lg focus:ring-lime-700 block w-full p-2.5" placeholder="" value="{{@$legalEntities->name}}">
                        </div>
                        <div class="mb-6 fv-row">
                            <label for="director" class="block mb-2 text-sm font-medium text-gray-900">{{trans('display.director')}}</label>
                            <input type="director" id="director" readonly name="director" class="bg-white border-0 shadow text-gray-900 text-sm rounded-lg focus:ring-lime-700 block w-full p-2.5" placeholder="" value="{{@$person}}">
                        </div>
                        <div class="flex items-start mb-6 fv-row">
                            <div class="flex items-center h-5">
                                <input id="is_active" name="is_active" type="checkbox" class="w-5 h-5 bg-gray-50 border border-gray-300 text-lime-700 text-sm rounded-lg focus:ring-lime-700 block w-full p-2.5" required="" value="1" {{@$profCompany->is_active == true ? 'checked': ''}}>
                            </div>
                            <label for="is_active" class="ml-2 text-sm font-medium text-gray-900 focus:ring-lime-700 bg-gray-50">{{trans('display.validity')}}</label>
                        </div>
                        <button type="button" id="close" class="hidden" data-modal-toggle="kt_modal_add_profStaff">
                            <span class="sr-only">Close modal</span>
                        </button>
                        <div class="flex gap-2 items-center">
                            <button id="reset-button" type="button" class="bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center whitespace-nowrap" data-kt-profCompany-modal-action="cancel">{{trans('display.cancel')}} </button>
                            <button type="submit" id="main-submit" class="bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center whitespace-nowrap" data-kt-profCompany-edit-modal-action="submit">{{trans('display.submit')}}</button>
                        </div>
                    </form>
                </div>
                <div class="bg-white/60 hidden p-4 rounded-lg" id="employee" role="tabpanel" aria-labelledby="employee-tab">
                    <div class="card-toolbar">
                        <div class="flex justify-between items-center pb-4">
                            <div class="flex space-x-2" data-kt-prof-staff-table-filter="form">
                                <label for="table-search" class="sr-only">Search</label>
                                <div class="relative">
                                    <select id="search-prof-staff-position" class="block pr-2 py-2.5 pl-4 w-60 text-sm text-gray-900 bg-white shadow border-0 rounded-lg focus:ring-lime-700" data-placeholder="{{trans('display.parent_type')}}">
                                        <option value="" disabled selected hidden>{{trans('display.Position')}}</option>
                                        <option value="">Бүгд</option>
                                        @if(is_array(@$positionCodeList))
                                        @foreach($positionCodeList as $position)
                                        <option value="{{ $position->id }}"> {{ $position->name }}</option>
                                        @endforeach
                                        @endif
                                    </select>
                                </div>
                                <div class="relative">
                                    <div class="flex inset-y-0 left-0 items-center">
                                        <button type="submit" id="search-cancel-profCompanyStaff-settings" class="bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center whitespace-nowrap">{{trans('display.clear')}}</button>
                                    </div>
                                </div>
                                <div class="relative">
                                    <div class="flex inset-y-0 left-0 items-center">
                                        <button type="submit" id="search-button-profCompanyStaff-settings" class="bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center whitespace-nowrap" data-kt-prof-staff-table-filter="filter">{{trans('display.search')}}</button>
                                    </div>
                                </div>
                            </div>
                            {{-- <div class="kt_modal_backdrop hidden fixed inset-0 bg-black bg-opacity-50 z-40"></div> --}}
                            <div class="d-flex justify-content-end" data-kt-profStaff-table-toolbar="base">
                                <!--begin::Add profStaff-->
                                <button id="openModalButton" type="button" onclick="addProfStaff({{$profCompany->id}})" class="bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2.5 text-center inline-flex items-center whitespace-nowrap">
                                    {{trans('display.Add_staff')}}
                                </button>
                                <!--end::Add profStaff-->
                            </div>
                            {{-- <div id="kt_modal_add_profStaff" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 w-full md:inset-0 h-modal justify-center items-center">
                                <div class="relative p-4 w-full max-w-md h-full h-auto overflow-y flex items-center">
                                    <!-- Modal content -->
                                    <div class="kt_modal_backdrop hidden fixed inset-0 bg-black bg-opacity-50 z-40"></div>
                                    <div class="relative bg-white rounded-xl shadow">
                                        <button type="button" id="close-button" class="absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center" data-modal-toggle="kt_modal_add_profStaff">
                                            <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                            </svg>
                                            <span class="sr-only">Close modal</span>
                                        </button>
                                        <button id="prof-staff-add" class="hidden" type="button" data-modal-toggle="kt_modal_add_profStaff">
                                        </button>
                                        <div class="p-0" id="fmodal">
                                            <h3 class="p-2 pt-4 mb-2 rounded-t-lg text-center items-center text-base font-medium text-gray-50 border-b border-gray-300 bg-gradient-to-r from-lime-700 to-lime-700">Ажилтан нэмэх</h3>
                                            <form class="space-y-3 form pb-4 px-6" action="#" id="prof-staff-add-form" method="POST">
                                                <div class="flex items-center gap-2 w-full">
                                                    <div class="relative fv-row w-1/2">
                                                        <input type="hidden" name="prof_company_id" value="{{@$profCompany->prof_company_id}}" id="company_id" />
                                                        <input type="hidden" name="person_id" value="{{@$profCompany->person_id}}" id="person_id" />
                                                        <label for="email" class="block mb-2 text-sm font-medium text-gray-900">{{trans('display.search_company')}}</label>
                                                        <input type="text" name="register" id="person" class="bg-white border-0 shadow text-gray-900 text-sm rounded-lg focus:ring-lime-700 block w-full p-2.5" autocomplete="off" placeholder="АА12345678">
                                                    </div>
                                                    <div class="relative w-1/2 fv-row ml-2 pb-1">
                                                        <label for="position" class="block mb-2 text-sm font-medium text-gray-900">{{trans('display.Position')}}</label>
                                                        <select name="position_type_id" onchange="getSub()" class="block pr-2 py-2.5 pl-4 text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-lime-700 w-full" id="position">
                                                            <option value="" disable selected hidden>Албан тушаал сонгох</option>
                                                            @if(is_array(@$positionCodeList))
                                                            @foreach($positionCodeList as $position)
                                                                <option value="{{ $position->id }}">{{ $position->id }}: {{ $position->name }}</option>
                                                            @endforeach
                                                            @endif
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="prof_staff_sub_class">

                                                </div>
                                                <div class="flex items-center gap-2 w-full">
                                                    <button type="button" class="w-1/2 text-black bg-slate-200 focus:ring-4 focus:outline-none focus:ring-gray-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center" data-kt-profStaff-edit-modal-action="cancel">{{trans('display.cancel')}}</button>
                                                    <button type="submit" class="w-1/2 text-white bg-lime-700 focus:ring-4 focus:outline-none focus:ring-lime-700 font-medium rounded-lg text-sm px-5 py-2.5 text-center" data-kt-profStaff-edit-modal-action="submit">{{trans('display.submit')}}</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div> --}}
                            <div class="kt_modal_backdrop hidden fixed inset-0 bg-black bg-opacity-50 z-40"></div>
                            <div id="kt_modal_add_profStaff" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 w-full flex justify-center items-center">
                                <div class="relative p-4 w-full max-w-md h-full md:h-auto">
                                    <div class="relative bg-white rounded-xl shadow">
                                        <button id="close-button" type="button" class="absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center" data-modal-toggle="kt_modal_add_profStaff">
                                            <svg aria-hidden="true" class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                            </svg>
                                            <span class="sr-only">Close modal</span>
                                        </button>
                                        <div class="p-0" id="fmodal">
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <table class="w-full text-sm text-left text-gray-500" id="kt_table_employee">
                            <thead class="text-xs text-gray-700 bg-gray-50">
                                <tr>
                                    <th scope="col" class="py-1 px-6">{{trans('display.general_no')}}</th>
                                    <th scope="col" class="py-3 px-6">{{trans('display.general_first_name')}}</th>
                                    <th scope="col" class="py-3 px-6">{{trans('display.general_name')}}</th>
                                    <th scope="col" class="py-3 px-6">{{trans('display.register_company')}}</th>
                                    {{-- <th scope="col" class="py-3 px-6">Утасны дугаар</th> --}}
                                    <th scope="col" class="py-3 px-6">{{trans('display.Position')}}</th>
                                    <th scope="col" class="py-3 px-6">{{trans('display.action')}}</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white border-b">
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
        <script src="/js/plugins/datatables/media/js/jquery.dataTables.min.js"></script>
        <script src="/js/plugins/jquery-typeahead/dist/bloodhound.min.js"></script>
        <script src="/js/plugins/jquery.inputmask/dist/jquery.inputmask.bundle.min.js"></script>
        <script src="/js/plugins/jquery-typeahead/dist/typeahead.bundle.js"></script>
        <script src="/js/confirm/jquery-impromptu.js"></script>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.3/jquery.validate.min.js"></script>

        <script>
            var tab1 = document.getElementById("tab1");
            var tab2 = document.getElementById("tab2");

            tab1.addEventListener('click', function() {
                $('#profile').removeClass('hidden');
                $('#employee').addClass('hidden');
            })


            tab2.addEventListener('click', function() {
                $('#profile').addClass('hidden');
                $('#employee').removeClass('hidden');
            })

            $("#back_to_list").on("click", function() {
                $.ajax({
                    url: '/admin/prof/company/general',
                    type: 'GET',
                    success: function(response) {
                        $('#profstaff_container').html(response);
                    },
                    error: function(error) {
                        console.log("Error:", error);
                    }
                });

            });

            var elements = document.getElementById('main-info-tab')
            var forms = elements.querySelector('#main-form')
            var forms1_sub = elements.querySelector('.prof_staff_sub_class')
            var employeeDatatable;
            var table = document.getElementById('kt_table_employee');
            employeeDatatable = $("#kt_table_employee").DataTable({
                processing: true
                , serverSide: true
                , deferRender: true
                , autoWidth: false
                , responsive: true
                , lengthChange: false
                , searching: false
                , paginationType: "full_numbers",
                // lengthMenu: false,
                filter: false,

                language: {
                    "emptyTable": "{{trans('display.table_empty_table')}}"
                    , "info": "{{trans('display.table_info')}}"
                    , "infoEmpty": "{{trans('display.table_no_result')}}"
                    , "infoFiltered": "{{trans('display.table_sorted_from')}}"
                    , "infoThousands": ","
                    , "loadingRecords": "{{trans('display.table_loading')}}"
                    , "processing": "{{trans('display.table_processing')}}"
                    , "search": "{{trans('display.table_search')}}"
                    , "zeroRecords": "{{trans('display.table_zero_record')}}"
                    , "paginate": {
                        "first": "{{trans('display.table_first')}}"
                        , "last": "{{trans('display.table_last')}}"
                        , "next": "{{trans('display.table_next')}}"
                        , "previous": "{{trans('display.table_previous')}}"
                    }
                    , "aria": {
                        // "sortAscending": ": цагаан толгойн дарааллаар эрэмбэлэх",
                        // "sortDescending": ": цагаан толгойн эсрэг дарааллаар эрэмбэлэх"
                    }
                }
                , ajax: {
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                    , url: '/admin/prof/company/tab_general/datalist'
                    , dataType: "JSON"
                    , type: 'POST'
                    , data: function(d) {

                        d.profCompany = '{{$profCompany->id}}'
                        d.prof_staff_position = $('#search-prof-staff-position').val();
                        // d.search_code = $('#fertilizers-code').val();
                        // d.building_no = $('#building_no_search').val();
                        // d.admin_unit1 = $('#au_level1').val();
                    }
                }
                , columns: [{
                        data: null
                        , render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        }
                        , width: "30px"
                    }
                    , {
                        data: 'name'
                        , defaultValue: ''
                    }
                    , {
                        data: 'first_name'
                        , defaultValue: ''
                    }
                    , {
                        data: 'person_register'
                        , defaultValue: ''
                    }
                    , {
                        data: 'mobile_phone'
                        , defaultValue: ''

                    }, {
                        data: 'position'
                        , defaultValue: ''
                    }
                    , {
                        data: 'action'
                        , width: "150px"
                    }
                ]
                , columnDefs: [{
                        searchable: false
                        , orderable: false
                        , targets: [0, 3]
                    }
                    , {
                        class: "text-center"
                        , targets: [0, 5]
                    }
                , ]
                , order: [
                    [1, "asc"]
                ]
            , })
            employeeDatatable.on('draw', function() {

            });

            var filterForm = document.querySelector('[data-kt-prof-staff-table-filter="form"]');
            var filterButton = filterForm.querySelector('[data-kt-prof-staff-table-filter="filter"]');
            var selectOptions = filterForm.querySelectorAll('select');
            // Filter prof-staffDatatable on submit
            filterButton.addEventListener('click', function() {
                var filterString = '';

                selectOptions.forEach((item, index) => {
                    if (item.value && item.value !== '') {
                        if (index !== 0) {
                            filterString += ' ';
                        }
                        filterString += item.value;
                    }
                });
                employeeDatatable.draw();
            });


            {{-- var submitButtonStaff = elements.querySelector('[data-kt-profStaff-edit-modal-action="submit"]');
            submitButtonStaff.addEventListener('click', e => {
                var pass = document.getElementById("password").value;
                var pass_con = document.getElementById("password-confirm").value;
                if (pass != pass_con) {
                    alert("Нууц үг алдаатай!");
                } else {
                    e.preventDefault();
                    // Validate form before submit
                    if (validator1 && validator2) {
                        validator2.validate().then(function(status) {

                            if (status == 'Valid') {
                                var form_data = new FormData(forms1);
                                var id = $("#person_id").val();

                                $.ajax({
                                    url: '/admin/prof/company/' + id + '/tab_general'
                                    , type: 'POST'
                                    , data: $('#prof-staff-add-form').serialize()
                                    , beforeSend: function() {

                                    }
                                    , success: function(response) {
                                        if (response.status != true && response.status != false) {
                                            alert(response.status);
                                        } else if (response.status == true) {
                                            // Show loading indication
                                            $(".prof_staff_sub_class").empty();
                                            $("#position").val("");
                                            submitButtonStaff.setAttribute('data-kt-indicator', 'on');

                                            // Disable button to avoid multiple click
                                            submitButtonStaff.disabled = true;

                                            // Simulate form submission. For more info check the plugin's official documentation: https://sweetalert2.github.io/
                                            setTimeout(function() {
                                                // Remove loading indication
                                                submitButtonStaff.removeAttribute('data-kt-indicator');

                                                // Enable button
                                                submitButtonStaff.disabled = false;

                                                // Show popup confirmation
                                                successSaveMessage();
                                                $('#kt_modal_add_profStaff').find("#close-button").trigger('click');
                                                employeeDatatable.draw();
                                        
                                                //form.submit(); // Submit form
                                            }, 2000);

                                        } else {
                                            errorSaveMessage();
                                        }
                                    }
                                    , error: function(xhr, textStatus, error) {
                                        console.log(xhr.statusText);
                                        console.log(textStatus);
                                        console.log(error);
                                    }
                                    , async: false,
                                    // contentType: false,
                                    // processData: false
                                }).done(function(data) {});

                            } else {
                                // Show popup warning. For more info check the plugin's official documentation: https://sweetalert2.github.io/
                                Swal.fire({
                                    text: "{{trans('messages.error_required_value_null')}}"
                                    , icon: "error"
                                    , buttonsStyling: false
                                    , confirmButtonText: "{{trans('messages.answer_got_it')}}"
                                    , customClass: {
                                        confirmButton: "btn btn-primary"
                                    }
                                });
                            }
                        });
                    }
                }
            }); --}}
            var option = {
                hint: true
                , highlight: true
                , minLength: 5
                , cache: false
                , dynamic: true
                , limit: Infinity
            }
            var engine = new Bloodhound({
                datumTokenizer: Bloodhound.tokenizers.whitespace
                , queryTokenizer: Bloodhound.tokenizers.whitespace
                , remote: {
                    url: '{!! route('prof.company.person.search') !!}?query=%QUERY'
                    , wildcard: '%QUERY'
                }
            });

            var elementEdit = document.getElementById('main-info-tab');
            //mergejliin baiguullagiin cancel button _begin_
            var cancelButtonEdit = elementEdit.querySelector('[data-kt-profCompany-modal-action="cancel"]');
            cancelButtonEdit.addEventListener('click', e => {
                e.preventDefault();
                Swal.fire({
                    title: "{{trans('messages.warning_like_stop_process')}}"
                    , type: "info"
                    , showCancelButton: true
                    , confirmButtonText: "{{trans('messages.confirm_stop')}}"
                    , confirmButtonColor: "#134e4a"
                    , cancelButtonText: "{{trans('messages.no_return')}}"
                    , cancelButtonColor: "#999999"
                    , reverseButtons: true
                    , focusConfirm: false
                    , focusCancel: true
                }).then(function(result) {
                    if (result.value) {
                        window.location.replace("/admin/prof/company/");
                    } else if (result.dismiss === 'cancel') {
                        Swal.fire({
                            title: "{{trans('messages.success_cancel')}}"
                            , confirmButtonText: "{{trans('messages.answer_got_it')}}"
                            , confirmButtonColor: "#134e4a"
                        , });
                    }
                });
            });
            //mergejliin baiguullagiin cancel button _end_


            // mergejliin baiguullaga iin submit _begin_
            var submitButtonEdit = elements.querySelector('[data-kt-profCompany-edit-modal-action="submit"]');
            submitButtonEdit.addEventListener('click', e => {
                e.preventDefault();
                // Validate form before submit
                if (validator) {
                    validator.validate().then(function(status) {
                        if (status == 'Valid') {
                            var form_data = new FormData(forms);
                            var id = $("#person_id").val();

                            $.ajax({
                                url: '/admin/prof/company/' + id
                                , type: 'PUT'
                                , data: $('#main-form').serialize()
                                , beforeSend: function() {

                                }
                                , success: function(response) {
                                    if (response.status == true) {
                                        submitButtonEdit.setAttribute('data-kt-indicator', 'on');
                                        submitButtonEdit.disabled = true;

                                        // Simulate form submission. For more info check the plugin's official documentation: https://sweetalert2.github.io/
                                        setTimeout(function() {
                                            // Remove loading indication
                                            submitButtonEdit.removeAttribute('data-kt-indicator');

                                            // Enable button
                                            submitButtonEdit.disabled = false;

                                            successSaveMessage();
                                            window.location.replace("/admin/prof/company/");
                                            formulaOrderDatatable.draw();

                                            //form.submit(); // Submit form
                                        }, 2000);

                                    } else {
                                        Swal.fire({
                                            text: "{{trans('messages.error_save')}}"
                                            , icon: "error"
                                            , buttonsStyling: false
                                            , confirmButtonText: "{{trans('messages.answer_got_it')}}"
                                            , customClass: {
                                                confirmButton: "btn btn-primary"
                                            }
                                        });
                                    }
                                }
                                , error: function(xhr, textStatus, error) {
                                    console.log(xhr.statusText);
                                    console.log(textStatus);
                                    console.log(error);
                                }
                                , async: false,
                                // contentType: false,
                                // processData: false
                            }).done(function(data) {});

                        } else {
                            // Show popup warning. For more info check the plugin's official documentation: https://sweetalert2.github.io/
                            Swal.fire({
                                text: "{{trans('messages.error_required_value_null')}}"
                                , icon: "error"
                                , buttonsStyling: false
                                , confirmButtonText: "{{trans('messages.answer_got_it')}}"
                                , customClass: {
                                    confirmButton: "btn btn-primary"
                                }
                            });
                        }
                    });
                }
            });
            // mergejliin baiguullaga iin submit _end_
            //profStaff vildlvvd _begin_
            function deleteProfStaff(id, person_id) {
                Swal.fire({
                    title: "{{trans('messages.warning_confirm_delete')}}"
                    , type: "info"
                    , showCancelButton: true
                    , confirmButtonText: "{{trans('messages.answer_yes')}}"
                    , confirmButtonColor: "#134e4a"
                    , cancelButtonText: "{{trans('messages.answer_no')}}"
                    , cancelButtonColor: "#999999"
                    , reverseButtons: true
                    , focusConfirm: false
                    , focusCancel: true
                }).then(function(result) {
                    if (result.value) {
                        $.ajax({
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            }
                            , url: '/admin/prof/company/' + id + '/tab_general/' + person_id
                            , type: 'DELETE'
                            , beforeSend: function() {}
                            , success: function(response) {
                                if (response) {
                                    Swal.fire({
                                        title: "{{trans('messages.success_delete')}}"
                                        , confirmButtonText: "{{trans('messages.answer_got_it')}}"
                                        , confirmButtonColor: "#134e4a"
                                    , }).then(function() {
                                        // Refresh the page
                                       employeeDatatable.draw();
                                    });
                                } else {
                                    Swal.fire({
                                        title: "{{trans('messages.error_delete')}}"
                                        , confirmButtonText: "{{trans('messages.answer_got_it')}}"
                                        , confirmButtonColor: "#134e4a"
                                    , });
                                }
                            }
                            , error: function(xhr, textStatus, error) {
                                console.log(xhr.statusText);
                                console.log(textStatus);
                                console.log(error);
                            }
                            , async: false
                        });
                    } else if (result.dismiss === 'cancel') {
                        Swal.fire({
                            title: "{{trans('messages.cancel_delete')}}"
                            , confirmButtonText: "{{trans('messages.answer_got_it')}}"
                            , confirmButtonColor: "#134e4a"
                        , });
                    }
                });
            };

            var modal = $('#kt_modal_add_profStaff');
            var backdrop = $('.kt_modal_backdrop');
            
            $('#close-button').on('click', function () {
                toggleModal(false, modal, backdrop);
            });

            function editProfStaff(id, person_id) {
                toggleModal(true, modal, backdrop);
            $("#prof-staff-add").trigger('click');
            $('#fmodal').html('');
            $.get('/admin/prof/company/' + id + '/tab_general/edit', function(data) {
                $('#fmodal').html(data);
                $('#prof-staff-edit-form').validate({
                    ignore: [],
                    highlight: function(element) {
                        $(element).parents('.form-group').addClass('has-error has-feedback');
                    },
                    unhighlight: function(element) {
                        $(element).parents('.form-group').removeClass('has-error');
                    },
                    submitHandler: function(form) {
                        $.ajax({
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            url: '/admin/prof/company/' + id + '/tab_general/' + person_id,
                            type: 'PUT',
                            data: $('#prof-staff-edit-form').serialize(),
                            beforeSend: function() {
                            },
                            success: function(response) {
                                console.log("ddddd");
                                $('#prof-staff-edit-form').find("#close-button").trigger('click');
                                Swal.fire({
                                    title: "{{trans('messages.success_edit')}}",
                                    confirmButtonText: "{{trans('messages.answer_got_it')}}",
                                    confirmButtonColor: "#134e4a"
                                });
                                employeeDatatable.draw();
                            },
                            error: function(xhr, textStatus, error) {
                                console.log(xhr.statusText);
                                console.log(textStatus);
                                console.log(error);
                            },
                            async: false
                        }).done(function(data) {
                        });
                    },
                    errorPlacement: function(error, element) {
                        error.insertAfter(element);
                    }
                });
                var cancelButtonEdit = elementEdit.querySelector('[data-kt-prof-staff-edit-detail-modal-action="cancel"]');
                cancelButtonEdit.addEventListener('click', e => {
                    e.preventDefault();
                    Swal.fire({
                        title: "{{trans('messages.warning_like_stop_process')}}",
                        type: "info",
                        showCancelButton: true,
                        confirmButtonText: "{{trans('messages.confirm_stop')}}",
                        confirmButtonColor: "#134e4a",
                        cancelButtonText: "{{trans('messages.no_return')}}",
                        cancelButtonColor: "#999999",
                        reverseButtons: true,
                        focusConfirm: false,
                        focusCancel: true
                    }).then(function(result) {
                        if (result.value) {
                            $('#kt_modal_add_profStaff').find("#close-button").trigger('click');
                        } else if (result.dismiss === 'cancel') {
                            Swal.fire({
                                title: "{{trans('messages.success_cancel')}}",
                                confirmButtonText: "{{trans('messages.answer_got_it')}}",
                                confirmButtonColor: "#134e4a"
                            });
                        }
                    });
                });
            });
        }            

            function addProfStaff(id) {
                toggleModal(true, modal, backdrop);
                $("#prof-staff-add").trigger('click');
                $("#fmodal").html('');
                $.get('/admin/prof/company/' + id + '/tab_general/create', function(data) {
                    $("#fmodal").html(data);
                    {{-- $('#prof-staff-add-form').validate({
                        ignore: []
                        , highlight: function(element) {
                            $(element).parents('.form-group').addClass('has-error has-feedback');
                        }
                        , unhighlight: function(element) {
                            $(element).parents('.form-group').removeClass('has-error');
                        }
                        , errorPlacement: function(error, element) {
                            error.insertAfter(element);
                        }
                    }); --}}
                });
            }
            
                    
            var cancelButtonProfStaff = elementEdit.querySelector('[data-kt-profStaff-edit-modal-action="cancel"]');
            $(document).ready(function() {
                $('#reset-button').click(function() {
                    toggleModal(false); // Call the function to close the modal
                });

                $(document).on('click', '#close-button', function() {
                    toggleModal(false);
                });

                $('#openModalButton').on('click', function() {
                    toggleModal(true);
                });
            });

        </script>
        <script>
            function getSub() {
                var person_id = document.getElementById('person_id');
                $.ajax({
                    url: '/prof/staff/sub'
                    , type: 'GET'
                    , data: $(person_id).serialize()
                    , beforeSend: function() {

                    }
                    , success: function(response) {

                        $('.prof_staff_sub_class').html(response)
                    }
                    , error: function(xhr, textStatus, error) {
                        console.log(xhr.statusText);
                        console.log(textStatus);
                        console.log(error);
                    }
                    , async: false
                }).done(function(data) {});
            }

            function subClose() {
                $(".prof_staff_sub_class").empty();
            }

            $("#close-button").on('click', function() {
                $(".prof_staff_sub_class").empty();
                $("#position").val("");
            });

        </script>
        <script>
            // tsewerleh towch darah vyd hailtuudiig tsewerleneeee
            $('#search-cancel-profCompanyStaff-settings').on('click', function() {
                $('#search-prof-staff-position').val('');
                $("#search-button-profCompanyStaff-settings").trigger('click');
            })

        </script>
