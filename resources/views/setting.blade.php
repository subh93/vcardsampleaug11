@extends('layouts.master')

@section('content')
<div class="bg-white px-3 py-1" style="display: flex; justify-content:space-between; align-items:center">
    <div>
        <h4 class=" text-bold my-0 mr-2" style="color: #0A58CA;">{{ __('Setting') }}</h4>
        <li class="brdcmb text-muted mr-2 brdcrum"><a href="{{ route('backend.dashboard') }}">{{ __('Dashboard') }}</a>
        </li>>>
        <li class="brdcmb text-muted brdcrum">{{ __('Setting') }}</li>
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
        <div class="card-body">
            <div id="accordion" role="tablist" aria-multiselectable="true">
                <div class="row">

                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6" style="width: 100%;">
                        <div class="card" style="width: 100%;">
                            <h5 class="card-header  bg-danger" role="tab" id="headingOne">
                                <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne" class="d-block">
                                    <i class="fa fa-chevron-down pull-right"></i> Home
                                </a>
                            </h5>

                            <div id="collapseOne" class="collapse" role="tabpanel" aria-labelledby="headingOne" style="width: 100%;">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-3"><strong>Profile tittle</strong></div>
                                        <div class="col-7">{{ $home->profile_tittle ?? '' }}</div>
                                        <div class="col-2">
                                            <div class="custom-control custom-switch ">
                                                <input type="checkbox" class="custom-control-input home" id="tittle_visibility" {{ (!empty($visible) ? $visible->tittle_visibility : '') == 1 ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="tittle_visibility"></label>
                                            </div>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="row">
                                        <div class="col-3"><strong>Location</strong></div>
                                        <div class="col-7">{{ $home->location ?? '' }}</div>
                                        <div class="col-2">
                                            <div class="custom-control custom-switch ">
                                                <input type="checkbox" class="custom-control-input home" id="location_visibility" {{ (!empty($visible) ? $visible->location_visibility : '') == 1 ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="location_visibility"></label>
                                            </div>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="row">
                                        <div class="col-3"><strong>Banner</strong></div>
                                        <div class="col-7">
                                            @if (!empty($home))
                                            <img src="{{ $media_base_url . $home->banner ?? '' }}" class="img-fluid img-thumbnail" style="width:100px">
                                            @endif
                                        </div>
                                        <div class="col-2">
                                            <div class="custom-control custom-switch ">
                                                <input type="checkbox" class="custom-control-input home" id="logo_visibility" {{ (!empty($visible) ? $visible->logo_visibility : '') == 1 ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="logo_visibility"></label>
                                            </div>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="row">
                                        <div class="col-3"><strong>Address</strong></div>
                                        <div class="col-7">{{ $home->address ?? '' }}</div>
                                        <div class="col-2">
                                            <div class="custom-control custom-switch ">
                                                <input type="checkbox" class="custom-control-input home" id="address_visibility" {{ (!empty($visible) ? $visible->address_visibility : '') == 1 ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="address_visibility"></label>
                                            </div>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="row">
                                        <div class="col-3"><strong>Qr code</strong></div>
                                        <div class="col-7">
                                            @php
                                            $group_id = session('group_id');
                                            $user_id = auth()->user()->id;
                                            $profilegrp = App\Models\ProfileGroup::select('profile_slug')->where('user_id',$user_id)        ->where('id',$group_id)->first();
                                            $qr = $profilegrp->profile_slug. '_QRCode.png';
                                            $url = $media_base_url . 'digital/card/qr/' . $qr;
                                            $qrcode = App\Helpers\Common::isValidUrl($url);
                                            @endphp
                                            @if(!empty($qrcode == 200))
                                            <img src="{{ $url ?? '' }}" id="" alt="Loqal QR Code" style="width: 100px" />
                                            @endif
                                        </div>
                                        <div class="col-2">
                                            <div class="custom-control custom-switch ">
                                                <input type="checkbox" class="custom-control-input home" id="qrcode_visibility" {{ (!empty($visible) ? $visible->qrcode_visibility : '') == 1 ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="qrcode_visibility"></label>
                                            </div>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="row">
                                        <div class="col-3"><strong>Phone</strong></div>
                                        <div class="col-7">
                                            {{ $user->phone_number ?? '' }}
                                        </div>
                                        <div class="col-2">
                                            <div class="custom-control custom-switch ">
                                                <input type="checkbox" class="custom-control-input home" id="phone_visibility" {{ (!empty($visible) ? $visible->phone_visibility : '') == 1 ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="phone_visibility"></label>
                                            </div>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="row">
                                        <div class="col-3"><strong>Whatsapp</strong></div>
                                        <div class="col-7">
                                            {{ $home->whatsapp ?? '' }}
                                        </div>
                                        <div class="col-2">
                                            <div class="custom-control custom-switch ">
                                                <input type="checkbox" class="custom-control-input home" id="whatsapp_visibility" {{ (!empty($visible) ? $visible->whatsapp_visibility : '') == 1 ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="whatsapp_visibility"></label>
                                            </div>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="row">
                                        <div class="col-3"><strong>Website</strong></div>
                                        <div class="col-7">
                                            {{ $home->Website ?? '' }}
                                        </div>
                                        <div class="col-2">
                                            <div class="custom-control custom-switch ">
                                                <input type="checkbox" class="custom-control-input home" id="website_visibility" {{ (!empty($visible) ? $visible->website_visibility : '') == 1 ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="website_visibility"></label>
                                            </div>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="row">
                                        <div class="col-3"><strong>Email</strong></div>
                                        <div class="col-7">
                                            {{ $user->email ?? '' }}
                                        </div>
                                        <div class="col-2">
                                            <div class="custom-control custom-switch ">
                                                <input type="checkbox" class="custom-control-input home" id="email_visibility" {{ (!empty($visible) ? $visible->email_visibility : '') == 1 ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="email_visibility"></label>
                                            </div>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="row">
                                        <div class="col-3"><strong>Social Network</strong></div>
                                        <div class="col-7">
                                            {{ $home->facebook ?? '' }} {{ $home->instagram ?? '' }}
                                            {{ $home->twitter ?? '' }}
                                        </div>
                                        <div class="col-2">
                                            <div class="custom-control custom-switch ">
                                                <input type="checkbox" class="custom-control-input home" id="social_visibility" {{ (!empty($visible) ? $visible->social_visibility : '') == 1 ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="social_visibility"></label>
                                            </div>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="row">
                                        <div class="col-3"><strong>Desigination</strong></div>
                                        <div class="col-7">
                                            {{ ucwords($user->designation ?? '' )}}
                                        </div>
                                        <div class="col-2">
                                            <div class="custom-control custom-switch ">
                                                <input type="checkbox" class="custom-control-input home" id="desigination_visibility" {{ (!empty($visible) ? $visible->desigination_visibility : '') == 1 ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="desigination_visibility"></label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @if (!empty($about))
                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                        <div class="card">
                            <h5 class="card-header bg-warning" role="tab" id="headingTwo">
                                <a class="collapsed d-block" data-toggle="collapse" data-parent="#accordion" href="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                    <i class="fa fa-chevron-down pull-right"></i> About
                                </a>
                            </h5>
                            <div id="collapseTwo" class="collapse" role="tabpanel" aria-labelledby="headingTwo">
                                <div class="card-body">

                                    <div class="row">
                                        <div class="col-3"><strong>About</strong></div>
                                        <div class="col-7">
                                            {!! $about->about !!}
                                        </div>
                                        <div class="col-2">
                                            <div class="custom-control custom-switch ">
                                                <input type="checkbox" class="custom-control-input" id="about_{{ $about->id }}" onchange="about('{{ $about->id }}')" {{ (!empty($visible) ? $about->visibility : '') == 1 ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="about_{{ $about->id }}"></label>
                                                <input type="hidden" id="aboutId" name="" value="{{ $about->id ?? '' }}">
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    @if (!empty($gallery) && count($gallery) > 0)
                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                        <div class="card">
                            <h5 class="card-header bg-success" role="tab" id="headingThree">
                                <a class="collapsed d-block" data-toggle="collapse" data-parent="#accordion" href="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                    <i class="fa fa-chevron-down pull-right"></i> Gallery
                                </a>
                            </h5>
                            <div id="collapseThree" class="collapse" role="tabpanel" aria-labelledby="headingThree">
                                <div class="card-body">
                                    @foreach ($gallery as $img)
                                    <div class="row">
                                        <div class="col-3"><strong>{{ $img->name ?? '' }}</strong></div>
                                        <div class="col-7">
                                            <img src="{{ $media_base_url . $img->gallery ?? '' }}" class="img-fluid img-thumbnail" style="width:220px;height:100px">
                                        </div>
                                        <div class="col-2">
                                            <div class="custom-control custom-switch ">
                                                <input type="checkbox" onchange="gallery('{{ $img->id }}')" class="custom-control-input" id="img_{{ $img->id }}" {{ $img->visibility == 1 ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="img_{{ $img->id }}"></label>
                                                <input type="hidden" id="gallery" name="" value="{{ $img->id }}">
                                            </div>
                                        </div>
                                    </div>
                                    <hr>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                    @if (!empty($clients) && count($clients) > 0)
                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                        <div class="card">
                            <h5 class="card-header bg-primary" role="tab" id="headingFour">
                                <a class="collapsed d-block" data-toggle="collapse" data-parent="#accordion" href="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                                    <i class="fa fa-chevron-down pull-right"></i> Client
                                </a>
                            </h5>
                            <div id="collapseFour" class="collapse" role="tabpanel" aria-labelledby="headingFour">
                                <div class="card-body">
                                    @foreach ($clients as $client)
                                    <div class="row">
                                        <div class="col-3"><strong>{{ $client->name ?? '' }}</strong></div>
                                        <div class="col-7">
                                            <img src="{{ $media_base_url . $client->logo ?? '' }}" class="img-fluid img-thumbnail" style="width:220px;height:100px">
                                        </div>
                                        <div class="col-2">
                                            <div class="custom-control custom-switch ">
                                                <input type="checkbox" class="custom-control-input" onchange="client('{{ $client->id }}')" id="client_{{ $client->id }}" {{ $client->visibility == 1 ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="client_{{ $client->id }}"></label>
                                                <input type="hidden" id="client" name="" value="{{ $client->id }}">
                                            </div>
                                        </div>
                                    </div>
                                    <hr>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                    @if(!empty($services) && count($services) > 0)
                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                        <div class="card">
                            <h5 class="card-header bg-dark" role="tab" id="headingFive">
                                <a class="collapsed d-block" data-toggle="collapse" data-parent="#accordion" href="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                                    <i class="fa fa-chevron-down pull-right"></i> Services
                                </a>
                            </h5>
                            <div id="collapseFive" class="collapse" role="tabpanel" aria-labelledby="headingFive">
                                <div class="card-body">
                                    @foreach ($services as $service)
                                    <div class="row">
                                        <div class="col-3"><strong>{{ $service->tittle ?? '' }}</strong></div>
                                        <div class="col-7">
                                            <img src="{{ $media_base_url . $service->icon ?? '' }}" class="img-fluid img-thumbnail" style="width:220px;height:100px">
                                        </div>
                                        <div class="col-2">
                                            <div class="custom-control custom-switch ">
                                                <input type="checkbox" class="custom-control-input" onchange="service('{{ $service->id }}')" id="service_{{ $service->id }}" {{ $service->visibility == 1 ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="service_{{ $service->id }}"></label>
                                            </div>
                                        </div>
                                    </div>
                                    <hr>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                    @if(!empty($document) && count($document) > 0)
                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                        <div class="card">
                            <h5 class="card-header bg-indigo" role="tab" id="headingSix">
                                <a class="collapsed d-block" data-toggle="collapse" data-parent="#accordion" href="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
                                    <i class="fa fa-chevron-down pull-right"></i> Document
                                </a>
                            </h5>
                            <div id="collapseSix" class="collapse" role="tabpanel" aria-labelledby="headingSix">
                                <div class="card-body">
                                    @foreach ($document as $doc)
                                    <div class="row">
                                        <div class="col-3"><strong>{{ $doc->name ?? '' }}</strong></div>
                                        <div class="col-7">
                                            <img src="{{ $media_base_url . $doc->document ?? '' }}" class="img-fluid img-thumbnail" style="width:220px;height:100px">
                                        </div>
                                        <div class="col-2">
                                            <div class="custom-control custom-switch ">
                                                <input type="checkbox" onchange="saveDocument('{{ $doc->id }}')" class="custom-control-input" id="doc_{{ $doc->id }}" {{ $doc->visibility == 1 ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="doc_{{ $doc->id }}"></label>
                                            </div>
                                        </div>
                                    </div>
                                    <hr>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
<script>
    var check = document.querySelectorAll('.home');

    check.forEach(function(checkbox) {
        checkbox.addEventListener('change', function() {
            var value = "";
            var name = checkbox.id;
            if (checkbox.checked) {
                value = 1;
            } else {
                value = 2;
            }

            $.ajax({
                type: 'GET',
                url: "{{ route('home.setting') }}",
                data: {
                    value: value,
                    name: name
                },
            });
        });
    });


    function about(id) {
        var about_id = 'about_' + id;
        var isChecked = document.getElementById(about_id).checked;
        var value = "";
        var aboutId = $('#aboutId').val();
        if (isChecked == true) {
            value = 1;
        } else {
            value = 2;
        }
        $.ajax({
            type: 'GET',
            url: "{{ route('about.setting') }}",
            data: {
                id: id,
                value: value,
            },
        });
    }

    function client(id) {
        var client_id = 'client_' + id;
        var isChecked = document.getElementById(client_id).checked;
        var value = "";
        var clientId = $('#client').val();
        if (isChecked == true) {
            value = 1;
        } else {
            value = 2;
        }
        $.ajax({
            type: 'GET',
            url: "{{ route('client.setting') }}",
            data: {
                id: id,
                value: value,
            },
        });
    }

    function gallery(id) {
        var img_id = 'img_' + id;
        var isChecked = document.getElementById(img_id).checked;
        var value = "";
        var galleryId = $('#gallery').val();
        if (isChecked == true) {
            value = 1;
        } else {
            value = 2;
        }
        $.ajax({
            type: 'GET',
            url: "{{ route('gallery.setting') }}",
            data: {
                id: id,
                value: value,
            },
        });
    }

    function service(id) {
        var service_id = 'service_' + id;
        var isChecked = document.getElementById(service_id).checked;
        var value = "";
        if (isChecked == true) {
            value = 1;
        } else {
            value = 2;
        }
        $.ajax({
            type: 'GET',
            url: "{{ route('service.setting') }}",
            data: {
                id: id,
                value: value,
            },
        });
    }

    function saveDocument(id) {
        var doc_id = 'doc_' + id
        var isChecked = document.getElementById(doc_id).checked;
        var value = "";
        if (isChecked == true) {
            value = 1;
        } else {
            value = 2;
        }
        $.ajax({
            type: 'GET',
            url: "{{ route('document.setting') }}",
            data: {
                id: id,
                value: value,
            },
        });
    }
</script>
@endsection