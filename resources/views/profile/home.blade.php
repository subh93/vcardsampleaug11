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
                            <div id="profile">

                                @include('profile.profile_left_sidebar')

                            </div>

                        </div>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">

                    <div id="menu" style="">
                        @if (
                        !empty($profile->name) &&
                        !empty($profile->email) &&
                        !empty($profile->phone_number) &&
                        !empty($desigination->desigination))
                        <div class="card">
                            <div class="card-header">
                                <div class="">
                                    @php
                                    $temps = App\Models\Template::select('template')->where('user_id', Auth::user()->id)
                                    ->where('profile_id', session('group_id'))->get();
                                    @endphp
                                    
                                    @if($template === 'basic')
                                    <ul class="profile_header row">
                                        <li class="{{ Request::is('*profile') ? 'active_nav' : '' }}"><a class="profile_nav" href="{{route('profile.index',['temp'=> 'basic'])}}">Home</a></li>
                                        <li class="{{ Request::is('profile.about',['temp'=> 'basic']) ? 'active_nav' : '' }}"><a class="profile_nav" href="{{route('profile.about',['slug' => 'about','temp'=> 'basic'])}}">About</a></li>
                                      
                                        
                                    </ul>
                                    @else
                                    @include('profile.header')
                                    @endif
                                    
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="genral">
                                    <form action="{{ route('update') }}" method="post" enctype="multipart/form-data">
                                        @csrf
                                        <div class="row">

                                            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                                                <div class="form-group ">
                                                    <strong>Profile Title:</strong>
                                                    <input type="text" name="profile_tittle" class="form-control mt-2" value="{{ $home->profile_tittle ?? '' }}" placeholder="Enter Profile Tittle">
                                                </div>
                                            </div>

                                            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                                                <div class="form-group ">
                                                    <strong>Location:</strong>
                                                    <input type="text" name="location" class="form-control mt-2" value="{{ $home->location ?? '' }}" placeholder="Enter Location">
                                                </div>
                                            </div>

                                            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                                                <div class="form-group">
                                                    <strong>Banner:</strong>
                                                    <input type="file" name="banner" class="form-control mt-2" value="{{ $home->banner ?? '' }}" placeholder="image" style="padding: 3px;" accept="image/*">
                                                    @if (!empty($home->banner))
                                                    <img src="{{ !empty($home->banner) ? $media_base_url . $home->banner : '' }}" class="img-fluid img-thumbnail mt-1" width="150">
                                                    @endif
                                                </div>
                                            </div>

                                            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                                                <div class="d-flex justify-content-end">
                                                    <div class="div">
                                                        <div class="form-group ">
                                                            <button type="button" class="btn btn-sm btn-danger" onclick="genrateQr()">
                                                                Genrate Qr</button>
                                                        </div>
                                                        <div class="mt-3">
                                                            @php
                                                            $user_id = auth()->user()->id;
                                                            $group_id = session('group_id');
                                                            $media_url = $user_id.'_'.$group_id;
                                                            $qr = $media_url.'_QRCode.png';

                                                            @endphp
                                                            <img src="{{ $media_base_url . 'digital/card/qr/' . $qr }}" alt="" style="width: 80px">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                                                <div class="form-group ">
                                                    <strong>Address:</strong>
                                                    <textarea class="form-control" name="address" id="address" placeholder="Address" value="{{ $home->address ?? '' }}">{{ $home->address ?? '' }}</textarea>
                                                </div>
                                            </div>

                                            <div class="col-lg-12 mb-2">
                                                <div class="accordion">
                                                    <label class="accordion-label" id="socialCheckbox">Show Social
                                                        Media:</label>
                                                    <div class="accordion-content col-12" id="inputFieldsContainer" style="">
                                                        <div class="input-fields" id="field_0">
                                                            <div class="social-inputs">

                                                                <i class="fab fa-whatsapp" id="whatsapp" aria-hidden="true"></i>

                                                                <i class="fab fa-facebook-square" id="facebook" aria-hidden="true"></i>

                                                                <i class="fab fa-instagram" id="instagram" aria-hidden="true"></i>

                                                                <i class="fab fa-twitter" id="twitter" aria-hidden="true"></i>

                                                                <i class="fa fa-globe" id="website" aria-hidden="true"></i>
                                                                {{-- <i class="fa fa-plus-circle" id="new_field"
                                                                    aria-hidden="true" style="color:#007bff"></i> --}}
                                                            </div>
                                                        </div>
                                                        @if (isset($social_links))
                                                        @foreach ($social_links as $key => $value)
                                                        <div class="input-fields" id="field_0">
                                                            <div class="social-inputs">
                                                                <div class="input-fields" id="field_{{ $key }}" style="display:flex; margin-bottom:10px;">
                                                                    <input type="text" name="media[{{ $key }}]" class="social-input form-control col-4" placeholder="" value="{{ $key }}" style="margin-right:10px;" readonly>
                                                                    <input type="{{ $key != 'whatsapp' ? 'url' : 'tel' }}" name="media[{{ $key }}]" class="social-input form-control col-4" placeholder="{{ $key != 'whatsapp' ? 'URL' : 'Whatsapp Number' }}" style="margin-right:10px;" value="{{ $value }}">
                                                                    {{-- <input type="number" name="media[{{ $key }}]"class="social-input form-control col-1" > --}}
                                                                    <div><i id="{{ $key }}" class="fas fa-minus-circle remove-field" style="color:red; cursor:pointer; margin-left:10px; font-size:27px;"></i>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        @endforeach
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-footer mt-2">
                                            <button class="btn bg-blue">Submit</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @else
                        <div class="card">
                            <div class="card-body">
                                <div class="text-center">
                                    <p style="font-weight: 700">Please fill your basic detail to go further</p>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-3">
                    @php
                    $user = App\Models\User::where('id',auth()->user()->id)->first();
                    $id = session('group_id');
                    $group_id = App\Models\ProfileGroup::select('id')->where('id', $id)->where('user_id', $user->id)->first();
                    @endphp
                    <div style="display: flex; justify-content:space-between; align-items:center">
                        <h4 class="btn  btn-dark">Live Preview</h4>
                        <span style="cursor: pointer;" title="Preview">
                            <a href="{{ route('visiting.card', ['id'=>$user->id,'groupid' => $group_id->id,'name'=>$user->slug]) }}" target="_blank" class="btn  btn-dark"><i class="fa fa-eye"></i> Visiting Card</a>
                        </span>
                    </div>
                    @include('profile.preview')
                </div>
            </div>
        </div>
    </div>
