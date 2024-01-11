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
                            <div class="">
                                <ul class="profile_header row">
                                    <li class="{{ Request::is('*profile') ? 'active_nav' : '' }}"><a class="profile_nav" href="{{route('profile.index',['temp'=> 'basic'])}}">Home</a></li>
                                    <li class="{{ Request::routeIs('basic.about') ? 'active_nav' : '' }}">
                                        <a class="profile_nav" href="{{ route('basic.about', ['temp' => 'basic']) }}">About</a>
                                    </li>
                                </ul>
                            </div>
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
                    @php
                    $user = App\Models\User::where('id',auth()->user()->id)->first();
                    $id = session('group_id');
                    $group_id = App\Models\ProfileGroup::select('id')->where('id', $id)->where('user_id', $user->id)->first();
                    $tempName = request('temp') ?? "";
                    $template = App\Models\Template::select('id')->where('user_id', $user->id)->where('profile_id',$group_id->id)->where('template',$tempName)->first();
                    @endphp
                    <div style="display: flex; justify-content:space-between; align-items:center">
                        <h4 class="btn  btn-dark">Live Preview</h4>
                        <span style="cursor: pointer;" title="Preview">
                            <a href="{{ route('visiting.card', ['id'=>$user->id,'groupid' => $group_id->id,'name'=>$user->slug,'tempid'=>$template->id]) }}" target="_blank" class="btn  btn-dark"><i class="fa fa-eye"></i> Visiting Card</a>
                        </span>
                    </div>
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
<script>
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