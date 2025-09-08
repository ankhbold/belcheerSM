<div class="">
    <div id="capacityOrder" class=""></div>
</div>
<script>
    var csrfToken = "{{ csrf_token() }}";
</script>

<script>
    $(document).ready(function() {
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            url: '/capacityOrder/general',
            type: 'POST',
            success: function(response) {
                $('#capacityOrder').html(response);
            },
            error: function(error) {
                console.log("Error:", error);
            }
        });
    });

    function editCapacityOrder(id) {
        $('#capacityOrder').html('');
        $.ajax({
            url: '/capacityOrder/' + id + '/tab',
            type: 'GET',
            success: function(response) {
                $('#capacityOrder').html(response);
            },
            error: function(error) {
                console.log("Error:", error);
            }
        });
    }
</script>
