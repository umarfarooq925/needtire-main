<script>

    // Getting Width Against Category

$("#categoryID").change(function() {
        let categoryid = $(this).val();
        console.log(categoryid);

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            url: '/admin/categoryID',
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



    // Getting Ratio Against Width

    $("#getWidth").change(function() {
        let widthid = $(this).val();
        console.log(widthid);

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                url: '/admin/widthID',
                type: 'post',
                data: {
                    'widthid': widthid,
                },
                success: function(data) {
                    // alert(data);
                    $('#getRatio').html(data)
                },
            });
    });


</script>
