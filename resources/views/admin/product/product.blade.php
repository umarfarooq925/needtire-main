@extends('layouts.admin_layout')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row">
            <div class="col-lg-12 col-md-12 order-1">
                <div class="card p-3">
                <div class="card-header">
                    <h4>All products List</h4>

                    <a href="" onclick="fetchLatestProductsData(event)" class="btn btn-sm btn-info float-right"> Update List</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive text-nowrap">
                        <table class="table" id="project_table">
                            <thead class="table-light">
                                <tr>
                                    <th>Id</th>
                                    <th>Brand Name</th>
                                    <th>Product Name</th>
                                    <th>Atlanta QTY</th>
                                    <th>Charlotte QTY</th>
                                    <th>Louisana QTY</th>
                                    <th>Sanantonio QTY</th>
                                    <th>Houston QTY</th>
                                    <th>Dallas QTY</th>
                                    <th>QTY</th>
                                    <th>Price</th>
                                </tr>
                            </thead>
                            <tbody class="table-border-bottom-0">
                              
                            </tbody>
                        </table>

                        <div class="text-end mt-4 mb-4">
                        </div>
                    </div>
                </div>
                    
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')

<script>

function fetchLatestProductsData(event)
{
    event.preventDefault();



}

function getProducts()
{
    $('#project_table').DataTable( {
      "columnDefs": [
                { "type": "numeric-comma", targets: 0 }
            ],
         search: "^[1-8]", 
        regex: true ,
        searchable: false,
        cache:true,
        responsive: true,
        bProcessing: true,
        bServerSide: true,
        deferRender: true,
        colReorder : true,
        select: true,
        stateSave: true,
        "ajax": "{{ route('products') }}",
        "columns": [
           {
            name: 'count',
            data: 'count'
           },
           {
            name: 'brand_name',
            data: 'brand_name'
           },
           {
            name: 'name',
            data: 'name'
           },
           {
            name: 'atlanta_qty',
            data: 'atlanta_qty'
           },
           {
            name: 'charlotte_qty',
            data: 'charlotte_qty'
           },
           {
            name: 'louisana_qty',
            data: 'louisana_qty'
           },
           {
            name: 'sanantonio_qty',
            data: 'sanantonio_qty'
           },
           {
            name: 'houston_qty',
            data: 'houston_qty'
           },
           {
            name: 'dallas_qty',
            data: 'dallas_qty'
           },
          
           {
            name: 'total_qty',
            data: 'total_qty'
           },
           {
            name: 'price',
            data: 'price'
           },



        ],
        initComplete: function () {

       var api = this.api();
    }
    });
}

$(document).ready(function() {

    getProducts();

  });


    $(document.body).on('onclick','cls_menu',function(){

    });

</script>

@endsection