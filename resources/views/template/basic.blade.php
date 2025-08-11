@extends('layouts.vcard')
@section('content')
<style> 
.fabs {
  bottom: 0;
  position: fixed;
  margin: 1em;
  right: 0;
  z-index: 998;
}

.icons {
  display: block;
  width: 56px;
  height: 56px;
  border-radius: 50%;
  text-align: center;
  color: #FFF;
  background: #fd6151;
  margin: 25px auto 0;
  box-shadow: 0 0 4px rgba(0, 0, 0, 0.14), 0 4px 8px rgba(0, 0, 0, 0.28);
  cursor: pointer;
  transition: all 0.1s ease-out;
  position: relative;
  z-index: 998;
  overflow: hidden;
}
.icons.animate-plus {
  -webkit-animation: 1.5s linear 0s infinite normal pulse;
          animation: 1.5s linear 0s infinite normal pulse;
  transition: ease-in-out 0.2s;
}

.icons > i {
  font-size: 1.5em;
  line-height: 55px;
  transition: all 0.2s ease-in-out;
}

.icons:not(:last-child) {
  width: 0;
  height: 0;
  margin: 20px auto 0;
  opacity: 0;
  visibility: hidden;
}

.icons:not(:last-child) > i {
  font-size: 1em;
  line-height: 40px;
}

.icons:not(:last-child).is-visible {
  width: 50px;
  height: 50px;
  display: flex;
  justify-content: center;
  align-items: center;
  opacity: 1;
  visibility: visible;
  text-decoration: none;
  background-color: #070346;
}

.icons:nth-last-child(1) {
  transition-delay: 25ms;
}

.icons:not(:last-child):nth-last-child(2) {
  transition-delay: 20ms;
}

.icons:not(:last-child):nth-last-child(3) {
  transition-delay: 40ms;
}

.icons:not(:last-child):nth-last-child(4) {
  transition-delay: 60ms;
}

.icons:not(:last-child):nth-last-child(5) {
  transition-delay: 80ms;
}

.icons:not(:last-child):active,
.icons:not(:last-child):focus,
.icons:not(:last-child):hover {
  box-shadow: 0 0 6px rgba(0, 0, 0, 0.16), 0 6px 12px rgba(0, 0, 0, 0.32);
  color: #fff;
}

