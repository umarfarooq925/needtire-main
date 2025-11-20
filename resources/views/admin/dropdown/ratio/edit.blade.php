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
                                                Add Width
                                            </h4>
                                        </div>
                                        <div class="card-body">
                                            <form action="{{ url('admin/ratio-update') }}/{{$ratio->id}}" method="POST">
                                                @csrf
                                                @method('put')
                                                <div class="form-group mb-3">
                                                    <label for="">Edit Width</label>
                                                    <input type="text" class="form-control" value="{{ $ratio->ratio }}" name="ratio">
                                                </div>

                                                <div class="text-center">
                                                    <button type="submit" class="btn btn-info">Update</button>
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
