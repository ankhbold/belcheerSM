<h3
    class="p-2 pt-4 rounded-t-lg text-center items-center text-xl font-medium text-white bg-gradient-to-r from-lime-700 to-lime-300">
    {{ trans('display.general_add') }}</h3>
<form action="#" method="POST" class="rounded-b-lg overflow-y-auto h-[500px] space-y-3 form px-6 bg-gray-50 py-2"
    id="kt_modal_add_legalEntities_type_form">
    <div class="fv-row text-sm flex gap-4 items-center" id="selection" onclick="LegalEntites()">
        <div class="flex items-center mr-4">
            <input id="person_type" type="radio" name="legal" checked value="person_type"
                class="w-4 h-4 text-lime-500 bg-gray-100 border-gray-300 focus:ring-lime-500">
            <label for="person_type"
                class="ml-2 text-gray-600 text-sm font-normal">{{ trans('display.person') }}</label>
        </div>
        <div class="flex items-center mr-4">
            <input id="company_type" type="radio" name="legal" value="company_type"
                class="w-4 h-4 text-lime-500 bg-gray-100 border-gray-300 focus:ring-lime-500">
            <label for="company_type"
                class="ml-2 text-gray-600 text-sm font-normal">{{ trans('display.company') }}</label>
        </div>
    </div>
    <div id="person" class="flex flex-col gap-2">
        <div class="fv-row flex items-center gap-2 w-full">
            <div class="relative w-full">
                <label for="legal_person_type"
                    class="block text-xs font-normal text-gray-600 mb-1">{{ trans('display.general_type') }}</label>
                <select id="legal_person_type" required name="type"
                    class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5">
                    <option value="" disabled selected hidden>{{ trans('display.general_type') }}</option>
                    @foreach (@$personTypes as $person)
                        <option value="{{ @$person->code }}">{{ @$person->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <div class="relative w-1/2">
                <label for="first_name"
                    class="block text-xs font-normal text-gray-600 mb-1">{{ trans('display.general_first_name') }}</label>
                <input type="text" name="first_name" required autocomplete="off" id='first_name'
                    placeholder="{{ trans('display.general_first_name') }}"
                    class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5"
                    placeholder="{{ trans('display.general_name') }}" value="">
            </div>
            <div class="relative w-1/2">
                <label for="name"
                    class="block text-xs font-normal text-gray-600 mb-1">{{ trans('display.general_name') }}</label>
                <input type="text" name="name" required autocomplete="off" id="last_name"
                    placeholder="{{ trans('display.general_name') }}"
                    class="@error('title') is-invalid @enderror bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5"
                    value="">
            </div>
            @error('title')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="flex items-center gap-2 w-full">
            <div class="relative w-1/2">
                <label for="person_register"
                    class="block text-xs font-normal text-gray-600 mb-1">{{ trans('display.general_register') }}</label>
                <input type="text" name="person_register" required autocomplete="off" id="register"
                    placeholder="АА12345678"
                    class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5"
                    value="">
            </div>
            <div class="relative w-1/2">
                <label for="date"
                    class="block text-xs font-normal text-gray-600 mb-1">{{ trans('display.birth_date') }}</label>
                <input type="date" name="date" required autocomplete="off" id="date"
                    placeholder="{{ trans('display.date') }}"
                    class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5"
                    value="">
            </div>
        </div>
        <div class="relative">
            <label for="gender" name="gender" id="gender" required
                class="block text-xs font-normal text-gray-600 mb-1">{{ trans('display.gender') }}</label>
            <div class="text-sm flex gap-4 items-center">
                <div class="flex items-center mr-4">
                    <input type="radio" name="gender" id="male" placeholder="{{ trans('display.male') }}"
                        value="1" class="w-4 h-4 text-lime-500 bg-gray-100 border-gray-300 focus:ring-lime-500">
                    <label for="male"
                        class="ml-2 text-gray-600 text-sm font-normal">{{ trans('display.male') }}</label>
                </div>
                <div class="flex items-center mr-4">
                    <input type="radio" name="gender" id="female" placeholder="{{ trans('display.female') }}"
                        value="2" class="w-4 h-4 text-lime-500 bg-gray-100 border-gray-300 focus:ring-lime-500">
                    <label for="female"
                        class="ml-2 text-gray-600 text-sm font-normal">{{ trans('display.female') }}</label>
                </div>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <div class="relative w-1/2">
                <label for="phone"
                    class="block text-xs font-normal text-gray-600 mb-1">{{ trans('display.general_phone_number') }}</label>
                <input type="tel" required name="phone" autocomplete="off" id="phone"
                    placeholder="{{ trans('display.general_phone_number') }}"
                    class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5"
                    value="">
            </div>
            <div class="relative w-1/2">
                <label for="e_mail"
                    class="block text-xs font-normal text-gray-600 mb-1">{{ trans('display.general_email') }}</label>
                <input type="email" name="e_mail" id="e_mail" required autocomplete="off"
                    placeholder="{{ trans('display.general_email') }}"
                    class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5"
                    value="">
            </div>
        </div>
        <div class="fv-row flex items-center gap-2 w-full">
            <div class="relative w-1/2">
                <label for="countries"
                    class="block text-xs font-normal text-gray-600 mb-1">{{ trans('display.general_country') }}</label>
                <select id="countries" name="countries" required
                    class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5">
                    @foreach (@$countries as $country)
                        <option value="{{ $country->id }}" @if ($country->id == 2521523) selected @endif>
                            {{ $country->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="relative w-1/2">
                <label for="admin_unit1"
                    class="block text-xs font-normal text-gray-600 mb-1">{{ trans('display.admin_unit1') }}</label>
                <select id="admin_unit1" required name="admin_unit1"
                    class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5">
                    <option value="" disabled selected hidden>{{ trans('display.admin_unit1') }}</option>
                    @foreach (@$aulevel1 as $au1)
                        <option value="{{ @$au1->id }}">{{ @$au1->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="fv-row flex items-center gap-2 w-full">
            <div class="relative w-1/2">
                <label for="admin_unit2"
                    class="block text-xs font-normal text-gray-600 mb-1">{{ trans('display.admin_unit2') }}</label>
                <select id="admin_unit2" name="admin_unit2" required
                    class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5">
                    <option value="" disabled selected hidden>{{ trans('display.admin_unit2') }}</option>
                </select>
            </div>
            <div class="relative w-1/2">
                <label for="admin_unit3"
                    class="block text-xs font-normal text-gray-600 mb-1">{{ trans('display.admin_unit3') }}</label>
                <select id="admin_unit3" name="admin_unit3" required
                    class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5">
                    <option value="" disabled selected hidden>{{ trans('display.admin_unit3') }}</option>
                </select>
            </div>
        </div>
        <div class="fv-row flex items-center gap-2 w-full">
            <div class="relative w-1/2">
                <label for="street_name"
                    class="block text-xs font-normal text-gray-600 mb-1">{{ trans('display.street') }}</label>
                <input type="text" name="street_name" id="street_name" autocomplete="off"
                    placeholder="{{ trans('display.street') }}"
                    class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5"
                    value="">
            </div>
            <div class="relative w-1/2">
                <label for="khaskhaa"
                    class="block text-xs font-normal text-gray-600 mb-1">{{ trans('display.khashaa') }}</label>
                <input type="text" name="khaskhaa" id="khaskhaa" autocomplete="off"
                    placeholder="{{ trans('display.khashaa') }}"
                    class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5"
                    value="">
            </div>
        </div>
        <div class="relative">
            <label for="town_local_name"
                class="block text-xs font-normal text-gray-600 mb-1">{{ trans('display.town_or_local_name') }}</label>
            <input type="text" name="town_local_name" id="town_local_name" autocomplete="off"
                placeholder="{{ trans('display.town_or_local_name') }}"
                class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5"
                value="">
        </div>
        <div class="fv-row flex items-center gap-2 w-full">
            <div class="relative w-1/2">
                <label for="apartment_number"
                    class="block text-xs font-normal text-gray-600 mb-1">{{ trans('display.apartment') }}</label>
                <input type="text" name="apartment_number" id="apartment_number" autocomplete="off"
                    placeholder="{{ trans('display.apartment') }}"
                    class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5"
                    value="">
            </div>
            <div class="relative w-1/2">
                <label for="entrance_number"
                    class="block text-xs font-normal text-gray-600 mb-1">{{ trans('display.entrance') }}</label>
                <input type="text" name="entrance_number" id="entrance_number" autocomplete="off"
                    placeholder="{{ trans('display.entrance') }}"
                    class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5"
                    value="">
            </div>
        </div>
    </div>
    <div id="company" class="flex flex-col gap-2">
        <div class="fv-row flex items-center gap-2 w-full">
            <div class="relative w-full">
                <label for="legal_company_type"
                    class="block text-xs font-normal text-gray-600 mb-1">{{ trans('display.general_type') }}</label>
                <select id="legal_company_type" name="company_type" required
                    class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5">
                    <option value="" disabled selected hidden>{{ trans('display.general_type') }}</option>
                    @foreach (@$companyTypes as $company)
                        <option value="{{ @$company->code }}">{{ @$company->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <div class="relative w-1/2">
                <label for="company_register"
                    class="block text-xs font-normal text-gray-600 mb-1">{{ trans('display.company_register') }}</label>
                <input type="number" name="company_register" required autocomplete="off" id="company_register"
                    placeholder="{{ trans('display.company_register') }}"
                    class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5"
                    value="{{ @$legalEntities->register }}">
            </div>
            <div class="relative w-1/2">
                <label for="company_name"
                    class="block text-xs font-normal text-gray-600 mb-1">{{ trans('display.general_name') }}</label>
                <input type="text" name="company_name" id="company_name" required autocomplete="off"
                    placeholder="Компани нэр"
                    class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5"
                    value="">
            </div>
        </div>
        <div class="relative w-full">
            <label for="company_email"
                class="block text-xs font-normal text-gray-600 mb-1">{{ trans('display.company_email') }}</label>
            <input type="email" name="company_email" id="company_email" required autocomplete="off"
                placeholder="Компанийн и-мэйл хаяг"
                class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5"
                value="">
        </div>
        <div class="flex items-center gap-2">
            <div class="relative w-1/2">
                <label for="company_phone"
                    class="block text-xs font-normal text-gray-600 mb-1">{{ trans('display.company_phone') }}</label>
                <input type="text" name="company_phone" id="company_phone" required autocomplete="off"
                    placeholder="{{ trans('display.company_phone') }}"
                    class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5"
                    value="">
            </div>
            <div class="relative w-1/2">
                <label for="company_website"
                    class="block text-xs font-normal text-gray-600 mb-1">{{ trans('display.company_website') }}</label>
                <input type="text" name="company_website" id="company_website" autocomplete="off"
                    placeholder="{{ trans('display.company_website') }}"
                    class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5"
                    value="">
                <span class="invisible phone-error text-sm text-red-500"></span>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <div class="relative w-1/2">
                <label for="contact_person_surname"
                    class="block text-xs font-normal text-gray-600 mb-1">{{ trans('display.contact_person_surname') }}</label>
                <input type="text" name="contact_person_surname" id="contact_person_surname" required
                    autocomplete="off" placeholder="{{ trans('display.contact_person_surname') }}"
                    class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5"
                    value="">
            </div>
            <div class="relative w-1/2">
                <label for="contact_person_firstname"
                    class="block text-xs font-normal text-gray-600 mb-1">{{ trans('display.contact_person_firstname') }}</label>
                <input type="text" name="contact_person_firstname" id="contact_person_firstname" required
                    autocomplete="off" placeholder="{{ trans('display.contact_person_firstname') }}"
                    class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5"
                    value="">
            </div>
        </div>
        <div class="relative w-full">
            <label for="contact_person_position"
                class="block text-xs font-normal text-gray-600 mb-1">{{ trans('display.contact_person_position') }}</label>
            <input type="text" name="contact_person_position" id="contact_person_position" required
                autocomplete="off" placeholder="{{ trans('display.contact_person_position') }}"
                class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5"
                value="">
        </div>
        <div class="fv-row flex items-center gap-2 w-full">
            <div class="relative w-1/2">
                <label for="bank"
                    class="block text-xs font-normal text-gray-600 mb-1">{{ trans('display.choose_bank') }}</label>
                <select id="bank" name="company_bank"
                    class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5"
                    id="parent-type">
                    <option value="" disabled selected hidden>{{ trans('display.choose_bank') }}</option>
                    @foreach (@$banks as $bank)
                        <option value="{{ @$bank->id }}">{{ @$bank->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="relative w-1/2">
                <label for="bank_account_number"
                    class="block text-xs font-normal text-gray-600 mb-1">{{ trans('display.bank_no') }}</label>
                <input type="text" name="bank_account_number" id="bank_account_number" autocomplete="off"
                    placeholder="{{ trans('display.bank_no') }}"
                    class="bg-white shadow border-0 focus:ring-0 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5"
                    value="">
            </div>
        </div>
    </div>
    <div class="flex items-center gap-2 w-full pt-0">
        <button type="reset"
            class="w-1/2 text-lime-700 bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-sm mb-1 px-5 py-2.5 text-center"
            id="reset-button" data-kt--type-add-modal-action="cancel">
            <span class="indicator-label">{{ trans('display.cancel') }}</span>
        </button>
        <button type="submit"
            class="w-1/2 text-white bg-gradient-to-r from-lime-700 to-lime-300 shadow font-medium rounded-lg text-sm mb-1 px-5 py-2.5 text-center"
            id="submit-button" data-kt--type-add-modal-action="kt_modal_add_legalEntities_type_form">
            <span class="indicator-label">{{ trans('display.submit') }}</span>
        </button>
    </div>
</form>
<script src="/js/plugins/jquery.inputmask/dist/jquery.inputmask.bundle.min.js"></script>
<script src="/js/plugins/jquery-validation/dist/jquery.validate.js"></script>

<script>
    //input mask
    $('#first_name').on('input', function() {
        var inputValue = this.value;

        var mongolianPattern = /^[А-ЯӨҮа-яөү-]*$/;
        if (!mongolianPattern.test(inputValue)) {
            this.value = inputValue.replace(/[^А-ЯӨҮа-яөү-]/g, '');
        }

        this.value = this.value.charAt(0).toUpperCase() + this.value.slice(1).toLowerCase();
    });

    $('#last_name').on('input', function() {
        var inputValue = this.value;

        var mongolianPattern = /^[А-ЯӨҮа-яөү-]*$/;
        if (!mongolianPattern.test(inputValue)) {
            this.value = inputValue.replace(/[^А-ЯӨҮа-яөү-]/g, '');
        }

        this.value = this.value.charAt(0).toUpperCase() + this.value.slice(1).toLowerCase();
    });

    $('#register').inputmask('Regex', {
        regex: "^[А-ЯӨҮа-яөү]{2}[0-9]{8}$"
    });

    $('#register').on('input', function() {
        this.value = this.value.toUpperCase();
    });

    $('#phone').inputmask('Regex', {
        regex: "^[0-9]{8}$"
    });


    $('#contact_person_surname').on('input', function() {
        var inputValue = this.value;

        var mongolianPattern = /^[А-ЯӨҮа-яөү]*$/;
        if (!mongolianPattern.test(inputValue)) {
            this.value = inputValue.replace(/[^А-ЯӨҮа-яөү]/g, '');
        }

        this.value = this.value.charAt(0).toUpperCase() + this.value.slice(1).toLowerCase();
    });

    $('#contact_person_firstname').on('input', function() {
        var inputValue = this.value;

        var mongolianPattern = /^[А-ЯӨҮа-яөү]*$/;
        if (!mongolianPattern.test(inputValue)) {
            this.value = inputValue.replace(/[^А-ЯӨҮа-яөү]/g, '');
        }

        this.value = this.value.charAt(0).toUpperCase() + this.value.slice(1).toLowerCase();
    });

    $('#company_phone').inputmask('Regex', {
        regex: "^[0-9]{8}$"
    });

    //au_levels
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
                beforeSend: function() {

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
                // dataType: 'json',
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

    $("#selection").trigger('click');

    function LegalEntites() {
        var person_val = $("#person").val();
        var company_val = $("#company").val();
        var person_legal_type = document.getElementById("legal_company_type");
        var person_name = document.getElementById("first_name");
        var last_name = document.getElementById("last_name");
        var person_register = document.getElementById("register");
        var person_date = document.getElementById("date");
        var maleInput = document.getElementById("male");
        var femaleInput = document.getElementById("female");
        var person_phone = document.getElementById("phone");
        //var person_mail = document.getElementById("a");
        var person_mail = document.getElementById("e_mail");
        var person_au1 = document.getElementById("admin_unit1");
        var person_au2 = document.getElementById("admin_unit2");
        var person_au3 = document.getElementById("admin_unit3");
        var person_street = document.getElementById("street_name");
        var person_khashaa = document.getElementById("khaskhaa");
        var person_town = document.getElementById("town_local_name");
        var person_ap_no = document.getElementById("apartment_number");
        var person_ent_no = document.getElementById("entrance_number");
        var person_type = document.getElementById("legal_person_type");

        var company_legal_type = document.getElementById("legal_company_type");
        var company_name = document.getElementById("company_name");
        var company_email = document.getElementById("company_email");
        var company_register = document.getElementById("company_register");
        var company_phone = document.getElementById("company_phone");
        var company_website = document.getElementById("company_website");
        var company_bank = document.getElementById("bank");
        var company_bank_number = document.getElementById("bank_account_number");
        var contact_person_surname = document.getElementById("contact_person_surname");
        var contact_person_firstname = document.getElementById("contact_person_firstname");
        var contact_person_position = document.getElementById("contact_person_position");



        if ($("#person_type").is(":checked")) {
            $("#person").show();
            $("#company").hide();
            person_name.disabled = false;
            person_legal_type.disabled = false;
            last_name.disabled = false;
            person_register.disabled = false;
            person_date.disabled = false;
            maleInput.disabled = false;
            femaleInput.disabled = false;
            person_phone.disabled = false;
            person_mail.disabled = false;
            person_au1.disabled = false;
            person_au2.disabled = false;
            person_au3.disabled = false;
            person_street.disabled = false;
            person_khashaa.disabled = false;
            person_town.disabled = false;
            person_ap_no.disabled = false;
            person_ent_no.disabled = false;
            person_type.disabled = false;

            company_legal_type.disabled = true;
            company_name.disabled = true;
            company_email.disabled = true;
            company_register.disabled = true;
            company_phone.disabled = true;
            company_website.disabled = true;
            company_bank.disabled = true;
            company_bank_number.disabled = true;
            contact_person_surname.disabled = true;
            contact_person_firstname.disabled = true;
            contact_person_position.disabled = true;

        } else if ($("#company_type").is(":checked")) {
            $("#person").hide();
            $("#company").show();
            person_name.disabled = true;
            person_legal_type.disabled = true;
            last_name.disabled = true;
            person_register.disabled = true;
            person_date.disabled = true;
            person_phone.disabled = true;
            person_mail.disabled = true;
            maleInput.disabled = true;
            femaleInput.disabled = true;
            person_au1.disabled = true;
            person_au2.disabled = true;
            person_au3.disabled = true;
            person_street.disabled = true;
            person_khashaa.disabled = true;
            person_town.disabled = true;
            person_ap_no.disabled = true;
            person_ent_no.disabled = true;
            person_type.disabled = true;

            company_legal_type.disabled = false;
            company_name.disabled = false;
            company_email.disabled = false;
            company_register.disabled = false;
            company_phone.disabled = false;
            company_website.disabled = false;
            company_bank.disabled = false;
            company_bank_number.disabled = false;
            contact_person_surname.disabled = false;
            contact_person_firstname.disabled = false;
            contact_person_position.disabled = false;
        }
    }
</script>
