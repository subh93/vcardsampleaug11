@extends('layouts.master')
@section('content')

<div class="bg-white px-3 py-1" style="display: flex; justify-content:space-between; align-items:center">
    <div>
        <h4 class=" text-bold my-0 mr-2" style="color: #0A58CA;">{{ __('Update Profile') }}</h4>
        <li class="brdcmb text-muted mr-2 brdcrum"><a href="{{ route('backend.dashboard') }}">{{ __('Dashboard') }}</a>
        </li>>>
        <li class="mr-2 brdcrum brdcmb"><a href="{{ route('profile-group.index') }}">Profiles</a></li>>>
        <li class="brdcmb text-muted brdcrum">{{ __('Update Profile') }}</li>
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
        <form action="{{ route('profile-group.update', $data->id) }}" method="Post" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="">
                <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6">
                    <div class="form-group">
                        <strong>Profile Name:</strong>
                        <input type="text" name="profile_name" id="name" placeholder="Name" value="{{ old('profile_name') ?? $data->profile_name }}" class="form-control mt-2" required>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                    <div class="form-group">
                        <strong>Select Company:</strong>
                        <select name='company_id[]' id="company" class="form-control mt-2 select2" multiple>
                            <option value="">Select Company</option>
                            @foreach($company as $comp)

                            <option value="{{$comp->id}}" {{in_array($comp->id,explode(',',$data->company_id))?"selected":""}} >{{$comp->name}}</option>

                            @endforeach
                        </select>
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
