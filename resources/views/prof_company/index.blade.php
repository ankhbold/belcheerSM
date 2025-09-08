<div id="profstaff_container" class="">

</div>

<script>
    var csrfToken = "{{ csrf_token() }}";
</script>
<script>
    $(document).ready(function() {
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

    function editProfStaffContainer(id) {
        $('#profstaff_container').html('');
        $.ajax({
            url: '/admin/prof/company/'+ id+ '/tab',
            type: 'GET',
            success: function(response) {
                $('#profstaff_container').html(response);
            },
            error: function(error) {
                console.log("Error:", error);
            }
        });
    }
</script>