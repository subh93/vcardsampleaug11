@extends('layouts.master')
@section('content')


</style>
<div class="bg-white px-3 py-1" style="display: flex; justify-content:space-between; align-items:center">
    <div>
        <h4 class=" text-bold my-0 mr-2" style="color: #0A58CA;">{{ __('Upload Card') }}</h4>
        <li class="brdcmb text-muted mr-2 brdcrum"><a href="{{ route('backend.dashboard') }}">{{ __('Dashboard') }}</a>
        </li>>><li class="mr-2 brdcrum brdcmb"><a href="{{ route('profile-group.index') }}">Profiles</a></li>>>
        <li class="brdcmb text-muted brdcrum">{{ __('Upload Card') }}</li>
    </div>
</div>


<section class="content mt-3">
    <div class="card ">
        <div class="card-header">
            @include('uploadCard.header')
        </div>
        <div class="card-body">
            <form  action="{{route('save-time')}}" method="post">
                @csrf
                <div class="row">
                <input type="hidden" name="group_id" value="{{$group}}">
                <input type="hidden" name="createdId" value="{{$createdId}}">

                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-4">
                        <div class="form-group">
                            <strong class="mr-2">Next Meeting:</strong>
                            <select name="meeting_type" id="meeting_type" class="form-control mt-2">
                                <option value="">Select Meeting Type</option>
                                <option value="virtual">Virtual</option>
                                <option value="facetoface">Face To Face</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-4">
                        <div class="form-group">
                            <strong class="mr-2">Date:</strong>
                            <input type="datetime-local" id="meeting_datetime" name="meeting_datetime" class="form-control mt-2">
                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-4" style="display:none;" id="venue">
                        <div class="form-group">
                            <strong>Venue:</strong>
                            <input type="text" name="meeting_venue" id="venue" placeholder="Place name for next meeting" value="{{old('venue')}}" class="form-control mt-2">
                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-4" style="display:none;" id="meetname">
                        <div class="form-group">
                            <strong class="mr-2">Virtual Meet Name:</strong>
                            <select name="meeting_name" id="meeting_name" class="form-control mt-2">
                                <option value="">Select Meeting Type</option>
                                <option value="google">Google</option>
                                <option value="zoom">Zoom</option>
                                <option value="microsoft">Microsoft</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-4" style="display:none;" id="url">
                        <div class="form-group">
                            <strong>Meeting Url:</strong>
                            <input type="text" name="meeting_url" id="url" placeholder="Enter meeting url" value="{{old('url')}}" class="form-control mt-2">
                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 ">
                        <a style="margin-right: 10px" href="{{route('profile-group.index')}}"><button type="button" class="btn  btn-primary"> Skip</button></a>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </div>
            </form>
        </div>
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
            $('#meetname').show();
            $('#venue').hide();
        } else if (meetingtype === 'facetoface') {
            $('#venue').show();
            $('#url').hide();
            $('#meetname').hide();
        }
    });
</script>

@endsection