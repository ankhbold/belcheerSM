<h3
    class="p-2 pt-4 mb-2 rounded-t-lg items-center text-center text-xl font-medium text-white bg-gradient-to-r from-lime-700 to-lime-300">
    {{ trans('display.general_add') }}</h3>
<form action="#" method="POST" action="javascript:;" class="overflow-y-auto h-auto space-y-3 form px-6 bg-gray-50 py-2"
    id="kt_modal_add_user_type_form">
    <div class="fv-row">
        <label for="username"
            class="block mb-2 text-sm font-medium text-gray-900">{{ trans('display.role_name') }}</label>
        <input type="text" autocomplete="off" name="username" id="username"
            class="bg-gray-50 border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5"
            requicyan="" required="" value="{{ @$user->username }}">
    </div>
    <div class="fv-row">
        <label for="firstname"
            class="block mb-2 text-sm font-medium text-gray-900">{{ trans('display.general_first_name') }}</label>
        <input type="text" autocomplete="off" name="firstname" id="firstname"
            class="bg-gray-50 border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5"
            requicyan="" required="" value="{{ @$user->firstname }}">
    </div>
    <div class="fv-row">
        <label for="lastname"
            class="block mb-2 text-sm font-medium text-gray-900">{{ trans('display.general_last_name') }}</label>
        <input type="text" autocomplete="off" name="lastname" id="lastname"
            class="bg-gray-50 border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5"
            requicyan="" required="" value="{{ @$user->lastname }}">
    </div>
    <div class="fv-row">
        <label for="phone"
            class="block mb-2 text-sm font-medium text-gray-900">{{ trans('display.general_phone_number') }}</label>
        <input type="number" autocomplete="off" name="phone" id="phone"
            class="bg-gray-50 border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5"
            requicyan="" required="" value="{{ @$user->phone }}">
    </div>
    <div class="fv-row">
        <label for="register"
            class="block mb-2 text-sm font-medium text-gray-900">{{ trans('display.general_register') }}</label>
        <input type="text" autocomplete="off" name="register" id="register"
            class="bg-gray-50 border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5"
            requicyan="" required="" value="{{ @$user->register }}">
    </div>
    <div class="fv-row">
        <label for="email"
            class="block mb-2 text-sm font-medium text-gray-900">{{ trans('display.general_email') }}</label>
        <input type="email" autocomplete="off" name="email" id="email"
            class="bg-gray-50 border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5"
            requicyan="" required="" value="{{ @$user->email }}">
    </div>
    <div class="w-full">
        <label for="name"
            class="block mt-2 mb-2 mt-2 text-sm font-medium text-gray-900">{{ trans('display.general_password') }}</label>
        <input type="password" autocomplete="off" name="password" id="password"
            class=" bg-white shadow border-0 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5"
            placeholder="Нууц үг" value="" minlength="6" title="6-аас дээш тэмдэгт ашиглана уу!">
    </div>
    <div class="w-full">
        <label for="name" onkeyup="passwordValidate()"
            class="block mt-2 mb-2 mt-2 text-sm font-medium text-gray-900">{{ trans('display.Repeat_password') }}</label>
        <input type="password" autocomplete="off" id="password-confirm" name="password-confirm"
            class="bg-white shadow border-0 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full p-2.5"
            placeholder="Нууц үг давтах" value="" />
    </div>
    <div class="flex gap-2 items-center">
        <button type="reset"
            class="w-1/2 text-lime-700 bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-sm px-5 py-2.5 text-center"
            id="close" data-kt-permission-edit-modal-action="cancel">
            <span class="indicator-label">{{ trans('display.cancel') }}</span>
        </button>
        <button type="submit"
            class="w-1/2 text-white bg-gradient-to-r from-lime-700 to-lime-300 shadow font-medium rounded-lg text-sm px-5 py-2.5 text-center"
            id="submit-button" data-kt--type-edit-modal-action="submit">
            <span class="indicator-label">{{ trans('display.submit') }}</span>
        </button>
    </div>
</form>
<script src="/js/plugins/jquery.inputmask/dist/jquery.inputmask.bundle.min.js"></script>
<script>
    $('#firstname').on('input', function() {
        var inputValue = this.value;
        var mongolianPattern = /^[А-ЯӨҮа-яөү-]/;
        if (!mongolianPattern.test(inputValue)) {
            this.value = inputValue.replace(/[^А-ЯӨҮа-яөү-]/g, '');
        }
        this.value = this.value.charAt(0).toUpperCase() + this.value.slice(1).toLowerCase();
    });

    $('#lastname').on('input', function() {
        var inputValue = this.value;
        var mongolianPattern = /^[А-ЯӨҮа-яөү-]/;
        if (!mongolianPattern.test(inputValue)) {
            this.value = inputValue.replace(/[^А-ЯӨҮа-яөү-]/g, '');
        }
        this.value = this.value.charAt(0).toUpperCase() + this.value.slice(1).toLowerCase();
    });
    $('#register').inputmask('Regex', {
        regex: "^[А-ЯӨҮа-яөү]{2}[0-9]{6}$"
    });
    $('#register').on('input', function() {
        this.value = this.value.toUpperCase();
    });
</script>
