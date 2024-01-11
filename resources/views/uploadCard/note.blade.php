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
        <div class="card-header">
            @include('uploadCard.header')
        </div>
        @if ($message = Session::get('success'))
        <div class="alert alert-success">
            <p class="my-0">{{ $message }}</p>
        </div>
        @endif
        <div class="card-body">
            <form action="{{route('save-note')}}" method="post">
                @csrf
                <div class="row">
                    <input type="hidden" name="group_id" value="{{$group_id}}">
                    <input type="hidden" name="createdId" value="{{$createdId}}">
                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                        <div class="form-group">
                            <strong>Notes:</strong>
                            <textarea class="form-control mt-2" style="height:150px" name="meeting_note" placeholder="Meeting Agenga"></textarea>
                        </div>
                    </div>

                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 ">
                        <a style="margin-right: 10px" href="{{route('time')}}"><button type="button" class="btn  btn-primary"> Skip</button></a>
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
        } else if (meetingtype === 'facetoface') {
            $('#venue').show();
        }
    });
</script>

@endsection