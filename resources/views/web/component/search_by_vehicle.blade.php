<form action="{{url('search-by-vehicle')}}" class="car-search-form" method="POST">
    @csrf
    <div class="row align-items-end justify-content-center">
        <div class="col-md-3">

            <select class="form-control form-control-sm year" name="year" onchange="getCompanyListByYear(event,this)">
                <option value='0'>-- Select Year --</option>
                @foreach ($year_list as $rows)
                    <option value="{{ $rows->year }}">{{ $rows->year }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <select name="company" class="form-control form-control-sm company" id="vehicle_company" onchange="getModelByCompany(event,this)">
                <option value='0'>-- Select Company --</option>
            </select>
        </div>
        <div class="col-md-3">
            <select name="model" class="form-control form-control-sm" id="vehicle_model" onchange="getVariantByVehicleModel(event,this)">
                <option value='0'>-- Select Model --</option>
            </select>
        </div>
        <div class="col-md-3">
            <select name="variant" class="form-control form-control-sm" id="vehicle_variant" >
                <option value='0'>-- Select Variant --</option>
            </select>
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-xs mt-4">Search</button>
        </div>
    </div>
</form>


<script>

function getCompanyListByYear(event,obj)
{
    event.preventDefault();

    let year = $(obj).val();

    var route = "{{ route('companylist') }}";

    var data_set = {year:year};
    
    $.get(route,data_set,function(data){

        $('#vehicle_company').html(data)
    });
}


function getModelByCompany(event,obj)
{
    event.preventDefault();

    let company = $(obj).val();

    var route = "{{ route('vehiclemodellist') }}";

    var data_set = {company:company};
    
    $.get(route,data_set,function(data){

        $('#vehicle_model').html(data)
    });
}

function getVariantByVehicleModel(event,obj)
{
    event.preventDefault();

    let model = $(obj).val();

    var route = "{{ route('vehiclevariantlist') }}";

    var data_set = {model:model};
    
    $.get(route,data_set,function(data){

        $('#vehicle_variant').html(data)
    });
}

</script>