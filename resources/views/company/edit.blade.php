@extends('layouts.master')
@section('content')
    <div class="bg-white px-3 py-1" style="display: flex; justify-content:space-between; align-items:center">
        <div>
            <h4 class=" text-bold my-0 mr-2" style="color: #0A58CA;">{{ __('Update Company') }}</h4>
            <li class="brdcmb text-muted mr-2 brdcrum"><a href="{{ route('backend.dashboard') }}">{{ __('Dashboard') }}</a>
            </li>>>
            <li class="brdcmb mr-2 brdcrum"><a href="{{ route('company.index') }}">Company</a></li>>>
            <li class="brdcmb text-muted brdcrum">{{ __('Update Company') }}</li>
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
            <form action="{{ route('company.update', $data->id) }}" method="Post" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6">
                        <div class="form-group">
                            <strong>Name:</strong>
                            <input type="text" name="name" id="name" placeholder="Name"
                                value="{{ old('name') ?? $data->name }}" class="form-control mt-2" required>
                        </div>
                    </div>
                    {{-- <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                    <div class="form-group">
                        <strong>Slug:</strong>
                        <input type="text" name="slug" id="slug" placeholder="Slug" value="{{old('slug')??$data->slug}}" class="form-control mt-2" readonly>
                    </div>
                    </div> --}}
                    <!-- <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                        <div class="form-group ">
                            <strong>Phone:</strong>
                            <input type="tel" name="phone" class="form-control mt-2"
                                value="{{ old('phone') ?? $data->phone }}" placeholder="Enter phone number" required>
                        </div>
                    </div> -->

                    <!-- <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                        <div class="form-group">
                            <strong>Email:</strong>
                            <input type="email" name="email" id="email" placeholder="Email"
                                value="{{ old('email') ?? $data->email }}" class="form-control mt-2" required>
                        </div>
                    </div> -->

                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                        <div class="form-group">
                            <strong>Contact Person Name:</strong>
                            <input type="text" name="contact_person" placeholder="Contact Person"
                                value="{{ old('contact_person') ?? $data->contact_person }}" class="form-control mt-2">
                        </div>
                    </div>
                    {{-- <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                    <div class="form-group">
                        <strong>Theme:</strong>
                        <select name="theme" id="theme" class="form-control mt-2">
                            <option value="">Select Role</option>
                            <option value="primary" {{ $data->theme == 'primary' ? 'selected' : '' }}>Primary</option>
                            <option value="secondary" {{ $data->theme == 'secondary' ? 'selected' : '' }}>Secondary</option>
                            <option value="warning" {{ $data->theme == 'warning' ? 'selected' : '' }}>Warning</option>
                        </select>
                    </div>
                    </div>
                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                        <div class="form-group">
                            <strong>Type Of Company:</strong>
                            <select name="type_of_company" id="type_of_company" class="form-control mt-2">
                                <option value="">Select Type of Company</option>
                                <option value="se" {{ $data->type_of_company == 'se' ? 'selected' : '' }}>se</option>
                                <option value="Sales" {{ $data->type_of_company == 'Sales' ? 'selected' : '' }}>Sales</option>
                                <option value="warning" {{ $data->type_of_company == 'warning' ? 'selected' : '' }}>Warning</option>
                            </select>
                        </div>
                    </div> --}}
                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                        <div class="form-group">
                            <strong>Location:</strong>
                            <input type="text" name="location" placeholder="Location"
                                value="{{ old('location') ?? $data->location }}" class="form-control mt-2">
                        </div>
                    </div>
                    {{-- <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                    <div class="form-group">
                        <strong>Location Type:</strong>
                        <select name="location_type" id="location_type" class="form-control mt-2">
                            <option value="">Select Location Type</option>
                            <option value="onsit" {{ $data->location_type == 'onsit' ? 'selected' : '' }}>Onsite</option>
                            <option value="Remote" {{ $data->location_type == 'Remote' ? 'selected' : '' }}>Remote</option>
                            <option value="hybride" {{ $data->location_type == 'hybride' ? 'selected' : '' }}>Hybride</option>
                        </select>
                    </div>
                    </div>
                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                        <div class="form-group">
                            <strong>Industry:</strong>
                            <select name="industry" id="industry" class="form-control mt-2">
                                <option value="">Select Industry</option>
                                <option value="1" {{$data->industry==1?"selected":""}}>Industry1</option>
                                <option value="2" {{$data->industry==2?"selected":""}}>Industry2</option>
                                <option value="3" {{$data->industry==3?"selected":""}}>Industry3</option>
                            </select>
                        </div>
                    </div> --}}

                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                        <div class="form-group">
                            <strong>Logo:</strong>
                            <input type="file" name="logo" class="form-control mt-2"
                                value="{{ old('logo') ?? $data->logo }}" placeholder="image" style="padding: 3px;"
                                accept="image/*">
                                    <img src="{{asset('storage/locomedia/' . $data->logo)}}" class="img-fluid img-thumbnail mt-1" width="150">
                            
                            <!-- <img src="{{ $media_base_url . $data->logo }}" class="img-fluid img-thumbnail mt-1"
                                width="150"> -->
                        </div>
                    </div>
<!--
                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                        <div class="form-group">
                            <strong>Cover Photo:</strong>
                            <input type="file" name="cover_photo" class="form-control mt-2"
                                value="{{ old('cover_photo') ?? $data->cover_photo }}" placeholder="image"
                                style="padding: 3px;" accept="image/*">
                            <img src="{{ $media_base_url . $data->cover_photo }}" class="img-fluid img-thumbnail mt-1"
                                width="150">
                        </div>
                    </div> -->

                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                        <div class="form-group">
                            <strong>Description:</strong>
                            <textarea class="form-control mt-2" style="height:150px" name="description" placeholder="description">{{ old('description') ?? $data->description }}</textarea>
                        </div>
                    </div>

                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                        <div class="form-group">
                            <strong>Status:</strong>
                            <select name="status" id="status" class="form-control mt-2">
                                <option value="">Select Status</option>
                                <option value="1" {{ $data->status == 1 ? 'selected' : '' }}>Active</option>
                                <option value="2" {{ $data->status == 2 ? 'selected' : '' }}>Inactive</option>
                            </select>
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
