@extends('layouts.master')
@section('content')
    <div class="bg-white px-3 py-1" style="display: flex; justify-content:space-between; align-items:center">
        <div>
            <h4 class=" text-bold my-0 mr-2" style="color: #0A58CA;">{{ __('Create Company') }}</h4>
            <li class="brdcmb text-muted mr-2 brdcrum"><a href="{{ route('backend.dashboard') }}">{{ __('Dashboard') }}</a>
            </li>>>
            <li class="brdcmb mr-2 brdcrum"><a href="{{ route('company.index') }}">Company</a></li>>>
            <li class="brdcmb text-muted brdcrum">{{ __('Create Company') }}</li>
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
            <form action="{{ route('company.store') }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6">
                        <div class="form-group">
                            <strong>Name:<span class="required" style="color:red;">*</span></strong>
                            <input type="text" name="name" id="name" placeholder="Name"
                                value="{{ old('name') }}" class="form-control mt-2" required>
                        </div>
                    </div>
                    {{-- <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                    <div class="form-group">
                        <strong>Slug:</strong>
                        <input type="text" name="slug" id="slug" placeholder="Slug" value="{{old('slug')}}" class="form-control mt-2" readonly>
                    </div>
                </div> --}}
                    <!-- <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                        <div class="form-group ">
                            <strong>Phone:</strong>
                            <input type="tel" name="phone" class="form-control mt-2" value="{{ old('phone') }}"
                                placeholder="Enter phone number" required>
                        </div>
                    </div> -->

                    <!-- <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                        <div class="form-group">
                            <strong>Email:</strong>
                            <input type="email" name="email" id="email" placeholder="Email"
                                value="{{ old('email') }}" class="form-control mt-2" required>
                        </div>
                    </div> -->

                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                        <div class="form-group">
                            <strong>Contact Person Name:<span class="required" style="color:red;">*</span></strong>
                            <input type="text" name="contact_person" placeholder="Contact Person"
                                value="{{ old('contact_person') }}" class="form-control mt-2" required>
                        </div>
                    </div>
                    {{-- <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                    <div class="form-group">
                        <strong>Theme:<span class="required" style="color:red;">*</span></strong>
                        <select name="theme" id="theme" class="form-control mt-2" required>
                            <option value="">Select Theme</option>
                            <option value="primary" {{old('theme')=="primary"?"selected":""}}>Primary</option>
                            <option value="secondary" {{old('theme')=="secondary"?"selected":""}}>Secondary</option>
                            <option value="warning" {{old('theme')=="warning"?"selected":""}}>Warning</option>
                        </select>
                    </div>
                </div> --}}
                    {{-- <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                    <div class="form-group">
                        <strong>Type Of Company:<span class="required" style="color:red;">*</span></strong>
                        <select name="type_of_company" id="type_of_company" class="form-control mt-2">
                            <option value="">Select Type of Company</option>
                            <option value="se" {{old('type_of_company')=="se"?"selected":""}}>se</option>
                            <option value="sales" {{old('type_of_company')=="sales"?"selected":""}}>Sales</option>
                            <option value="warning" {{old('type_of_company')=="warning"?"selected":""}}>Warning</option>
                        </select>
                    </div>
                </div> --}}
                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                        <div class="form-group">
                            <strong>Location:<span class="required" style="color:red;">*</span></strong>
                            <input type="text" name="location" placeholder="Location" value="{{ old('location') }}"
                                class="form-control mt-2" required>
                        </div>
                    </div>
                    {{-- <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                    <div class="form-group">
                        <strong>Location Type:</strong>
                        <select name="location_type" id="location_type" class="form-control mt-2" required>
                            <option value="">Select Location Type</option>
                            <option value="onsit" {{old('location_type')=='onsite'?"selected":""}}>Onsite</option>
                            <option value="remote" {{old('location_type')=='remote'?"selected":""}}>Remote</option>
                            <option value="hybride" {{old('location_type')=='hybride'?"selected":""}}>Hybride</option>
                        </select>
                    </div>
                </div> --}}
                    {{-- <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                    <div class="form-group">
                        <strong>Industry:<span class="required" style="color:red;">*</span></strong>
                        <select name="industry" id="industry" class="form-control mt-2" required>
                            <option value="">Select Industry</option>
                            <option value="1" {{old('industry')==1?"selected":""}}>Industry1</option>
                            <option value="2" {{old('industry')==2?"selected":""}}>Industry2</option>
                            <option value="3" {{old('industry')==3?"selected":""}}>Industry3</option>
                        </select>
                    </div>
                </div> --}}
                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                        <div class="form-group">
                            <strong>Logo:<span class="required" style="color:red;">*</span></strong>
                            <input type="file" name="logo" class="form-control mt-2" value="{{ old('cover_photo') }}"
                                placeholder="image" style="padding: 3px;" accept="image/*" required>

                        </div>
                    </div>
                    {{-- <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                    <div class="form-group">
                        <strong>Cover Photo:</strong>
                        <input type="file" name="cover_photo" class="form-control mt-2" value="{{old('cover_photo')}}" placeholder="image" style="padding: 3px;" accept="image/*">
                    </div>
                </div> --}}
                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                        <div class="form-group">
                            <strong>Description:</strong>
                            <textarea class="form-control mt-2" style="height:150px" name="description" value="" placeholder="description">{{ old('description') }}</textarea>
                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                        <div class="form-group">
                            <strong>Status:<span class="required" style="color:red;">*</span></strong>
                            <select name="status" id="status" class="form-control mt-2"required>
                                <option value="">Select Status</option>
                                <option value="1" {{ old('status') == 1 ? 'selected' : '' }}>Active</option>
                                <option value="2" {{ old('status') == 2 ? 'selected' : '' }}>Inactive</option>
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
