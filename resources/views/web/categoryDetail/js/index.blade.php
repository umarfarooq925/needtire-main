<script>
    $("body").delegate('#width', "change", function() {
        const categoryID = $('#category_id').val();
        const id = $(this).find("option:selected").text();
        console.log(id)

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.ajax({
            url: '/get-category-ratio',
            type: 'get',
            data: {
                'categoryID': categoryID,
                'id': id
            },
            success: function(ressult) {
                // console.log(result);
                $('#ratio').html(ressult);
            }
        });
    });



    // Getting rin againd category width and rim

    $("body").delegate('#ratio', "change", function() {
        const categoryID = $('#category_id').val();
        const widthid = $('#width').val();
        const id = $(this).find("option:selected").text();


        // console.log(categoryID, widthid, id)

        $.ajax({
            url: '/get-category-rim',
            type: 'get',
            data: {
                'categoryID': categoryID,
                'widthid': widthid,
                'id': id

            },
            success: function(result) {
                console.log(result);
                $('#rims').html(result);
            }
        });
    });



    // $('#width').change(function (){
    //         var widthid = $(this).val();

    //         console.log(widthid);

    //         // $('#category_rim').html('<option>-- Select Rimg --</option>')

    //         $.ajaxSetup({

    //             headers: {
    //                 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    //             }

    //         });

    // $.ajax({
    //     url : '/get-ratio',
    //     type: 'post',
    //     data : {
    //         'widthid':widthid,
    //     },
    //     success:function (ressult){
    //         $('#ratio').html(ressult)
    //     }
    // })
    // });
</script>
