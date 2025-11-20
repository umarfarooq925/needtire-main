<script>


    $("#categoryID").change(function() {
        let categoryid = $(this).val();
        console.log(categoryid);

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            url: '/admin/category-id',
            type: 'POST',
            data: {
                'categoryid': categoryid,
            },
            success: function(data) {
                // alert(data);
                $('#getWidth').html(data)
            },
        });
    });





</script>
