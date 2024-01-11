@extends('layouts.master')
@section('content')
<div class="bg-white px-3 py-1" style="display: flex; justify-content:space-between; align-items:center">
    <div>
        <h4 class=" text-bold my-0 mr-2" style="color: #0A58CA;">{{ __('Upload Card') }}</h4>
        <li class="brdcmb text-muted mr-2 brdcrum"><a href="{{ route('backend.dashboard') }}">{{ __('Dashboard') }}</a>
        </li>>><li class="mr-2 brdcrum brdcmb"><a href="{{ route('profile-group.index') }}">Profiles</a></li>>>
        <li class="brdcmb text-muted brdcrum">{{ __('Upload Card') }}</li>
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
            <form action="{{route('edit-card')}}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="">
                  {{-- <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                        <div class="form-group">
                            <strong>Profile:</strong>
                            <select name="profile" id="profile" class="form-control mt-2">
                                <option value="">Select Industry</option>
                                @foreach($profiles as $profile)
                                <option value="{{$profile->id}}" {{$profile->id == $id ? "selected" : ""}}>{{$profile->profile_name}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div> --}}
                    <input type="hidden" id="profile" name="profile" value="{{$profiles->id}}"/>
                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                        <div class="form-group">
                            <strong>Upload Card:</strong>
                            <input type="file" name="img" class="form-control mt-2" value="{{ old('card') }}" placeholder="image" style="padding: 3px;" accept="image/*" required>

                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-12 col-md-12 ">
                        <button type="submit" id="saveCard" class="btn btn-primary">Submit</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>

@endsection