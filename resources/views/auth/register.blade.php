@php
$name = DB::table('countries')->select('name')->get();

@endphp

</html>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>
    <link rel="stylesheet" href="{{asset('assets/css/all.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/bootstrap.min.css')}}">

    <link rel="stylesheet" href="{{asset('assets/sass/style.css')}}">
    <!-- <link rel="stylesheet" href="./assets/sass/vendor.css"> -->


    <link href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css" rel="stylesheet">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css">
    <!-- <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css"> -->
    <!-- <link rel="stylesheet" href="{{ URL::asset('assets/dist/adminlte.min.css') }}"> -->
    <link rel="stylesheet" href="{{ URL::asset('plugins/iCheck/square/blue.css') }}">
    <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">


</head>

<body style="overflow: visible;">

    <div id="preloader" style="display: none;">
        <div data-loader="circle-side" style="display: none;"></div>
    </div><!-- /Preload -->

    <div id="loader_form">
        <div data-loader="circle-side-2"></div>
    </div><!-- /loader_form -->

    <header>
        <div class="container-fluid">
            <div class="row">
                <div class="col-3">
                    <div id="logo_home">
                        <a href="https://locowiz.com/"><img src="https://locowiz.com/img/logo/locowiz-logo-white.png" alt="" width="" height=""></a>
                    </div>
                </div>
                <div class="col-9">
                    <div id="social" class="m-0">
                        <ul>
                            <li><a href="https://www.facebook.com/LocoWizGlobal/"><i class="fa-brands fa-facebook"></i></a></li>
                            <li><a href="https://twitter.com/LocoWizGlobal"><i class="fa-brands fa-twitter"></i></a>
                            </li>
                            <li><a href="#0"><i class="fa-brands fa-instagram"></i></a></li>
                            <li><a href="https://www.linkedin.com/company/locowiz/?originalSubdomain=in"><i class="fa-brands fa-linkedin"></i></a></li>
                        </ul>
                    </div>
                    <!-- /social -->
                </div>
            </div>
        </div>
        <!-- container -->
    </header>
    <!-- End Header -->

    <main>
        <div id="form_container">
            @if($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif
            <div class="row">
                <div class="col-lg-5">
                    <div id="left_form">
                        <figure><img src="https://www.ansonika.com/mavia/img/registration_bg.svg" alt=""></figure>
                        <h2>Registration</h2>
                        <p class="text-justify">The strategic goal of maximize online visibility, drive organic traffic, and establish a continuous online presence for sustained digital success</p>
                        <a href="#0" id="more_info" data-bs-toggle="modal" data-bs-target="#more-info"></a>
                    </div>
                </div>
                <div class="col-lg-7">

                    <div id="wizard_container" class="wizard" novalidate="novalidate">
                        <!-- <div id="top-wizard">
							<div id="progressbar" class="ui-progressbar ui-widget ui-widget-content ui-corner-all" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0"><div class="ui-progressbar-value ui-widget-header ui-corner-left" style="display: none; width: 0%;"></div></div>
						</div> -->
                        <!-- /top-wizard -->
                        <form method="POST" action="{{ route('register') }}">
                            @csrf
                            <input id="website" name="website" type="text" value="">
                            <!-- Leave for security protection, read docs for details -->
                            <div id="middle-wizard" class="wizard-branch wizard-wrapper">

                                <div class="step wizard-step current" style="">
                                    <h3 class="main_question wizard-header"><strong>1/2</strong>Please fill with your
                                        details</h3>

                                    <div class="form-group row">

                                        <div class="col-md-12">
                                            <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" placeholder=" Name" required autocomplete="name" autofocus>

                                            @error('name')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <!-- /row -->

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" placeholder="Your Email" required autocomplete="email">

                                                @error('email')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <input type="tel" name="phone_number" class="form-control required @error('phone_number') is-invalid @enderror" placeholder="Your Mobile Number" value="{{ old('phone_number') }}" autocomplete="phone_number">
                                                @error('phone_number')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <!-- /row -->

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" placeholder="Password" required autocomplete="new-password">

                                                @error('password')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" placeholder="Confirm Password" required autocomplete="new-password">

                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group terms d-flex">
                                        <div class="checkbox_radio_container">
                                            <input type="checkbox" id="question_3_opt_1" name="question_3[]" class="required" value="Google and Search Engines" onchange="getVals(this, 'question_3');">
                                            <label class="checkbox" for="question_3_opt_1"></label>

                                        </div>
                                        <label>Please accept <a href="#" data-bs-toggle="modal" data-bs-target="#terms-txt">terms and conditions</a> </label>
                                    </div>
                                    <!-- /row -->
                                </div>
                                <!-- /step-->
                                <div class="submit step wizard-step" style="display: none;">
                                    <h3 class="main_question"><strong>2/2</strong>Please fill with additional info</h3>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <input type="text" name="address" class="form-control required @error('address') is-invalid @enderror" placeholder="Address" value="{{ old('address') }}">

                                                @error('address')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <!-- /col-sm-12 -->
                                    </div>
                                    <!-- /row -->
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <div class="styled-select">
                                                    <select name="country" class="form-control required" id="countryName">
                                                        <option value="" selected="">Select your country</option>
                                                        @foreach ($name as $names)
                                                        <option value="{{ $names->name }}" {{ old('country') == $names->name ? 'selected' : '' }}>
                                                            {{ $names->name }}
                                                        </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group required">
                                                <select class="form-control " id="stateName" name="state" style="width: 100%;">
                                                    <option value="">{{ __('Select State Name') }}</option>
                                                </select>
                                            </div>
                                        </div>

                                    </div>
                                    <!-- /row -->

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <input type="text" name="city" class="form-control required @error('city') is-invalid @enderror" placeholder="City" value="{{ old('city') }}">
                                                @error('city')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <input type="text" name="zip_code" class="form-control required @error('password') is-invalid @enderror" placeholder="Zip code" value="{{ old('zip_code') }}">
                                                @error('zip_code')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <!-- /row -->
                                   
                                </div>

                                <!-- /bottom-wizard -->
                                <div id="" style="display: flex; justify-content:space-between; align-items:center">
                                    <div class="col-lg-2">
                                        <a href="{{route('login')}}" class="btn btn-success">Login</a>
                                    </div>
                                    <div class="col-lg-10">
                                        <div style="text-align: right;">
                                            <button type="button" name="backward" class="backward" disabled="disabled"><i class="fa-solid fa-chevron-left"></i>Back
                                            </button>
                                            <button type="button" name="forward" class="forward"> Next <i class="fa-solid fa-chevron-right"></i></button>
                                            <button type="submit" name="process" class="submit" disabled="disabled">Submit</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- <div class="form-group row mb-0">
                                <div class="col-md-6 offset-md-4">
                                    <button type="submit" class="btn btn-primary">
                                        {{ __('Register') }}
                                    </button>
                                    <a href="{{route('login')}}" class="btn btn-success">Login</a>
                                </div>
                            </div> -->
                        </form>
                    </div>
                    <!-- /Wizard container -->
                </div>
            </div><!-- /Row -->
        </div><!-- /Form_container -->
    </main>

    <footer id="home" class="clearfix">
        <p>© 2024 LocoWiz</p>
        <ul>

            <li><a href="#0" class="animated_link">Terms and conditions</a></li>
            <li><a href="#0" class="animated_link">Contacts</a></li>
        </ul>
    </footer>
    <!-- end footer-->

    <div class="cd-overlay-nav">
        <span class="" style="transform: scaleX(0) scaleY(0); height: 2016.13px; width: 2016.13px; top: -1008.07px; left: -1008.07px;"></span>
    </div>
    <!-- cd-overlay-nav -->

    <div class="cd-overlay-content">
        <span class="" style="transform: scaleX(0) scaleY(0); height: 2016.13px; width: 2016.13px; top: -1008.07px; left: -1008.07px;"></span>
    </div>
    <!-- cd-overlay-content -->

    <!-- SCRIPTS -->
    <!-- Jquery-->
    <script src="{{asset('assets/js/jquery-3.6.0.min.js')}}"></script>



    <!-- Wizard script -->
    <script src="{{asset('assets/js/survey_func.js')}}"></script>
    <!-- Common script -->
    <script src="{{asset('assets/js/common_scripts.min.js')}}"></script>
    <!-- Wizard script -->
    <script src="{{asset('assets/js/registration_wizard_func.js')}}"></script>
    <!-- Menu script -->
    <script src="{{asset('assets/js/velocity.min.js')}}"></script>
    <script src="{{asset('assets/js/main.js')}}"></script>
    <!-- Theme script -->
    <script src="{{asset('assets/js/function.js')}}"></script>



    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const submitButton = document.querySelector('button[name="process"]');
            const successBox = document.querySelector('.box');
            const wizardSteps = document.querySelectorAll('.step');

            const backwardButton = document.querySelector('button[name="backward"]');
            const forwardButton = document.querySelector('button[name="forward"]');

            submitButton.addEventListener('click', function() {
                // Show the success box
                successBox.style.display = 'block';

                // Hide all wizard steps including the success step
                wizardSteps.forEach(function(step) {
                    step.style.display = 'none';
                });



                // Disable forward and backward buttons
                backwardButton.disabled = true;
                forwardButton.disabled = true;
                submitButton.disabled = true;

                // Automatically hide the success box after 5 seconds
                setTimeout(function() {
                    successBox.style.display = 'none';

                    location.reload();
                }, 9000);
            });
        });
    </script>
    <script src="{{ URL::asset('plugins/jquery/jquery.min.js') }}"></script>
    <script src="{{ URL::asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ URL::asset('plugins/iCheck/icheck.min.js') }}"></script>
    <script>
        $(function() {
            $('input').iCheck({
                checkboxClass: 'icheckbox_square-blue',
                radioClass: 'iradio_square-blue',
                increaseArea: '20%' // optional
            })
        })
    </script>
    <script>
        $("#success-alert").fadeTo(1700, 450).slideUp(400, function() {
            $("#success-alert").slideUp(500);
        });
    </script>
    <script>
        $(function() {
            $('input').iCheck({
                checkboxClass: 'icheckbox_square-blue',
                radioClass: 'iradio_square-blue',
                increaseArea: '20%' // optional
            })
        })
    </script>
    <script>
        $("#success-alert").fadeTo(1700, 450).slideUp(400, function() {
            $("#success-alert").slideUp(500);
        });
    </script>
    <script>
        $(document).ready(function() {
            var oldStateName = "{{ old('state') }}";

            $('#countryName').change(function() {
                var countryName = $(this).val();

                if (countryName !== '') {

                    $.ajax({
                        type: 'GET',
                        url: "{{ route('states') }}",
                        data: {
                            countryName: countryName
                        },
                        success: function(response) {
                            const stateNames = response.stateNames;
                            const stateSelect = $('#stateName');
                            stateSelect.empty();
                            $("#stateName").html('<option value="">Select State Name</option>');
                            $.each(stateNames, function(index, state) {
                                stateSelect.append($('<option>', {
                                    value: state,
                                    text: state
                                }));
                            });
                            if (oldStateName) {
                                stateSelect.val(oldStateName);
                                $('#stateName').trigger('change');
                            }
                        }
                    });

                }

            });
        });
    </script>

</body>

</html>