</style>
    <!-- Brand Card Slider -->
    <section class="slider-sec">
        <div class="container">
            <div class="slide-container swiper d-flex justify-content-center">
                <div class="slide-content ">
                    <div class="card-wrapper swiper-wrapper ">
                        @if (!empty($comps))
                            <div class="card nav nav-tabs" id="myTab" role="tablist">
                                <div class="image-content nav-item" role="presentation">
                                    <div class="row">
                                        @foreach ($comps as $comp)
                                            <div class="col">
                                               
                                                    <div class="card-image nav-link" id="loqal-tab" type="button"
                                                        role="tab" aria-controls="loqal" aria-selected="true">                                                     
                                                        <img src="{{asset('storage/locomedia/' . $comp->logo)}}" alt=""
                                                            style="width: 100%;height:100%">
                                                        <!-- <img src="{{ $media_base_url . $comp->logo ?? '' }}" alt=""
                                                            style="width: 100%;height:100%"> -->
                                                    </div>
                                               
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

    </section>
    <!-- Brand Card Slider -->

    <!-- V-Card section -->
    <div class="main">
        <div class="tab-content" id="myTabContent">
            <div class="container tab-pane fade show active" id="loqal" role="tabpanel" aria-labelledby="loqal-tab">
                <!-- Desktop Menu Links -->
                <div class="main-menu" id="main-menu-2">
                    <ul class="main-menu-list">
                       {{-- <li><a href="#home-2" class="link-home-2 menuActive">Home</a></li>
                        @foreach (Config('project.modules') as $module)
                            @foreach ($menus as $menu)
                                @if ($module == $menu->module)
                                    <li>
                                        <a href="#{{ $menu->menu_slug }}"
                                            class="{{ 'link-page-2' }}">{{ ucwords($menu->menu_name) }}</a>
                                    </li>
                                @endif
                            @endforeach
                        @endforeach
                        <li><a href="#contact" class="link-page-2">Write to {{ $person_data['name'] ?? '' }}</a></li>--}}

                         <li><a href="#home-2" class="link-home-2 menuActive">Home</a></li>
                        <li><a href="#about" class="link-page-2">About</a></li>
                        {{-- <li><a href="#service" class="link-page-2">Services</a></li>
                        <li><a href="#gallery" class="link-page-2">Gallery</a></li>
                        <li><a href="#clients" class="link-page-2">Clients</a></li>
                        <li><a href="#documents" class="link-page-2">Documents</a></li>--}}
                        <li><a href="#contact" class="link-page-2">Write to {{ $person_data['name'] ?? '' }}</a></li> 
                    </ul>
                </div>

                <!-- Home -->
                <div class="section-vcardbody section-home ps-container ps-active-y" id="section-home-2">
                    <!-- Description -->
                    <div class="vcard-profile-description">
                        <!-- Description feature -->
                        <div class="vcard-profile-description-feature">
                            @if ($message = Session::get('success'))
                                <div class="alert alert-success col-md-12">
                                    <span>{{ $message }}</span>
                                </div>
                            @endif
                            <!-- item -->
                            <div class="vcard-profile-description-ft-item">
                                <ul>
                                    @if (!empty($visibility))
                                        @if ($visibility->phone_visibility == 1 && !empty($user_2->phone_number))
                                            <li>
                                                <a href="tel:{{ $user_2->phone_number ?? '' }}"><i
                                                        class="fas fa-mobile-alt"></i></a><span>Dial my
                                                    number</span>
                                            </li>
                                        @endif
                                        @if ($visibility->whatsapp_visibility == 1 && !empty($home->whatsapp))
                                            <li>
                                                <a href="https://wa.me/{{ $home->whatsapp ?? '' }}"><i
                                                        class="fab fa-whatsapp"></i></a><span>Whatsapp
                                                    me</span>
                                            </li>
                                        @endif
                                        @if ($visibility->email_visibility == 1 && !empty($user_2->email))
                                            <li>
                                                <a href="mailto:{{ $user_2->email ?? '' }}"><i
                                                        class="far fa-envelope"></i></a><span>Write to
                                                    me</span>
                                            </li>
                                        @endif
                                        @if ($visibility->website_visibility == 1 && !empty($home->globe))
                                            <li>
                                                <a href="{{ $home->globe ?? '' }}" target="_blank"><i
                                                        class="far fa-globe"></i></a><span>Visit our website</span>
                                            </li>
                                        @endif
                                    @endif

                                </ul>
                            </div>
                            <!-- item -->
                        </div>
                        <!-- /Description feature -->
                    </div>

                    <!-- Links -->
                    <div class="vcard-footer">
                        <!-- Social Icons -->
                        @if (!empty($visibility))
                            @if ($visibility->social_visibility == 1)
                                <div class="footer-social-icons">
                                    @if (!empty($home->facebook))
                                        <a href="{{ $home->facebook ?? '' }}" target="_blank"><i
                                                class="fab fa-facebook-f"></i></a>
                                    @endif
                                    @if (!empty($home->instagram))
                                        <a href="{{ $home->instagram ?? '' }}" target="_blank"><i
                                                class="fab fa-instagram"></i></a>
                                    @endif
                                    @if (!empty($home->twitter))
                                        <a href="{{ $home->twitter ?? '' }}" target="_blank"><i
                                                class="fab fa-twitter"></i></i></a>
                                    @endif
                                </div>
                            @endif
                        @endif
                        <!-- /Social Icons -->
                    </div>
                    <!-- Links -->

                    <div class="vcard-profile-description">
                        <!-- Profile title -->
                        @if (!empty($visibility))
                            @if ($visibility->tittle_visibility == 1)
                                <h2 class="profile-title">{{ ucwords($home->profile_tittle ?? '') }}</h2>
                            @endif
                            @if ($visibility->location_visibility == 1)
                                <h3 class="profile-subtitle">{{ ucwords($home->location ?? '') }}</h3>
                            @endif
                            <!-- /Profile Title -->
                            <!-- Description Text -->
                            <hr class="hr1" />
                            <div class="vcard-profile-description-text">
                                @if ($visibility->address_visibility == 1)
                                    <p><i class="fas fa-map-marker-alt mr-1"></i>{{ ucwords($home->address ?? '') }}</p>
                                @endif
                            </div>
                        @endif
                        <!--/ Description Text -->
                    </div>

                    <div class="">
                        @if (!empty($visibility) && $visibility->qrcode_visibility == 1)
                            <div class="vcard-profile-pic qr-img text-center">
                                @php
                                    $profilegrp = App\Models\ProfileGroup::select('profile_slug')->where('user_id',$user_id)    ->where('id',$groupid)->first();
                                    $qr = $profilegrp->profile_slug. '_QRCode.png';
                                    $url = $media_base_url . 'digital/card/qr/' . $qr;
                                    $qrcode = App\Helpers\Common::isValidUrl($url);    
                                @endphp
                                @if (!empty($qrcode == 200))
                                    <img src="{{ $url ?? '' }}" id="" style="width: 40%" />
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
                <!-- Home -->
                @foreach ($menus as $menu)
                    @if ( !empty($about) && $about->visibility == 1 && !empty($menu) && $menu->menu_slug == 'about') 
                        <!-- About -->
                        <div class="section-vcardbody section-page ps-container ps-active-y" id="about">

                            <!-- SECTION: Education -->
                            <div class="section-education">

                                <!-- Section title -->
                                <h2 class="section-title">About {{ ucwords($user_2->name) ?? '' }}</h2>
                                <!-- /Section title -->
                                <!-- Resume Item -->

                                <div class="resume-item">
                                    <!-- content -->
                                    <div class="graduation-description" style="word-wrap: break-word !important;">
                                        {!! $about->about !!}
                                    </div>
                                    <!-- /Content -->
                                </div>

                                <!-- /Resume Item -->

                                <!-- /Resume Item -->
                            </div>
                            <!--/ SECTION: Education -->

                        </div>
                    @endif
                @endforeach
                <!-- About -->
              
                @foreach ($menus as $menu)
                    @if (!empty($services) && count($services) > 0 && !empty($menu) && $menu->module == 'Service')
                        <!-- Service -->
                        <div class="section-vcardbody section-page ps-container ps-active-y" id="service">
                            <div class="section-blog">
                                <!-- Section title -->
                                <h2 class="section-title">Services</h2>
                                <!-- /Section title -->

                                <!-- BLOG POSTS -->
                                <div class="blog-posts">
                                    <!-- blog-item -->

                                    @foreach ($services as $service)
                                        @if ($service->visibility == 1)
                                            <div class="blog-item text-center">
                                                <div class="blog-item-wrapper">
                                                    <!-- blog item thumbnail -->
                                                    <div class="blog-item-thumb">
                                                        <a href="#!" class="d-flex justify-content-center">
                                                            <img id=""
                                                                src="{{ $media_base_url . $service->icon ?? '' }}"
                                                                class="img-fluid img-thumbnail mt-1"
                                                                style="width:150px;height:150px;border-radius:50%">
                                                        </a>
                                                    </div>
                                                    <!-- /blog item thumbnail -->
                                                    <!-- Blog item - infos -->

                                                    <div class="blog-item-infos">
                                                        <!-- blog-item-title -->
                                                        <div class="blog-item-title-wrapper">
                                                            <h2 class="blog-item-title title-border"><a href="#!"
                                                                    class="loadPost">{{ ucwords($service->tittle) ?? '' }}</a>
                                                            </h2>
                                                        </div>
                                                        <!-- /blog-item-title -->
                                                        <!-- blog item - description -->
                                                        <div class="blog-item-description">
                                                            <p>
                                                                {{ ucwords($service->description) ?? '' }}
                                                            </p>
                                                        </div>
                                                        <!-- /blog-item-description -->
                                                    </div>
                                                    <!-- /blog item - infos -->
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach


                                </div>
                                <!-- /BLOG POSTS -->

                                <!-- All Services -->
                                @if (!empty($company->website))
                                    <div class="blog-item-link text-center">
                                        <a target="_blank" href="{{ $company->website ?? '' }}"
                                            class="btn btn-default loadPost">View
                                            All</a>
                                    </div>
                                @endif

                                <!-- All Services -->
                            </div>
                        </div>
                        <!-- Service -->
                    @endif
                @endforeach
                
                @foreach ($menus as $menu)
               
                    @if (!empty($imgs) && count($imgs) > 0 && $menu->menu_slug == 'gallery')
                        <!--Gallery -->
                        <div class="section-vcardbody section-page ps-container ps-active-y" id="gallery">
                            <div class="client-section">
                                <!-- Section title -->
                                <h2 class="section-title">Gallery</h2>
                                <!-- /Section title -->
                                <div class="blog-posts text-center">
                                    @foreach ($imgs as $img)
                                        @if ($img->visibility == 1)
                                            <div class="blog-item">
                                                <div class="blog-item-wrapper">
                                                    <div class="blog-item-thumb">
                                                        <a href="#!" class="d-flex justify-content-center">
                                                            <img id=""
                                                                src="{{ $media_base_url . $img->gallery ?? '' }}"
                                                                class="img-fluid img-thumbnail mt-1"
                                                                style="width:150px;height:150px;border-radius:50%">
                                                        </a>
                                                    </div>
                                                    <div class="blog-item-infos">
                                                        <!-- blog-item-title -->
                                                        <div class="blog-item-title-wrapper">
                                                            <h2 class="blog-item-title title-border"><a href="#!"
                                                                    class="loadPost">{{ ucwords($img->name) ?? '' }}</a>
                                                            </h2>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <!--Gallery -->
                    @endif
                @endforeach

                @foreach ($menus as $menu)
                    @if (!empty($clients) && count($clients) > 0 && !empty($menu) && $menu->menu_slug == 'client')
                        <!-- Clients -->
                        <div class="section-vcardbody section-page ps-container ps-active-y" id="client">
                            <div class="client-section">
                                <!-- Section title -->
                                <h2 class="section-title">Clients</h2>
                                <!-- /Section title -->
                                <div class="blog-posts text-center">
                                    @foreach ($clients as $client)
                                        @if ($client->visibility == 1)
                                            <div class="blog-item">
                                                <div class="blog-item-wrapper">
                                                    <div class="blog-item-thumb">
                                                        <a href="#!" class="d-flex justify-content-center">
                                                            <img id=""
                                                                src="{{ $media_base_url . $client->logo ?? '' }}"
                                                                class="img-fluid img-thumbnail mt-1"
                                                                style="width:150px;height:150px;border-radius:50%">
                                                        </a>
                                                    </div>
                                                    <div class="blog-item-infos">
                                                        <div class="blog-item-title-wrapper">
                                                            <h2 class="blog-item-title title-border"><a href="#!"
                                                                    class="loadPost">{{ ucwords($client->name) ?? '' }}</a>
                                                            </h2>
                                                        </div>
                                                        <div class="blog-item-description">
                                                            <p>
                                                                {{ ucwords($client->description) ?? '' }}
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <!-- Clients -->
                    @endif
                @endforeach

                @foreach ($menus as $menu)
                    @if (!empty($documents) && count($documents) > 0 && !empty($menu) && $menu->menu_slug == 'document')
                        <!-- Documents -->
                        <div class="section-vcardbody section-page ps-container ps-active-y" id="document">
                            <div class="document-section">
                                <!-- Section title -->
                                <h2 class="section-title">Documents</h2>
                                <div class="blog-posts text-center">
                                    @foreach ($documents as $document)
                                        @if ($document->visibility == 1)
                                            <div class="blog-item">
                                                <div class="blog-item-wrapper">
                                                    <div>
                                                        <iframe src="{{ $media_base_url . $document->document ?? '' }}"
                                                            style="width: 100%"></iframe>
                                                    </div>
                                                    <div class="blog-item-infos">
                                                        <div class="blog-item-title-wrapper">
                                                            <p class="blog-item-title title-border"><a href="#!"
                                                                    class="loadPost">{{ ucwords($document->name) ?? '' }}</a>
                                                            </p>
                                                        </div>
                                                        <div class="blog-item-description">
                                                            <p>
                                                                {{ ucwords($document->description) ?? '' }}
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach

                <div class="section-vcardbody section-page ps-container ps-active-y" id="contact">
                    <div class="section-contact">
                        <!-- Section title -->
                        <h2 class="section-title">Write to {{ ucwords($user_2->name) ?? '' }}</h2>
                        <!-- /Section title -->

                        <!-- Contact infos -->
                        <!-- <div class="contact-infos">
                                        <h4 class="contact-subtitle-1"><i class="fa fa-map"></i>&nbsp; Address</h4>
                                        <p>2nd Floor, WZC 21-22, Dwarka Mor, New Delhi, Delhi – 110075, India</p>
                                        <h4 class="contact-subtitle-1"><i class="fa fa-phone-square"></i>&nbsp; Phone</h4>
                                        <p>{{ $person_data['loqal']['phone'] ?? '' }}</p>
                                        <h4 class="contact-subtitle-1"><i class="fa fa-envelope"></i>&nbsp; Mail</h4>
                                        <p>{{ $person_data['loqal']['email'] ?? '' }}</p>
                                        </div>-->
                        <!-- /Contact infos -->

                        <!-- Contact form -->
                        <h4 class="contact-subtitle-1"><i class="fa fa-paper-plane-o"></i>&nbsp; Send Message</h4>
                        <form id="contactForm2" action="{{ route('vcard.mail') }}" method="post" class="form"
                            novalidate="novalidate">
                            @csrf
                            <input type='hidden' name="user" value="{{ $user_2->user_id ?? '' }}">
                            <input type='hidden' name="profile" value="{{ $profile ?? '' }}">
                            <!-- Form Field -->
                            <div class="form-group">
                                <input class="form-control required" id="name2" name="name" placeholder="Name"
                                    type="text" required minlength="3" maxlength="50" />
                            </div>
                            <!-- /Form Field -->
                            <!-- Form Field -->
                            <div class="form-group">
                                <input class="form-control required" id="email2" name="email" placeholder="Email"
                                    type="email" required />
                            </div>
                            <!-- /Form Field -->
                            <!-- Form Field -->
                            <div class="form-group">
                                <input class="form-control required" id="subject2" type="text" name="subject"
                                    placeholder="Subject" required minlength="5" maxlength="200" />
                            </div>
                            <!-- /Form Field -->
                            <!-- Form Field -->
                            <div class="form-group">
                                <textarea class="form-control required" id="message2" name="message" placeholder="Message" rows="5" required
                                    minlength="5" maxlength="500"></textarea>
                            </div>
                            <!-- /Form Field -->
                            <!-- Form Field -->
                            <div class="form-group">
                                <button type="button" onclick="sendForm()" id="writeTo"
                                    class="btn btn-default form-send">Send</button>
                            </div>
                            <!-- /Form Field -->
                        </form>
                        <!-- /Contact Form -->
                    </div>
                </div>
                <!-- Contact -->
            </div>
        </div>
    </div>
    <!-- V-Card section -->

    <!-- Float Button section -->

    <div class="fabs">
        <a href="whatsapp://send?text={{ urldecode(url()->current()) }}" target="_blank" class="icons"><i
                class="fas fa-share-alt"></i></a>
        {{-- <a href="{{ asset($person_data['loqal']['addtocontact'] ?? '') }}" target="_blank" class="icons"><i class="fas fa-user-plus"></i></a> --}}
        <span id="prime" class="icons animate-plus"><i class="fas fa-plus"></i></span>
    </div>
    <!-- Float Button section -->

    <script>
        function sendForm() {
            $name = $('#name2').val();
            $email = $('#email2').val();
            $subject = $('#subject2').val();
            $message = $('#message2').val();
            if ($name != '' && $email != '' && $subject != '' && $message != '') {
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    type: 'post',
                    url: '{{ route('vcard.mail') }}',
                    data: $('#contactForm2').serialize(),
                    success: function(res) {
                        if (res.status == 200) {
                            $('#writeTo').html('Sent');
                            alert('Message send successfully');
                            $('#name2').val('');
                            $('#email2').val('');
                            $('#subject2').val('');
                            $('#message2').val('');
                        }
                    }
                });
            } else {
                alert('Please fill all the details.');
            }
        }
    </script>
@endsection
