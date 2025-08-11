@extends('layouts.master')
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Update Brand</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('brand.index') }}">Brand</a></li>
                        <li class="breadcrumb-item active">Update Brand</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="card p-3">
            @if (count($errors) > 0)
                <div class="alert alert-danger">
                    <strong>Whoops!</strong> There were some problems with your input.<br><br>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form action="{{ route('brand.update', $data->id) }}" method="Post" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6">
                        <div class="form-group">
                            <strong>Name:</strong>
                            <input type="text" name="name" id="name" placeholder=""
                                value="{{ old('name') ?? $data->name }}" class="form-control mt-2">
                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                        <div class="form-group">
                            <strong>Brand Code:</strong>
                            <input type="text" name="brand_code" id="brandcode" placeholder=""
                                value="{{ old('brand_code') ?? $data->brand_code }}" class="form-control mt-2">
                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                        <div class="form-group ">
                            <strong>Phone:</strong>
                            <input type="text" name="phone" class="form-control mt-2"
                                value="{{ old('phone') ?? $data->phone }}" placeholder="Enter phone number">
                        </div>
                    </div>

                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                        <div class="form-group">
                            <strong>Email:</strong>
                            <input type="email" name="email" id="email" placeholder="Email"
                                value="{{ old('email') ?? $data->email }}" class="form-control mt-2">
                        </div>
                    </div>

                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                        <div class="form-group">
                            <strong>Contact Person:</strong>
                            <input type="text" name="contact_person" placeholder="Contact Person"
                                value="{{ old('contact_person') ?? $data->contact_person }}" class="form-control mt-2">
                        </div>
                    </div>

                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                        <div class="form-group">
                            <strong>Status:</strong>
                            <select name="status" id="status" class="form-control mt-2">
                                <option value="">Select Status</option>
                                <option value="1" {{$data->status==1?"selected":""}}>Active</option>
                                <option value="2" {{$data->status==2?"selected":""}}>Inactive</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                        <div class="form-group">
                            <strong>Logo:</strong>
                            <input type="file" name="logo" class="form-control mt-2"
                                value="{{ old('logo') ?? $data->logo }}" placeholder="image" style="padding: 3px;">
                            @if (!empty($data->logo)) 
                                <img src="{{asset('storage/locomedia/' . $data->logo)}}" class="img-fluid img-thumbnail mt-1" width="150"/> 
                                {{-- <img src="{{ $media_base_url . $data->logo }}" class="img-fluid img-thumbnail mt-1" width="150"/> --}}
                            @endif
                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-12 col-md-12 ">
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </div>
            </form>
        </div>

    </section>
@endsection
