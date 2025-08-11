@extends('layouts.master')
@section('content')

<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Brand</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                    <li class="breadcrumb-item active">Brand</li>
                </ol>
            </div>
        </div>
    </div>
</section>

@if ($message = Session::get('success'))
<div class="alert alert-success">
    <p class="my-0">{{ $message }}</p>
</div>
@endif

<section class="content">
    <div class="card">
        <div class="card-header">
            <a class="btn btn-success" href="{{ route('brand.create') }}"> Create New Brand</a>
        </div>
        <div class="card-header">
            <form action="{{ route('brand.index') }}" request="get">
                <div class="row">
                    <div class="col-md-2 m-1">
                        <input type="text" name="name" class="form-control" placeholder=" Search Brand Name " value="{{ Request::get('name') }}">
                    </div>
                    <div class="col-md-2 m-1">
                        <input type="text" name="phone" class="form-control" placeholder=" Search Phone Number " value="{{ Request::get('phone') }}">
                    </div>
                    <div class="col-md-2 m-1">
                        <input type="text" name="company_id" class="form-control" placeholder=" Company Id " value="{{ Request::get('company_id') }}">
                    </div>
                    <div class="col-md-2 m-1">
                        <input type="text" name="contact_person" class="form-control" placeholder=" Search Contact Person " value="{{ Request::get('contact_person') }}">
                    </div>
                    <div class="col-md-2 m-1">
                        <input type="text" name="email" class="form-control" placeholder=" Email " value="{{ Request::get('email') }}">
                    </div>
                    <div class="col-md-1 m-1">
                        <input type="submit" value="Search" class="btn btn-success">
                    </div>
                </div>
            </form>
        </div>
        <div class="card-body">

            <div class="row">
                @foreach ($data as $key => $brand)
                <div class="col-12 col-sm-6 col-md-4 d-flex mt-2">
                    <div class="card bg-light" style="width: 100%;">
                        <div class="card-header">
                        <div class="d-flex align-items-center justify-content-between">
                            <h6 class="my-0"><b>{{$brand->name}}</b></h6>
                            @if( $brand->status == 1)
                            <span class="badge badge-success">Active</span>
                            @else
                            <span class="badge badge-danger">Inactive</span>
                            @endif
                        </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-8">
                                    <p class=""><b>Contact Person : </b> {{$brand->contact_person}}</p>
                                    <p class=""><b>Phone : </b> {{$brand->phone}}</p>
                                    <p class=""><b>Email : </b> {{$brand->email}}</p>
                                    <p class=""><b>Company Id : </b> {{$brand->company_id}}</p>
                                </div>
                                <div class="col-4">
                                    <img src="{{asset('storage/locomedia/' . $brand->logo)}}" class="img-fluid img-thumbnail mt-1" width="150">                                    
                                    {{--<img src="{{ $media_base_url.$brand->logo }}" class="img-fluid img-thumbnail mt-1" width="150">--}}
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <div class="row">
                                <a style="margin-right: 10px" href="{{ route('brand.show',$brand->id) }}" title="{{ __('View') }}"><button class="btn btn-primary"><i class="fas fa-eye"></i></button></a>
                                <a style="margin-right: 10px" href="{{ route('brand.edit', $brand->id) }}" title="{{ __('Edit') }}"><button class="btn btn-warning"><i class="fas fa-edit"></i></button></a>

                                <form action="{{ route('brand.destroy', $brand->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button onclick="return confirm('Are you sure to delete company?')" type="submit" class="btn btn-danger"><i class="fas fa-trash"></i></button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        {!! $data->withQueryString()->links('pagination::bootstrap-5') !!}
    </div>
</section>
@endsection
