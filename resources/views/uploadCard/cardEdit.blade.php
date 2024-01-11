@extends('layouts.master')
@section('content')
<div class="bg-white px-3 py-1" style="display: flex; justify-content:space-between; align-items:center">
    <div>
        <h4 class=" text-bold my-0 mr-2" style="color: #0A58CA;">{{ __('Upload Card') }}</h4>
        <li class="brdcmb text-muted mr-2 brdcrum"><a href="{{ route('backend.dashboard') }}">{{ __('Dashboard') }}</a>
        </li>>>
        <li class="brdcmb text-muted brdcrum">{{ __('Show Card') }}</li>
    </div>
</div>

<section class="content mt-3">
    <div class="card">
        <h5 class="card-header bg-light">
            <div style="display: flex; justify-content:space-between; align-items:center">
                <div>
                    Edit Card Details
                </div>
                <div>
                    <a href="{{route('card-list',['id'=>$card->group_id])}}"><i style="color:black;" class="fa fa-times" aria-hidden="true"></i></a>
                </div>
            </div>
        </h5>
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
        <form action="{{route('card-update', $card->id)}}" method="Post" enctype="multipart/form-data">
            @csrf

            <div class="row p-3">
                <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6">
                    <div class="form-group">
                        <strong>Name:</strong>
                        <input type="text" name="name" id="name" placeholder="Name" value="{{ old('name') ?? $card->name }}" class="form-control mt-2">
                    </div>
                </div>
                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                    <div class="form-group">
                        <strong>Company Name:</strong>
                        <input type="text" name="company_name" id="company_name" placeholder="company_name" value="{{old('company_name')??$card->company_name}}" class="form-control mt-2">
                    </div>
                </div>
                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                    <div class="form-group">
                        <strong>Company Url:</strong>
                        <input type="text" name="company_url" id="company_url" placeholder="company_url" value="{{old('company_url')??$card->company_url}}" class="form-control mt-2">
                    </div>
                </div>
                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                    <div class="form-group ">
                        <strong>Phone:</strong>
                        <input type="tel" name="phone" class="form-control mt-2" value="{{ old('phone') ?? $card->phone }}" placeholder="Enter phone number" required>
                    </div>
                </div>

                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                    <div class="form-group">
                        <strong>Email:</strong>
                        <input type="email" name="email" id="email" placeholder="Email" value="{{ old('email') ?? $card->email }}" class="form-control mt-2">
                    </div>
                </div>

                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                    <div class="form-group">
                        <strong>meeting_type:</strong>
                        <select name="meeting_type" id="meeting_type" class="form-control mt-2">
                            <option value="">Select Meeting Type</option>
                            <option value="virtual" {{ $card->meeting_type == 'virtual' ? 'selected' : '' }}>Virtual</option>
                            <option value="facetoface" {{ $card->meeting_type == 'facetoface' ? 'selected' : '' }}>Face To Face</option>
                        </select>
                    </div>
                </div>

                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                    <div class="form-group">
                        <strong class="mr-2">Next Meeting Date:</strong>
                        <input type="datetime-local" id="meeting_datetime" name="meeting_datetime" value="{{ old('meeting_datetime') ?? $card->meeting_datetime }}" class="form-control mt-2">
                    </div>
                </div>

                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                    <div class="form-group">
                        <strong class="meetingname"> Virtual Meeting Name:</strong>
                        <select name="meeting_name" id="meeting_name" class="form-control mt-2 meetingname">
                            <option value="">Select Meeting Type</option>
                            <option value="google" {{$card->meeting_name == 'google' ? 'selected' : ''}}>Google</option>
                            <option value="zoom" {{$card->meeting_name == 'zoom' ? 'selected' : ''}}>Zoom</option>
                            <option value="microsoft" {{$card->meeting_name == 'microsoft' ? 'selected' : ''}}>Microsoft</option>
                        </select>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                    <div class="form-group">
                        <strong class="meetingname">Virtual Meet Url:</strong>
                        <input type="text" name="meeting_url" id="url" placeholder="Meeting Url" value="{{old('meeting_url')??$card->meeting_url}}" class="form-control mt-2">
                    </div>
                </div>
                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6" id="venue">
                    <div class="form-group">
                        <strong>Venue:</strong>
                        <input type="text" name="meeting_venue" id="venue" placeholder="Place name for next meeting" value="{{old('venue')??$card->meeting_venue}}" class="form-control mt-2">
                    </div>
                </div>

                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                    <div class="form-group">
                        <strong>Meeting Note:</strong>
                        <textarea class="form-control mt-2" style="height:150px" name="meeting_note" placeholder="Meeting Note">{{ old('meeting_note') ?? $card->meeting_note }}</textarea>
                    </div>
                </div>


                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                    <div class="form-group">
                        <strong>Address:</strong>
                        <textarea class="form-control mt-2" style="height:150px" name="address" placeholder="Address ">{{ old('address') ?? $card->address }}</textarea>
                    </div>
                </div>

                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                    <div class="form-group">
                        <strong>Card:</strong>
                        <img src="{{ $media_base_url . $card->card }}" class="img-fluid img-thumbnail mt-1" width="250">
                    </div>
                </div>

                <div class="col-xs-12 col-sm-12 col-md-12  mt-2">
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>

            </div>
        </form>
    </div>
</section>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>
    $('#meeting_type').change(function() {
        $('#venue').hide();
        $('#url').hide();
        var meetingtype = $(this).val();

        $('#venue').hide();
        $('#url').hide();
        if (meetingtype === 'virtual') {
            $('#url').show();
            $('.meetingname').show();
            $('#venue').hide();
        } else if (meetingtype === 'facetoface') {
            $('#venue').show();
            $('#url').hide();
            $('.meetingname').hide();
        }
    });
</script>

@endsection