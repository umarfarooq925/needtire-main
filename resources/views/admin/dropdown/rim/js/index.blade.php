<script>
    $("#categoryID").change(function() {
        let widthid = $(this).val();
        console.log(widthid);

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            url: '/admin/get-ratio',
            type: 'POST',
            data: {
                'widthid': widthid,
            },
            success: function(data) {
                // alert(data);
                $('.getRatio').html(data)
            },
        });
    });
</script>
