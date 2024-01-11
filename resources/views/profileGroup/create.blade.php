@extends('layouts.master')
@section('content')
<style>
    .select2,
    .select2-container,
    .select2-container--default {
        width: 100% !important;
    }
</style>
<div class="bg-white px-3 py-1" style="display: flex; justify-content:space-between; align-items:center">
    <div>
        <h4 class=" text-bold my-0 mr-2" style="color: #0A58CA;">{{ __('Create Profile') }}</h4>
        <li class="brdcmb text-muted mr-2 brdcrum"><a href="{{ route('backend.dashboard') }}">{{ __('Dashboard') }}</a>
        </li>>>
        <li class="mr-2 brdcrum brdcmb"><a href="{{ route('profile-group.index') }}">Profile</a></li>>>
        <li class="brdcmb text-muted brdcrum">{{ __('Create Profile') }}</li>
    </div>
</div>

<section class="content mt-3">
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
        <form action="{{ route('profile-group.store') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                        <div class="form-group">
                            <strong>Profile Name:<span class="required" style="color:red;">*</span></strong>
                            <input type="text" name="profile_name" id="name" placeholder="Name" value="{{ old('profile_name') }}" class="form-control mt-2" required>
                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                        <div class="form-group">
                            <strong>Select Company:<span class="required" style="color:red;">*</span></strong>
                            <select name='company_id[]' id="company" class="form-control mt-2 select2" multiple>

                                @foreach($company as $comp)
                                @if($comp->status == 1)
                                <option value="{{$comp->id}}">{{$comp->name}}</option>
                                @endif
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                        <div class="form-group">
                            <strong>Status:<span class="required" style="color:red;">*</span></strong>
                            <select name="status" id="status" class="form-control mt-2" required>
                                <option value="">Select Status</option>
                                <option value="1" {{ old('status') == 1 ? 'selected' : '' }}>Active</option>
                                <option value="2" {{ old('status') == 2 ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                    <div class="card">

                        <div class="card_header mt-3">
                            <h4 style="text-align: center;">Select Templete</h4>
                        </div>

                        <div class="card-body">
                            <div class="row">
                                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                                    <div class="card">
                                        <div class="card-body">
                                            <img src="{{ asset('img/templete/basic.png') }}" class="img-fluid img-thumbnail mt-1" alt="" style="width:100%; height:200px;" id="" data-toggle="modal" data-target="#myModal" />
                                        </div>
                                        <div class="card-footer">
                                            <div style="text-align: center;">
                                                <input type="radio" class="template-radio" id="template1" name="template" value="basic" data-modal-target="#myModal"required>
                                                <label for="template1">
                                                    <h5>Basic</h5>
                                                </label><br>
                                            </div>
                                        </div>
                                        <!-- Modal -->
                                        <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                            <div class="modal-dialog" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-body">
                                                        <img src="{{ asset('img/templete/basic.png') }}" class="img-fluid img-thumbnail mt-1">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                                    <div class="card">
                                        <div class="card-body">
                                            <img src="{{ asset('img/templete/basic.png') }}" alt="" class="img-fluid img-thumbnail mt-1" style="width:100%; height:200px;" data-toggle="modal" data-target="#myModal1" id="" />
                                        </div>
                                        <div class="card-footer">
                                            <div style="text-align: center;">
                                                <input type="radio" class="template-radio" id="template2" name="template" value="customized-field" data-modal-target="#myModal1">
                                                <label for="template2">
                                                    <h5>Basic Customized-field</h5>
                                                </label><br>
                                            </div>
                                        </div>
                                        <!-- Modal -->
                                        <div class="modal fade" id="myModal1" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                            <div class="modal-dialog" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-body">
                                                        <img src="{{ asset('img/templete/basic.png') }}" class="img-fluid img-thumbnail mt-1">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                                    <div class="card">
                                        <div class="card-body">
                                            <img src="{{ asset('img/templete/basic.png') }}" alt="" class="img-fluid img-thumbnail mt-1" style="width:100%; height:200px;" data-toggle="modal" data-target="#myModal2" id="" />
                                        </div>
                                        <div class="card-footer">
                                            <div style="text-align: center;">
                                                <input type="radio" class="template-radio" id="template3" name="template" value="create-template" data-modal-target="#myModal2">
                                                <label for="template3">
                                                    <h5>Create Template</h5>
                                                </label><br>
                                            </div>
                                        </div>
                                        <!-- Modal -->
                                        <div class="modal fade" id="myModal2" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                            <div class="modal-dialog" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-body">
                                                        <img src="{{ asset('img/templete/basic.png') }}" class="img-fluid img-thumbnail mt-1">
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
            </div>
            <div class="col-xs-12 col-sm-12 col-md-12 ">
                <div style="display: flex;justify-content: end;">
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
            </div>
        </form>
    </div>
</section>
@endsection