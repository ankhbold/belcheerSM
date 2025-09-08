<link rel="stylesheet" href="https://unpkg.com/flowbite@1.4.5/dist/flowbite.min.css" />
<link href="/css/datatable/jquery.dataTables.css" rel="stylesheet" type="text/css" />
<link href="/css/button.css?v=1" rel="stylesheet" type="text/css" />
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/1.8.1/flowbite.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
<link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/1.8.1/flowbite.min.css" rel="stylesheet" />
<div class="">
    <div id="role" class="">
    </div>
</div>
<script>
    var hostUrl = "js/";
</script>
<script>
    var csrfToken = "{{ csrf_token() }}";
</script>
<script>
    $(document).ready(function() {
        $.ajax({
            url: '/role/general',
            type: 'GET',
            success: function(response) {
                $('#role').html(response);
            },
            error: function(error) {
                console.log("Error:", error);
            }
        });
    });

    function editRole(id) {
        console.log(id);
        $('#role').html('');
        $.ajax({
            url: '/role/' + id + '/tab',
            type: 'GET',
            success: function(response) {
                $('#role').html(response);
            },
            error: function(error) {
                console.log("Error:", error);
            }
        });
    }

    function roleMenu(id) {
        $('#role_menu').html('');
        $.ajax({
            url: '/role/menu',
            type: 'GET',
            success: function(response) {
                console.log(response);
                $('#role_menu').html(response);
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
