<div id="rancher_household_container" class=""></div>

<script>
    var csrfToken = "{{ csrf_token() }}";
</script>
<script>
    $(document).ready(function() {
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

    function editRancherHousehold(id) {
        $('#rancher_household_container').html('');
        $.ajax({
            url: '/household/registration/'+ id+ '/tab',
            type: 'GET',
            success: function(response) {
                $('#rancher_household_container').html(response);
            },
            error: function(error) {
                console.log("Error:", error);
            }
        });
    }
</script>