<script>

    // geting All Ratios for main Dropdown home page

    function getRatioListByWidth(event, obj) {
        var widthid = $(obj).val();

        $.ajaxSetup({

            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }

        });
        $.ajax({
            url: '/get-ratio',
            type: 'post',
            data: {
                'widthid': widthid,
            },
            success: function(data) {
                $('.ratio').html(data)
            }
        })
    }


    // geting All Rims for main Dropdown home page

    function getRimByRatio(event, obj) {
        var ratioid = $(obj).val();
        var width = $('.width').val();

        $.ajaxSetup({

            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }

        });
        $.ajax({
            url: '/get-rim',
            type: 'post',
            data: {
                'ratioid': ratioid,
                'width': width
            },
            success: function(data) {
                $('#diameter').html(data)
            }
        })
    }





    // Getting categories ratios for category page
    
        

</script>