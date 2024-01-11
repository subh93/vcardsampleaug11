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
                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-9">
                    <div id="template" style="display:block">
                        <div class="card">
                            <div class="card_header mb-2" style="background-color: ghostwhite;">
                                <h4 class="m-3">Select Templete</h4>
                            </div>
                            <div class="row card_body">
                                <div class="m-3 card col-xs-12 col-sm-12 col-md-12 col-lg-3">
                                    <img src="{{ asset('img/templete/basic.png') }}" class="img-fluid img-thumbnail mt-1" alt="" style="width:100%; height:200px;" id="" data-toggle="modal" data-target="#myModal" />
                                    <div style="text-align: center;">
                                        <input type="radio" class="template-radio" id="template1" name="template" value="basic" data-modal-target="#myModal">
                                        <label for="template1">
                                            <h5>Basic</h5>
                                        </label><br>
                                    </div>
                                </div>

                                <!-- Modal -->
                                <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-body">
                                                <img src="{{ asset('img/templete/basic.png') }}" class="img-fluid img-thumbnail mt-1">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="m-3 card col-xs-12 col-sm-12 col-md-12 col-lg-3">
                                    <img src="{{ asset('img/templete/basic.png') }}" alt="" class="img-fluid img-thumbnail mt-1" style="width:100%; height:200px;" data-toggle="modal" data-target="#myModal1" id="" />
                                    <div style="text-align: center;">
                                        <input type="radio" class="template-radio" id="template2" name="template" value="customized-field" data-modal-target="#myModal1">
                                        <label for="template2">
                                            <h5>Basic Customized-field</h5>
                                        </label><br>
                                    </div>
                                </div>
                                <div class="modal fade" id="myModal1" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-body">
                                                <img src="{{ asset('img/templete/basic.png') }}" class="img-fluid img-thumbnail mt-1">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="m-3 card col-xs-12 col-sm-12 col-md-12 col-lg-3">
                                    <img src="{{ asset('img/templete/basic.png') }}" alt="" class="img-fluid img-thumbnail mt-1" style="width:100%; height:200px;" data-toggle="modal" data-target="#myModal2" id="" />
                                    <div style="text-align: center;">
                                        <input type="radio" class="template-radio" id="template3" name="template" value="create-template" data-modal-target="#myModal2">
                                        <label for="template3">
                                            <h5>Create Template</h5>
                                        </label><br>
                                    </div>
                                </div>
                                <div class="modal fade" id="myModal2" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-body">
                                                <img src="{{ asset('img/templete/basic.png') }}" class="img-fluid img-thumbnail mt-1">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                  
                </div>

              
            </div>
        </div>
    </div>
</section>
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script>
 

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