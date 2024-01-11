@extends('layouts.master')

@section('content')
<style>
    .social-inputs {
        margin-top: 10px;
        margin-bottom: 10px;

    }

    .social-inputs i {
        font-size: 27px;
        padding-left: 20px;
        cursor: pointer;
    }

    .active_nav a {
        background-color: blue;
        padding: 5px 10px;
        color: white !important;
    }

    .profile_header li {
        list-style: none;
    }

    .profile_header {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        margin: 0;
        padding: 0;
        gap: 1rem
    }
</style>
<div class="bg-white px-3 py-1" style="display: flex; justify-content:space-between; align-items:center">
    <div>
        <h4 class=" text-bold my-0 mr-2" style="color: #0A58CA;">{{ __('My Profile') }}</h4>
        <li class="brdcmb text-muted mr-2 brdcrum"><a href="{{ route('backend.dashboard') }}">{{ __('Dashboard') }}</a>
        </li>>>
        <li class="brdcmb text-muted brdcrum">{{ __('My Profile') }}</li>
    </div>
    <div class="col-lg-2">

        <div style="float:right;">

            <select name="group" id="group" class="nav-link" style="border: 0px white;">
                @php
                $groups = App\Helpers\Common::profile();
                @endphp

                @foreach ($groups as $key => $value)
                <option value="{{ $key }}" {{((int)$key == (int)session('group_id'))?'selected':""}}>{{ $value }}</option>
                @endforeach
            </select>

        </div>
    </div>
</div>

<section class="content mt-3">
    <div class="card">
        @if ($message = Session::get('success'))
        <div class="alert alert-success">
            <p class="my-0">{{ $message }}</p>
        </div>
        @endif
        @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Whoops!</strong> There were some problems with your input.<br><br>
            <ul>
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif
        <div class="card-body">
            <div class="row">
                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-3">
                    <div class="card">
                        <div class="card-body text-center">
                            @include('profile.profile_left_sidebar')
                        </div>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                    <div class="card">
                        <div class="card-header">
                            @if(request('temp')!= 'basic')
                            @include('profile.header')
                            @else
                            <ul class="profile_header row">
                                <li class="{{ Request::is('*profile') ? 'active_nav' : '' }}"><a class="profile_nav" href="{{route('profile.index',['temp'=> 'basic'])}}">Home</a></li>
                                <li class="{{ Request::routeIs('profile.about',['temp'=> 'basic']) ? 'active_nav' : '' }}"><a class="profile_nav" href="{{route('profile.about',['slug'=>'about'  ,'temp'=> 'basic'])}}">About</a></li>
                            </ul>
                            @endif
                        </div>
                        <div class="card-body">
                            <div class="genral">
                                <form action="{{ route('profile.update') }}" method="post">
                                    @csrf
                                    <div class="row">

                                        <div class="col-12">
                                            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 mb-3">
                                                <label for=""><strong>About Us:</strong></label>

                                                <textarea name="description" value="{{ $about->description ?? '' }}" class="editor" id="editor">{{ $about->about ?? '' }}</textarea>
                                            </div>
                                        </div>

                                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                                            <div class="form-group" id="about_div">

                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-footer">
                                        <button class="btn bg-blue">Submit</button>
                                    </div>
                                </form>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-3">

                    @include('profile.preview')
                </div>
            </div>
        </div>
    </div>
    </div>
</section>
<script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('ckeditor/ckeditor.js') }}"></script>
<script src="{{ asset('ckeditor/samples/js/sample.js') }}"></script>
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script>
    $('.template-radio').on('click', function() {

        var template = $(this).val();
        var id = {{request('id')}}
        $.ajax({
            url: "{{ route('updatetemp') }}",
            method: 'get',
            data: {
                id: id,
                template: template
            },
            success: function(response) {
               $('#temp').html(template);
               location.reload()
            },
        });

    });

    $(document).ready(function() {
        initSample();
    });
    $(document).delegate(".remove_spl_hr", "click", function() {
        var splHrRow = $(this).closest("div.row");
        jQuery.confirm({
            title: '',
            content: 'Are you sure you want to delete this?',
            buttons: {
                confirm: {
                    text: 'OK',
                    btnClass: 'btn-primary',
                    keys: ['enter', 'shift'],
                    action: function() {
                        $(splHrRow).fadeOut('slow', function() {
                            $(splHrRow).remove();
                        });
                    }
                },
                cancel: {
                    btnClass: 'btn-danger',
                    action: function() {
                        //
                    }
                },
            }
        });
    });
    $(document).delegate(".add_about", "click", function() {

        var splId = Math.floor((Math.random() * 100000000000) + 1);

        var newRow =
            '<div class="col-12"><div class="col-xs-12 col-sm-12 col-md-12 col-lg-12"><div class="form-group "><strong>Title:</strong><input type="text" name="designation" class="form-control mt-2" value="{{ old('
        designation ') }}" placeholder="Enter Designation"> </div></div><div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 mb-3"><textarea name="" class="editor form-control" id="editor"></textarea></div></div>'

        $("#about_div").append(newRow);

        initSample();
    });
</script>
@endsection