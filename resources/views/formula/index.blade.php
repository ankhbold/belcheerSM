<link rel="stylesheet" href="https://unpkg.com/flowbite@1.4.5/dist/flowbite.min.css" />
<link href="/css/datatable/jquery.dataTables.css" rel="stylesheet" type="text/css" />
<link href="/css/button.css" rel="stylesheet" type="text/css" />
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
<link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.2.1/flowbite.min.css" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.2.1/flowbite.min.js"></script>

<div class="">
    <div id="formula" class="">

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
            url: '/formula/general',
            type: 'GET',
            success: function(response) {
                $('#formula').html(response);
            },
            error: function(error) {
                console.log("Error:", error);
            }
        });
    });

    function editFormula(id) {
        $('#formula').html('');
        $.ajax({
            url: '/formula/' + id + '/tab',
            type: 'GET',
            success: function(response) {
                $('#formula').html(response);
            },
            error: function(error) {
                console.log("Error:", error);
            }
        });
    }
</script>
