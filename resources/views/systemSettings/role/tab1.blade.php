<div>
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
        <form class="space-y-3 form p-4 bg-white/60 rounded-lg xl:w-1/3" action="#" id="kt_modal_add_role_form"
            method="POST" action="javascript:;">
            <h1 class="text-lg border-b border-white font-medium pb-2 mb-3">Ерөнхий мэдээлэл</h1>
            <div class="flex items-center gap-4">
                <div class="relative">
                    <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none w-full xl:w-auto">
                        <svg class="w-5 h-5 text-gray-500" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20"
                            xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd"
                                d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                                clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <input type="text" id="code"
                        class="typeahead placeholder-text-medium block pr-2 py-2 pl-10 w-full text-sm rounded-lg shadow border-0 focus:ring-0   focus:ring-lime-500"
                        placeholder="Код хайх">
                    <input type="hidden" name="role_id" id="role_id" value="{{ $role->role_id }}">
                </div>
                <div class="relative">
                    <button type="submit" id="search-button-role"
                        class="bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-lime-700 text-sm px-5 py-2 text-center inline-flex items-center"
                        data-kt-menu-dismiss="true" data-kt-role-type-table-filter="filter">{{ trans('Хайх') }}</button>
                </div>
            </div>
            <div class="fv-row">
                <label for="code" class="block mb-1 text-sm font-medium text-gray-900">Код</label>
                <input type="text" autocomplete="off" name="code" id="code"
                    class="bg-gray-50 border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full px-3 px-2"
                    placeholder="Код" required="" value="{{ $role->code }}">
            </div>
            <div class="fv-row">
                <label for="name" class="block mb-1 text-sm font-medium text-gray-900">Хэрэглэгчийн төрөл</label>
                <input type="text" autocomplete="off" name="name" id="name"
                    class="bg-gray-50 border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full px-3 px-2"
                    placeholder="Хэрэглэгчийн төрөл" required="" value="{{ $role->name }}">
            </div>
            <div class="fv-row">
                <label for="description" class="block mb-1 text-sm font-medium text-gray-900">Тайлбар</label>
                <input type="text" autocomplete="off" name="description" id="description"
                    class="bg-gray-50 border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-lime-500 focus:border-lime-500 block w-full px-3 px-2"
                    placeholder="Тайлбар" required="" value="{{ $role->description }}">
            </div>
            <div class="flex gap-2 items-center mt-2">
                <button type="reset"
                    class=" w-1/2 text-lime-700 bg-white hover:bg-gray-50 shadow font-medium rounded-lg text-sm px-5 py-2 text-center"
                    id="reset-button" data-kt-role-add-modal-action="cancel">
                    <span class="indicator-label">{{ trans('display.cancel') }}</span>
                </button>
                <button type="submit"
                    class="w-1/2 text-white bg-gradient-to-r from-lime-700 to-lime-300 shadow font-medium rounded-lg text-sm px-5 py-2 text-center"
                    id="submit-button" data-kt--type-add-modal-action="submit">
                    <span class="indicator-label">{{ trans('display.submit') }}</span>
                </button>
            </div>
        </form>
        <div class="p-4 rounded-lg bg-white/60 xl:w-1/3" id="role_menu_sub_role">
        </div>
        <div class="p-4 rounded-lg bg-white/60 xl:w-1/3" id="role_menu_layer_type">
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        function loadContent() {
            $.ajax({
                url: '/role/menu',
                type: 'GET',
                dataType: 'html',
                success: function(data) {
                    $('#role_menu_sub_role').html(data);
                },
                error: function(error) {
                    console.error('Error loading content:', error);
                }
            });
        }
        loadContent();
    });

    var filterForm = document.querySelector('[data-kt-role-type-table-filter="form"]');
    var hostUrl = "js/";
    $(document).ready(function() {
        $('#role_name').keypress(function(event) {
            if (event.which === 13) {
                var searchQuery = $('#role_name').val().trim();
                roleDatatable.draw();
            }
        });
        $('#search-button-role').click(function() {
            var searchQuery = $('#role_name').val().trim();
            roleDatatable.draw();
        });
    });

    $(document).ready(function() {
        function loadContent() {
            var id = $('#role_id').val();
            console.log("iddd: ", id);
            $.ajax({
                url: '/role/layer_type/' + id,
                type: 'GET',
                success: function(data) {
                    $('#role_menu_layer_type').html(data);
                },
                error: function(error) {
                    console.error('Error loading content:', error);
                }
            });
        }
        loadContent();
    });
</script>
<script>
    $(document).ready(function() {
        $('#role-tab button').on('click', function() {
            $('#role-tab button').removeClass('active-tab');

            $('#role-tab-content > div').addClass('hidden');

            $(this).addClass('active-tab');

            $($(this).attr('data-tabs-target')).removeClass('hidden');
        });
    });
    $("#back_to_list").on("click", function() {
        $.ajax({
            url: '/role',
            type: 'GET',
            success: function(response) {
                $('#role').html(response);
            },
            error: function(error) {
                console.log("Error:", error);
            }
        });

    });

    function roleMenu(id) {
        $('#role_menu_sub_role').html('');
        $.ajax({
            url: '/role/menu',
            type: 'GET',
            success: function(response) {
                console.log(response);
                $('#role_menu_sub_role').html(response);
            },
            error: function(error) {
                console.log("Error:", error);
            }
        });
    }

    function roleLayer_type(id) {
        $('#role_menu_layer_type').html('');
        $.ajax({
            url: '/role/layer_type',
            type: 'GET',
            success: function(response) {
                console.log(response);
                $('#role_menu_layer_type').html(response);
            },
            error: function(error) {
                console.log("Error:", error);
            }
        });
    }
</script>
<script>
    $('#search-cancel-role').on('click', function() {
        $('#role_name').val('');
        $('#search_type').val('');
        $("#search-button-role").trigger('click');
    })
</script>
