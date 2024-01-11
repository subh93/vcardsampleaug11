@extends('layouts.master')
@section('content')
<div class="bg-white px-3 py-1" style="display: flex; justify-content:space-between; align-items:center">
    <div>
        <h4 class=" text-bold my-0 mr-2" style="color: #0A58CA;">{{ __('Upload Image') }}</h4>
        <li class="brdcmb text-muted mr-2 brdcrum"><a href="{{ route('backend.dashboard') }}">{{ __('Dashboard') }}</a>
        </li>>>
        <li class="brdcmb text-muted brdcrum">{{ __('Upload Image') }}</li>
    </div>
</div>

<section class="content mt-3">
    <div class="card">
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
        <div class="card-header">
            @include('uploadCard.header')
        </div>
        <div class="card-body">
            <form action="{{route('save-card')}}" method="post">
                @csrf
                <div class="row">
                    <input type="hidden" name="group_id" value="{{session('group_id') ?? ""}}">
                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                        <div class="form-group">
                            <strong>Name:<span class="required" style="color:red;">*</span></strong>
                            <input type="text" name="name" class="form-control mt-2" value="{{ old('name') ?? session('name') ?? "" }}" placeholder="Enter person name" required>
                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                        <div class="form-group">
                            <strong>Company Name:<span class="required" style="color:red;">*</span></strong>
                            <input type="text" name="company_name" class="form-control mt-2" value="{{ old('company_name') ?? session('companyName') ?? ""}}" placeholder="Enter business name"required>
                        </div>
                    </div>

                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                        <div class="form-group ">
                            <strong>Company URL:</strong>
                            <input type="text" name="company_url" class="form-control mt-2" value="{{ old('company_url') ?? session('companyUrl') ?? ""}}" placeholder="Enter company url">
                        </div>
                    </div>

                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                        <div class="form-group">
                            <strong>Email:<span class="required" style="color:red;">*</span></strong>
                            <input type="email" name="email" id="email" placeholder="Email" value="{{ old('email') ??  session('email') ?? "" }}" class="form-control mt-2" required>
                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                        <div class="form-group">
                            <strong>Phone Number:<span class="required" style="color:red;">*</span></strong>
                            <input type="tel" name="phone" class="form-control mt-2" value="{{ old('phone') ?? session('phone') ?? "" }}" placeholder="Enter phone number" required>

                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                        <div class="form-group">
                            <strong class="mr-2">Card:</strong>
                            <input type="hidden" name="card" class="form-control mt-2" value="{{ session('val')}}">
                            <img src="{{ session('img') }}" class="img-fluid img-thumbnail mt-1" data-toggle="modal" data-target="#myModal" width="180">
                        </div>
                    </div>
                    <!-- Modal -->
                    <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-body">
                                    <img src="{{ session('img') }}" class="img-fluid img-thumbnail mt-1">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                        <div class="form-group">
                            <strong>Address:</strong>
                            <textarea class="form-control mt-2" style="height:150px" name="address" placeholder="address">{{ old('address') ?? session('address') ?? ""}}</textarea>
                        </div>
                    </div>

                    <div class="col-xs-12 col-sm-12 col-md-12 ">
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>

@endsection