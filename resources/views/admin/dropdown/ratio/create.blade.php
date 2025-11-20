@extends('layouts.admin_layout')

@section('content')

    <div class="">
        <div class="container-fluid pt-4 px-4">
            <div class="row">
                <div class="col-md-12">
                    <div class="">
                        <div class="bg-light rounded h-100 p-4">
                           <div class="row justify-content-center">
                               <div class="col-md-8">
                                   <div class="card">
                                       <div class="card-header">
                                           <h4>
                                               Add Ratio
                                           </h4>
                                       </div>
                                       <div class="card-body">
                                           <form action="{{ url('admin/ratio-add-process') }}" method="POST">
                                               @csrf
                                               <div class="form-group">
                                                   <label for="">Select Label</label>
                                                   <select class="form-select form-control" name="width_id" aria-label="Default select example">
                                                       <option selected>Select Width</option>
                                                       @foreach($widths as $item)
                                                            <option value="{{ $item->id }}">{{$item->width}}</option>
                                                       @endforeach

                                                   </select>
                                               </div>
                                               <div class="form-group mb-3">
                                                   <label for="">Add Width</label>
                                                   <input type="text" class="form-control" name="ratio">
                                               </div>

                                               <div class="text-center">
                                                   <button type="submit" class="btn btn-block btn-primary">Save</button>
                                               </div>
                                           </form>
                                       </div>
                                   </div>
                               </div>
                           </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>


@endsection
