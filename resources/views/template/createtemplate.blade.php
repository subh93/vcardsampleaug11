<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Visiting Card</title>
    <link rel="stylesheet" href="{{asset('assets/temp/css/all.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/temp/css/bootstrap.min.css')}}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/5.0.0/normalize.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.css">
    <link rel="stylesheet" href="{{asset('assets/temp/sass/style.css')}}">
    <!-- <link rel="stylesheet" href="./assets/sass/vendor.css"> -->


    <link href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css" rel="stylesheet">


</head>

<body>

    <section class="profile-card">
        <div class="">
            <div class="main">
                <div class="profile-header d-flex justify-content-between">
                    <div class="brand-name">
                        @if ($visibility->tittle_visibility == 1)
                        <h1>{{ ucwords($home->profile_tittle ?? '') }}</h1>
                        @endif
                    </div>
                    <div class="icon">
                        @if (!empty($visibility))
                        @if ($visibility->social_visibility == 1)
                        <div class="icon">
                            @if (!empty($home->facebook))
                            <span><a href="{{ $home->facebook ?? '' }}"><i style="color: white;" class="fab fa-facebook-f"></i></a></span>
                            @endif
                            @if (!empty($home->instagram))
                            <span><a href="{{ $home->instagram ?? '' }}"><i style="color: white;" class="fab fa-instagram"></i></a></span>
                            @endif
                            @if (!empty($home->twitter))
                            <span><a href="{{ $home->twitter ?? '' }}"><i style="color: white;" class="fab fa-twitter"></i></a></span>
                            @endif
                        </div>
                        @endif
                        @endif
                        <span><a href="whatsapp://send?text={{ urldecode(url()->current()) }}"><i style="color: white;" class="fa-solid fa-share-nodes"></i></a></span>
                    </div>
                </div>
                <div class="profile-content">
                    <div class="bg-img">
                        @if (!empty($visibility) && $visibility->logo_visibility == 1 && !empty($home))
                        <img src="{{$media_base_url . $home->banner ?? ''}}" alt="" class="">
                        @endif
                    </div>
                    <div class="profile-image">
                        <div class="profile-imgholder">
                            <img src="{{$media_base_url.$user_2->image??""}}" alt="">
                            <h5>{{ucwords($user_2->name) ??''}}</h5>
                            @if (!empty($visibility) && $visibility->desigination_visibility == 1)
                            @if(!empty($desigination->desigination))
                            <p>( {{ucwords($desigination->desigination) ??''}} )</p>
                            @endif
                            @endif
                        </div>

                        <div class="profile-footer">
                            <div class="footer-icon d-flex justify-content-between">
                                <!-- <div class="footer-social">
                                    <span><i class="fa-brands fa-facebook"></i></span>
                                    <span><i class="fa-brands fa-instagram"></i></span>
                                    <span><i class="fa-brands fa-linkedin-in"></i></span>
                                </div>
                                <div class="footer-info">
                                    <span><i class="fa-solid fa-heart"></i> 40</span>
                                    <span><i class="fa-solid fa-eye"></i> 100</span>
                                </div> -->
                            </div>
                        </div>
                    </div>
                </div>

                <div class="accordion-data">
                    <div class="wrapper">
                        @foreach ($menus as $menu)
                        @if ( !empty($about) && $about->visibility == 1 && !empty($menu) && $menu->menu_slug == 'about')
                        <label class="item" for="radioYour Account">
                            <div class="title">About {{ ucwords($user_2->name) ?? '' }}</div>
                            <div class="content">
                                <p class="text-align-center">{!! $about->about !!}</p>
                            </div>
                        </label>
                        @endif
                        @endforeach
                      
                        @if(!empty($brand))
                    
                        <label class="item" for="radioPayment  Pricing">
                            <div class="title">Services</div>
                            <div class="content" >
                            @if(!empty($categories))
                            @foreach ($categories as $key => $category)
                                <div class="blog-item text-center">
                                @foreach ($category['services'] as $service)
                                    <div class="blog-item-wrapper">
                                        <!-- blog item thumbnail -->
                                        <div class="blog-item-thumb">
                                            <a href="https://{{$host}}/services/treatment-service/{{$service['service_slug']}}" class="d-flex justify-content-center">
                                                <img id="" src="{{ isset($service['image']) && $service['image'] !== '' ? $media_base_url . $service['image'] : $media_base_url.'chandan-pvt/img/company/1705041384.png' }}" class="img-fluid img-thumbnail mt-1" style="width:188px;height:166px; border: 5px solid #dee2e6; padding:0px; margin-bottom: 10px;">
                                            </a>
                                        </div>
                                        <!-- /blog item thumbnail -->
                                        <!-- Blog item - infos -->

                                        <div class="blog-item-infos">
                                            <!-- blog-item-title -->
                                            <div class="blog-item-title-wrapper">
                                                <p class="blog-item-title title-border"><a href="https://{{$host}}/services/treatment-service/{{$service['service_slug']}}" class="loadPost" style="font-weight: bold;font-size: large;">{{ $service['service_name'] ?? ''  }}</a>
                                                </p>
                                            </div>
                                            <!-- /blog-item-title -->
                                            <!-- blog item - description -->
                                            <div class="blog-item-description">
                                                <p style="font-size: large;">
                                                    {{ ucwords($service['service_description']) ?? ''}}
                                                </p>
                                            </div>
                                            <!-- /blog-item-description -->
                                        </div>
                                        <!-- /blog item - infos -->
                                    </div>
                                    
                                @endforeach
                                </div>
                                @endforeach
                                @else
                                <div class=" alert-danger">
                                    {{$errorMessage}}
                                </div>
                                @endif
                            </div>
                        </label>
                        @else
                        
                        @foreach ($menus as $menu)
                        @if (!empty($services) && count($services) > 0 && !empty($menu) && $menu->module == 'Service')
                        <label class="item" for="radioPayment  Pricing">
                            <div class="title">Services</div>
                            <div class="content" >
                            @foreach ($services as $service)
                            @if ($service->visibility == 1)
                                <div class="blog-item text-center">
                              
                                    <div class="blog-item-wrapper">
                                        <!-- blog item thumbnail -->
                                        <div class="blog-item-thumb">
                                            <a href="#!" class="d-flex justify-content-center">
                                            <img id="" src="{{ $media_base_url . $service->icon ?? '' }}" class="img-fluid img-thumbnail    mt-1" style="width:188px;height:166px; border: 5px solid #dee2e6; padding:0px; margin-bottom: 10px;">
                                            </a>
                                        </div>
                                        <!-- /blog item thumbnail -->
                                        <!-- Blog item - infos -->

                                        <div class="blog-item-infos">
                                            <!-- blog-item-title -->
                                            <div class="blog-item-title-wrapper">
                                                <p class="blog-item-title title-border"><a href="#" class="loadPost" style="font-weight: bold;font-size: large;">{{ ucwords($service->tittle)  ?? '' }}</a>
                                                </p>
                                            </div>
                                            <!-- /blog-item-title -->
                                            <!-- blog item - description -->
                                            <div class="blog-item-description">
                                                <p style="font-size: large;">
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
                        </label>
                        @endif
                        @endforeach

                        @endif

                        @foreach ($menus as $menu)
                        @if (!empty($imgs) && count($imgs) > 0 && $menu->menu_slug == 'gallery')
                        <label class="item" for="radioPayment  Pricing">
                            <div class="title">Gallery</div>
                            <div class="content slider-content">
                                <div class="slider">
                                    @foreach ($imgs as $img)
                                    @if ($img->visibility == 1)
                                    <div class="slider-item">
                                        <a href="#!" class="d-flex  justify-content-center">
                                            <img class="clickable-img" src="{{ $media_base_url . $img->gallery ?? '' }}" class="img-fluid img-thumbnail">
                                        </a>
    
                                        <div class="blog-item-infos">
    
                                            <div class="blog-item-title-wrapper">
                                                <p class="blog-item-title title-border"><a href="#!" class="loadPost">{{ ucwords($img->name) ?? '' }}</a>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                    @endforeach
                                </div>
                            </div>
                            <div style="display: none;">
                                <div id="popup-slider" class="slider-popup">
                                    @foreach ($imgs as $img)
                                    @if ($img->visibility == 1)
                                    <!-- Images for the popup slider -->
                                    <img src="{{ $media_base_url . $img->gallery ?? '' }}" class="img-fluid img-thumbnail">
                                    <!-- Add more images here -->
                                    @endif
                                    @endforeach
                                </div>
                            </div>
                        </label>
                        @endif
                        @endforeach
                        @foreach ($menus as $menu)
                        @if ( !empty($documents) && count($documents) > 0 && $menu->menu_slug == 'document')
                        <label class="item" for="radioReturns  Refunds">
                            <div class="title">Documents</div>
                            <div class="content">
                                @foreach ($documents as $document)
                                @if ($document->visibility == 1)
                                <div class="blog-item">
                                    <div class="blog-item-wrapper">
                                        <div style="display: flex;justify-content: center;">
                                            <iframe src="{{ $media_base_url . $document->document ?? '' }}" style="margin-top:10px;"></iframe>
                                        </div>
                                        <div class="blog-item-title-wrapper">
                                            <p class="blog-item-title title-border"><a href="#!" class="loadPost">{{ ucwords($document->name) ?? '' }}</a>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                @endif
                                @endforeach
                            </div>
                        </label>
                        @endif
                        @endforeach

                        @foreach ($menus as $menu)
                        @if (!empty($clients) && count($clients) > 0 && !empty($menu) && $menu->menu_slug == 'client')
                        <label class="item" for="radioReturns  Refunds">
                            <div class="title">Clients</div>
                            <div class="content">
                                @foreach ($clients as $client)
                                @if ($client->visibility == 1)
                                <div class="blog-item">
                                    <div class="blog-item-wrapper">
                                        <div class="blog-item-thumb">
                                            <a href="#!" class="d-flex justify-content-center">
                                                <img id="" src="{{ $media_base_url . $client->logo ?? '' }}" class="img-fluid img-thumbnail mt-1" style="width:150px;height:150px;">
                                            </a>
                                        </div>
                                        <div class="blog-item-infos">
                                            <div class="blog-item-title-wrapper">
                                                <p class="blog-item-title title-border"><a href="#!" class="loadPost">{{ ucwords($client->name) ?? '' }}</a>
                                                </p>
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
                        </label>
                        @endif
                        @endforeach
                        <label class="item" for="radioShipping  Pickup">
                            <div class="title">Write to {{ ucwords($user_2->name) ?? '' }}</div>
                            <div class="content">
                                <div class="wrapper">
                                    <div class="contact">
                                        <form id="contactForm2" action="{{ route('vcard.mail') }}" method="post">
                                            @csrf
                                            <input type='hidden' name="user" value="{{ $user_2->user_id ?? '' }}">
                                            <input type='hidden' name="profile" value="{{ $profile ?? '' }}">
                                            <p class="full">
                                                <label>Name</label>
                                                <input type="text" id="name2" name="name" placeholder="Enter Your Name" required>
                                            </p>

                                            <p class="full">
                                                <label>E-mail Address</label>
                                                <input type="email" name="email" id="email2" placeholder="Enter Your Email" required>
                                            </p>

                                            <p class="full">
                                                <label>Subject</label>
                                                <input type="text" name="subject" id="subject2" placeholder="Subject" required minlength="5" maxlength="200" />
                                            </p>

                                            <p class="full">
                                                <label>Message</label>
                                                <textarea name="message" id="message2" placeholder="Message*" rows="5"></textarea>
                                            </p>

                                            <p class="full">
                                                <button onclick="sendForm()" id="writeTo" class="btn btn-default form-send" type="button">Send</button>
                                            </p>

                                        </form>
                                        <!-- End #contact-form -->
                                    </div>
                                </div>
                            </div>
                        </label>
                        <label class="item" for="radioViewing  Changing Orders">
                            <div class="title">Contact Us</div>
                            <div class="content">
                                <ul class="contact-list">
                                    @if (!empty($comps))
                                    @foreach ($comps as $comp)
                                    <li><span><i class="far fa-building"></i></span><span><a href="#">{{ucwords($comp->name)}}</a></span></li>
                                    @endforeach
                                    @endif
                                    <li><span><i class="far fa-user"></i></span><span>{{ucwords($user_2->name) ??''}}</span></li>

                                    <li><span><i class="fas fa-mobile-alt"></i></span><span><a href="tel:{{$user_2->phone_number}}">{{$user_2->phone_number}}</a></span></li>
                                    <li><span><i class="far fa-envelope"></i></span><span><a href="mailto:Info.{{$user_2->email}}">{{$user_2->email}}</a></span>
                                    </li>
                                    <li>
                                        <span>
                                            <i class="fas fa-map-marker-alt"></i></span>
                                        <span>
                                            <a target="_blank" href="https://maps.google.com/?q={{$home->address ?? ''}}">{{ ucwords($home->address ?? '') }}</a>
                                        </span>

                                    </li>
                                    @if ($visibility->whatsapp_visibility == 1 && !empty($home->whatsapp))
                                    <li><span><i class="fa-brands fa-whatsapp"></i></span><span><a href="https://wa.me/{{ $home->whatsapp ?? '' }}">{{ $home->whatsapp ?? '' }}</a></span></li>
                                    @endif
                                    @if ($visibility->website_visibility == 1 && !empty($home->globe))
                                    <li><span><i class="fab fa-internet-explorer"></i></span><span><a href="{{ $home->globe ?? '' }}">{{$home->globe ?? ""}}</a></span>
                                    </li>
                                    @endif

                                </ul>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="footer-content d-flex justify-content-around">
                    @if (!empty($visibility))
                    @if ($visibility->phone_visibility == 1 && !empty($user_2->phone_number))
                    <div class="footer-item">
                        <a href="tel:{{ $user_2->phone_number ?? '' }}"><i class="fa-solid fa-phone"></i></a>
                        <p> <a href="tel:{{ $user_2->phone_number ?? '' }}">call</a></p>
                    </div>
                    @endif
                    @if ($visibility->whatsapp_visibility == 1 && !empty($home->whatsapp))
                    <div class="footer-item">
                        <a href="https://wa.me/{{ $home->whatsapp ?? '' }}"><i class="fa-brands fa-whatsapp"></i></a>
                        <p> <a href="https://wa.me/{{ $home->whatsapp ?? '' }}">Whatsapp</a></p>
                    </div>
                    @endif
                    <div class="footer-item">

                        <!-- <a href="#!"><i class="fa-solid fa-qrcode"></i></a>
                        <p>Qr</p> -->

                        <button type="button" class="btn qr-btn" data-bs-toggle="modal" data-bs-target="#myModal">
                            <a href="#!"><i class="fa-solid fa-qrcode"></i></a>
                            <p>Qr</p>
                        </button>

                        <!-- Modal -->
                        <div class="modal fade" id="myModal" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form id="myForm" action='#'>
                                        <div class="modal-header">
                                            <button type="reset" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        @if (!empty($visibility) && $visibility->qrcode_visibility == 1)
                                        <div class="modal-body">
                                            @php
                                            $profilegrp = App\Models\ProfileGroup::select('profile_slug')->where('user_id',$user_id)->where('id',$groupid)->first();
                                            $qr = $profilegrp->profile_slug. '_QRCode.png';
                                            $url = $media_base_url . 'digital/card/qr/' . $qr;
                                            $qrcode = App\Helpers\Common::isValidUrl($url);
                                            @endphp
                                            @if (!empty($qrcode == 200))
                                            <img src="{{ $url ?? '' }}" />
                                            @endif
                                        </div>
                                        @endif
                                    </form>
                                </div>
                            </div>
                        </div>

                    </div>
                    @if ($visibility->email_visibility == 1 && !empty($user_2->email))
                    <div class="footer-item">
                        <a href="mailto:{{ $user_2->email ?? '' }}"><i class="fa-solid fa-message"></i></a>
                        <p> <a href="mailto:{{ $user_2->email ?? '' }}">Mail</a></p>
                    </div>
                    @endif
                    @if ($visibility->website_visibility == 1 && !empty($home->globe))
                    <div class="footer-item">
                        <a href="{{ $home->globe ?? '' }}"><i class="fab fa-internet-explorer"></i></a>
                        <p> <a href="{{ $home->globe ?? '' }}">Visit our website</a></p>
                    </div>
                    @endif
                    @endif
                </div>
            </div>
        </div>

    </section>

    <script src="{{asset('assets/temp/js/jquery-3.6.0.min.js')}}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
    <script src="{{asset('assets/temp/js/bootstrap.bundle.min.js')}}"></script>
    <script src="{{asset('assets/temp/js/all.min.js')}}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.js"></script>

    <script>
        let allItem = document.querySelectorAll('.item');
        let accordion = Array.from(allItem);

        accordion.forEach((item) => {
            item.addEventListener('click', (event) => {
                const isInputOrButton = event.target.matches('input, textarea, button, .slick-prev, .slick-next');
                const isActive = item.classList.contains('active');

                if (!isInputOrButton) {
                    accordion.forEach((otherItem) => {
                        if (otherItem !== item && otherItem.classList.contains('active')) {
                            otherItem.classList.remove('active');
                        }
                    });

                    if (!isActive) {
                        item.classList.add('active');
                    } else {
                        item.classList.remove('active');
                    }
                }
            });

            let inputs = item.querySelectorAll('input, textarea, button, img');
            inputs.forEach((input) => {
                input.addEventListener('click', (e) => {
                    e.stopPropagation();
                });
            });

            let slickButtons = item.querySelectorAll('.slick-prev, .slick-next');
            slickButtons.forEach((button) => {
                button.addEventListener('click', (e) => {
                    e.stopPropagation();
                });
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            // Initialize the main slider
            $('.slider').slick({
                slidesToShow: 3,
                slidesToScroll: 1,
                autoplay: true,
                autoplaySpeed: 2000,
                prevArrow: '<button type="button" class="slick-prev"><i class="fas fa-chevron-left"></i></button>',
                nextArrow: '<button type="button" class="slick-next"><i class="fas fa-chevron-right"></i></button>'
            });

            // Function to open the popup slider
            function openPopup() {
                $.fancybox.open({
                    src: '#popup-slider',
                    type: 'inline',
                    opts: {
                        afterShow: function() {
                            // Initialize the popup slider after the popup is shown
                            $('#popup-slider').slick({
                                slidesToShow: 1,
                                slidesToScroll: 1,
                                arrows: false, // Hide default arrows (use custom controls)
                                autoplay: true, // Enable autoplay for the popup slider
                                autoplaySpeed: 2000,
                                pauseOnHover: true // Pause autoplay on hover
                                // Add any additional settings for the popup slider
                            });

                            // Add custom controls to the popup
                            $('.fancybox-content').append('<div class="popup-controls">' +
                                '<button class="prev-slide"><i class="fas fa-chevron-left"></i></button>' +
                                '<button class="next-slide"><i class="fas fa-chevron-right"></i></button>' +
                                '</div>');

                            // Handle previous button click
                            $('.prev-slide').click(function() {
                                $('#popup-slider').slick('slickPrev');
                            });

                            // Handle next button click
                            $('.next-slide').click(function() {
                                $('#popup-slider').slick('slickNext');
                            });
                        }
                    }
                });
            }

            // Open popup slider on clickable image click
            $('.clickable-img').on('click', function() {
                openPopup();
            });
        });
    </script>

    <script>
        function sendForm() {
            var csrfToken = $('meta[name="csrf-token"]').attr('content');
            $name = $('#name2').val();
            $email = $('#email2').val();
            $subject = $('#subject2').val();
            $message = $('#message2').val();
            if ($name != '' && $email != '' && $subject != '' && $message != '') {
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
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



    <script>
        const input = document.getElementById('myInput');
        const form = document.getElementById('myForm');
        const modal = document.getElementById('myModal');

        const bsModal = new bootstrap.Modal(document.getElementById('myModal'));
        // const bsModal = bootstrap.Modal.getInstance(document.getElementById('myModal'));

        input.addEventListener('change', () => {
            // modal.setAttribute('data-is-close-forbidden', 'true')
            modal.dataset.isCloseForbidden = true
        })

        form.addEventListener('submit', (e) => {
            e.preventDefault();
            // submit form
            delete modal.dataset.isCloseForbidden;
            // modal.removeAttribute('data-is-close-forbidden')


            // modal.removeAttribute('data-bs-backdrop')
            // modal.removeAttribute('data-bs-keyboard')
        })

        form.addEventListener('reset', (e) => {
            delete modal.dataset.isCloseForbidden;
            // modal.removeAttribute('data-is-close-forbidden')

            bsModal.hide();
        })

        const gsapModalTl = gsap.timeline({
            paused: true
        });
        gsapModalTl.to(modal, {
            scale: 1.02,
            ease: 'ease-out',
            duration: 0.3,
        }).to(modal, {
            scale: 1,
            ease: 'ease-out',
            duration: 0.3,
        });

        modal.addEventListener('hide.bs.modal', (e) => {
            // const isCloseForbidden = modal.getAttribute('data-is-close-forbidden')
            if (modal.dataset.isCloseForbidden) {
                e.preventDefault();
                // trigger GSAP based animation
                gsapModalTl.restart({})

                // try to reuse bootstrap static backdrop animation
                // modal.classList.add('modal-static')
                // const handleTransitionend = () => {
                //   modal.classList.remove('modal-static')
                //   modal.removeEventListener('transitionend', handleTransitionend)
                // }
                // modal.addEventListener('transitionend', handleTransitionend)

            }

        })
    </script>
</body>

</html>