</section>
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script>
    $('.template-radio').on('click', function() {

        var template = $(this).val();
        $('#template').css('display', 'none');
        $('#menu').css('display', 'block');

        $.ajax({
            url: "{{ route('template.save') }}",
            method: 'get',
            data: {
                template: template
            },
            success: function(response) {
                if (response && response.redirect) {
                    window.location.href = response.redirect;
                }
            },
        });

    });

    function genrateQr() {
        $.ajax({
            type: 'get',
            url: "{{ route('genrate.qr') }}",
            success: function() {
                location.reload()
            }
        })
    }
</script>
<script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>
<script>
    var facebook1 = 0;
    var twitter1 = 0;
    var instagram1 = 0;
    var website1 = 0;
    var whatsapp1 = 0;
    @if(!empty($social_links['facebook']))
    facebook1 = 1;
    @endif
    @if(!empty($social_links['twitter']))
    twitter1 = 1;
    @endif
    @if(!empty($social_links['instagram']))
    instagram1 = 1;
    @endif
    @if(!empty($social_links['website']))
    website1 = 1;
    @endif
    @if(!empty($social_links['whatsapp']))
    whatsapp1 = 1;
    @endif
    $(document).ready(function() {

        $('#facebook').click(function() {
            if (facebook1 < 1) {
                var clickedId = $(this).attr('id');
                var inputFields = '<div class="input-fields" id="field_' + facebook +
                    '" style="display:flex; margin-bottom:10px;"><input type="url" name="media[' +
                    clickedId +
                    ']" class="social-input form-control col-4" placeholder="" style="margin-right:10px;" disabled value="' +
                    clickedId + '"><input type="url" name="media[' + clickedId +
                    ']" class="social-input form-control col-4" placeholder="Facebook Link" style="margin-right:10px;"><i class="fas fa-minus-circle remove-field" id="' +
                    clickedId +
                    '" style="color:red; cursor:pointer; margin-left:10px; font-size:27px;"></i></div>';
                $('#inputFieldsContainer').append(inputFields);
                facebook1++;
            }
        });
        $('#instagram').click(function() {
            if (instagram1 < 1) {
                var clickedId = $(this).attr('id');
                var inputFields = '<div class="input-fields" id="field_' + instagram +
                    '" style="display:flex; margin-bottom:10px;"><input type="url" name="media[' +
                    clickedId +
                    ']" class="social-input form-control col-4" placeholder="" style="margin-right:10px;" disabled value="' +
                    clickedId + '"><input type="url" name="media[' + clickedId +
                    ']" class="social-input form-control col-4" placeholder="Instagram Link" style="margin-right:10px;"><i class="fas fa-minus-circle remove-field" id="' +
                    instagram1 +
                    '" style="color:red; cursor:pointer; margin-left:10px; font-size:27px;"></i></div>';
                $('#inputFieldsContainer').append(inputFields);
                instagram1++;
            }
        });
        $('#website').click(function() {
            if (website1 < 1) {
                var clickedId = $(this).attr('id');
                var inputFields = '<div class="input-fields" id="field_' + website +
                    '" style="display:flex; margin-bottom:10px;"><input type="url" name="media[' +
                    clickedId +
                    ']" class="social-input form-control col-4" placeholder="" style="margin-right:10px;" disabled value="website"><input type="url" name="media[' +
                    clickedId +
                    ']" class="social-input form-control col-4" placeholder="Website Link" style="margin-right:10px;"><i class="fas fa-minus-circle remove-field" id="' +
                    website1 +
                    '" style="color:red; cursor:pointer; margin-left:10px; font-size:27px;"></i></div>';
                $('#inputFieldsContainer').append(inputFields);
                website1++;
            }
        });
        $('#whatsapp').click(function() {
            if (whatsapp1 < 1) {
                var clickedId = $(this).attr('id');
                var inputFields = '<div class="input-fields" id="field_' + whatsapp +
                    '" style="display:flex; margin-bottom:10px;"><input type="tel" name="media[' +
                    clickedId +
                    ']" class="social-input form-control col-4" placeholder="" style="margin-right:10px;" disabled value="' +
                    clickedId + '"><input type="tel" name="media[' + clickedId +
                    ']" class="social-input form-control col-4" placeholder="Whatsapp Number" style="margin-right:10px;"><i class="fas fa-minus-circle remove-field" id="' +
                    whatsapp1 +
                    '" style="color:red; cursor:pointer; margin-left:10px; font-size:27px;"></i></div>';
                $('#inputFieldsContainer').append(inputFields);
                whatsapp1++;
            }
        });
        $('#twitter').click(function() {
            if (twitter1 < 1) {
                var clickedId = $(this).attr('id');
                var inputFields = '<div class="input-fields" id="field_' + twitter +
                    '" style="display:flex; margin-bottom:10px;"><input type="url" name="media[' +
                    clickedId +
                    ']" class="social-input form-control col-4" placeholder="" style="margin-right:10px;" disabled value="' +
                    clickedId + '"><input type="url" name="media[' + clickedId +
                    ']" class="social-input form-control col-4" placeholder="Twitter Link" style="margin-right:10px;"><i class="fas fa-minus-circle remove-field" id="' +
                    twitter1 +
                    '" style="color:red; cursor:pointer; margin-left:10px; font-size:27px;"></i></div>';
                $('#inputFieldsContainer').append(inputFields);
                twitter1++;
            }
        });

        $('#inputFieldsContainer').on('click', '.remove-field', function() {
            $(this).parent('.input-fields').remove();
            var rem = $(this).attr('id');
            if (rem == 'facebook') {
                facebook1--;
            }
            if (rem == 'instagram') {
                instagram1--;
            }
            if (rem == 'website') {
                website1--;
            }
            if (rem == 'whatsapp') {
                whatsapp1--;
            }
            if (rem == 'twitter') {
                twitter1--;
            }

            $.ajax({
                type: 'get',
                url: "{{ route('social.delete') }}",
                data: {
                    rem: rem,
                },
                success: function(res) {
                    if (res.status == 200) {
                        location.reload()
                    } else {
                        alert("something wen't wrong try after sometime");
                    }
                }
            })
        });
    });

    $(document).ready(function() {
        var inputFieldContainerStyle = document.getElementById("inputFieldsContainer").style;
        var isAccordionVisible;

        if (inputFieldContainerStyle.display === "block") {
            isAccordionVisible = true;
        } else {
            isAccordionVisible = false;
        }
        $('#socialCheckbox').click(function() {
            if (isAccordionVisible) {
                $('#inputFieldsContainer').slideUp();
                $('#inputFieldsContainer').slideUp();

                inputFieldsContainer
            } else {
                $('#inputFieldsContainer').slideDown();

            }
            isAccordionVisible = !isAccordionVisible; // Toggle visibility state
        });
    });
</script>
@endsection