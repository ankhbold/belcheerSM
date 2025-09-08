<h3 class="p-2 pt-4 rounded-t-lg text-center items-center text-base font-medium text-gray-50 border-b border-gray-300 bg-gradient-to-r from-lime-700 to-lime-500">{{trans('display.Add_staff')}}</h3>
 <div class="kt_modal_backdrop hidden fixed inset-0 bg-black bg-opacity-50 z-40"></div>
<div class="rounded-b-lg overflow-y-auto h-auto space-y-3 form px-6 pb-4 bg-gray-50 py-2" id="prof-staff-add-div">
    <div class="flex items-center">
        <button type="button" id="close-button" class="hidden absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center" data-modal-toggle="kt_modal_add_profCompany">
            <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
            </svg>
            <span class="sr-only">Close modal</span>
        </button>
        <div class="relative fv-row w-1/2">
            <input type="hidden" name="prof_company_id" value="{{@$profCompany->id}}" id="company_id">
            <input type="hidden" name="person_id" value="{{@$profCompany->person_id}}" id="person_id">
            <label for="email" class="block mb-2 text-sm font-medium text-gray-900">{{trans('display.search_company')}}</label>
            <input type="text" name="register" id="person" class="bg-white border-0 shadow text-gray-900 text-sm rounded-lg focus:ring-lime-700 focus:border-lime-700 block w-full p-2.5" autocomplete="off" placeholder="АА12345678">
        </div>
        <div class="relative w-1/2 fv-row ml-2 pb-1">
            <label for="position" class="block mb-2 text-sm font-medium text-gray-900">{{trans('display.Position')}}</label>
            <select name="position_type_id" id="position" onchange="getSub()" class="block pr-2 py-2.5 pl-4 text-sm text-gray-900 bg-white border-0 shadow rounded-lg focus:ring-lime-700 focus:border-lime-700 w-full">
                <option value="" disable selected hidden>Албан тушаал сонгох</option>
                @foreach(@$positionCodeList as $position)
                <option value="{{@$position->id}}">{{@$position->name}}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="prof_staff_sub_class">

    </div>
    <div class="flex items-center gap-2 w-full">
        <button id="close-button" type="reset" class="w-1/2 text-lime-700 bg-white hover:bg-lime-50 focus:ring-4 focus:outline-none focus:ring-gray-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center shadow" data-kt-profStaff-edit-modal-action="cancel">{{trans('display.cancel')}}</button>
        <button type="submit" onclick="save_pro_staff()" class="w-1/2 text-white bg-gradient-to-r from-lime-700 to-lime-500 focus:ring-4 focus:outline-none focus:ring-lime-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center shadow" data-kt-profStaff-edit-modal-action="submit">{{trans('display.submit')}}</button>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://rawgit.com/RobinHerbots/jquery.inputmask/5.x/dist/jquery.inputmask.js"></script>
<script src="/js/plugins/jquery.inputmask/dist/jquery.inputmask.bundle.min.js"></script>
<script src="/js/plugins/jquery-typeahead/dist/typeahead.bundle.js"></script>
    <script src="/js/plugins/jquery-typeahead/dist/bloodhound.min.js"></script>
<script>
    $('#person').inputmask('Regex', {
        regex: "^[А-ЯӨҮа-яөү0-9]{2}[0-9]{8}$"
    });

    $("#person").typeahead(option, {
        name: 'person'
        , source: engine
        , limit: 10
        , displayKey: function(data) {
            return data.person_register + ': ' + data.name;
        }
        , templates: {
            empty: [
                '<div class="p-4 text-xs text-gray-700 bg-gray-100 rounded-lg" role="alert">' +
                '<span class="font-medium">{!! trans("display.search_no_result") !!}</span>' +
                '</div>'
            ]
            , suggestion: function(data) {
                if (data.first_name !== null) {
                    return '<div class="p-4 text-xs text-gray-700 bg-gray-100 rounded-lg" role="alert">' +
                        '<span class="font-medium">' + data.person_register + ': ' + data.name + ' ' + data.first_name + '</span>' +
                        '</div>'
                } else {
                    return '<div class="p-4 text-xs text-gray-700 bg-gray-100 rounded-lg">' + data.person_register + ': ' + data.name + '</div>'
                }
            }
        }
    }).on('typeahead:asyncrequest', function() {
        $(".tt-input").addClass('spinner');
    }).on('typeahead:asynccancel typeahead:asyncreceive', function() {
        $(".tt-input").removeClass('spinner');
    }).on('typeahead:selected', function(evt, data, name) {
        $("#person_id").val(data.person_id);

    }).on('typeahead:change', function(evt, data) {
        if (data === '') {
            $("#person_id").val('');
        }
    });

    function save_pro_staff() {
        prof_company_id = $('#company_id').val()
        person_id = $('#person_id').val()
        register = $('#person').val()
        position_type_id = $('#position').val()
        lastname = $('#last-name').val()
        firstname = $('#first-name').val()
        phone = $('#mobile-phone').val()
        email = $('#e-mail').val()
        role = $('#roles_id').val()
        //user_id = $user->id;
        username = $('#create-username').val()
        password = $('#password').val()
        password_confirm = $('#password-confirm').val()


        $.ajax({
            url: '/prof/staff/save'
            , type: 'GET'
            , data: {
                prof_company_id: prof_company_id
                , person_id: person_id
                , register: register
                , position_type_id: position_type_id
                , lastname: lastname
                , firstname: firstname
                , phone: phone
                , email: email
                , role: role,
                //user_id: $user->id;,
                username: username
                , password: password
                , password_confirm: password - confirm
            , }
            , beforeSend: function() {

            }
            , success: function(response) {
                $('#kt_modal_add_profStaff').find("#close-button").trigger('click');
                successSaveMessage();
                employeeDatatable.draw();
            }
            , error: function(xhr, textStatus, error) {
                console.log(xhr.statusText);
                console.log(textStatus);
                console.log(error);
            }
            , async: false
        }).done(function(data) {});
    }

</script>
{{-- <script>
var elementEditStaff = document.getElementById('fmodal');
var modalEditStaff = new bootstrap.Modal(elementEditStaff);

var cancelButtonEditStaff = elementEditStaff.querySelector('[data-kt-profStaff-edit-modal-action="cancel"]');

$(document).ready(function() {
    $('#reset-button').click(function() {
        modalEditStaff.hide();
    });

    $(cancelButtonEditStaff).click(function() {
        modalEditStaff.hide();
    });
});
</script> --}}
<script>
    var modal = $('#kt_modal_add_profStaff');
    var backdrop = $('.kt_modal_backdrop');

    var elementEditStaff = document.getElementById('fmodal');

    function showModal() {
        toggleModal(true, backdrop, modal);
    }

    // Function to hide the modal
    function hideModal() {
        toggleModal(false, backdrop, modal);
    }

    var cancelButtonEditStaff = elementEditStaff.querySelector('[data-kt-profStaff-edit-modal-action="cancel"]');
    cancelButtonEditStaff.addEventListener('click', function(e) {
        e.preventDefault();
        Swal.fire({
            text: "{{trans('messages.warning_like_stop_process')}}",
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
                hideModal(); // Call the function to hide the modal
            } else if (result.dismiss === 'cancel') {
                Swal.fire({
                    title: "{{trans('messages.success_cancel')}}",
                    confirmButtonText: "{{trans('messages.answer_got_it')}}",
                    confirmButtonColor: "#134e4a"
                });
            }
        });
    });
</script>
