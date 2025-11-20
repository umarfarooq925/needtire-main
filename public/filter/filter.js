getFilteredData('');

$('body').delegate('#all-tire', 'click', function(){
    const search = $(this).attr('data');
    // alert(search);
    getFilteredData(search)

});

function getFilteredData(search){
let url = $('#base_url').val();

    $.ajax({
        url: url,
        method:"GET",
        data:{search},
        success:function(res){
            // console.time('LoadingTask')
            $('#content-show').html(res);
            // console.log(res)
            // console.timeEnd('LoadingTask')
            // console.log(res);

        },error:function(xhr){
            console.log(xhr.responseText);
        }
    });
}




