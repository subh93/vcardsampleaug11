<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="{{ asset('favicon.png') }}" rel="icon">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'HCL Achivers League') }}</title>
    <!-- Google Web Fonts -->
    <link href='https://fonts.googleapis.com/css?family=Montserrat:400,700' rel='stylesheet' type='text/css'>
    <link href='https://fonts.googleapis.com/css?family=Roboto:400,100,300,500,700' rel='stylesheet' type='text/css'>
    <link rel="stylesheet" href="{{ asset('frontpage/css/bootstrap.min.css') }}">
    <!-- CSS Styles -->
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}?v=5" />
    <!-- CSS Theme -->
    {{-- <link rel="stylesheet" id="theme" href="{{ asset('css/themes/theme-yellow.css') }}" /> --}}
    <!--<link rel="stylesheet" href="{{ asset('frontpage/css/style.css') }}?v=2">-->
    <style>
        .error {
            color: red;
        }
    </style>
</head>

<body class="page-bg">

    <!-- Loader -->
    <div id="page-loader" class="bg-white">
        <svg class="loader" width="65px" height="65px" viewBox="0 0 66 66" xmlns="http://www.w3.org/2000/svg">
            <circle class="circle" fill="none" stroke-width="3" stroke-linecap="round" cx="33" cy="33"
                r="30"></circle>
        </svg>
    </div>
    <!-- Loader / End -->

    <header id="header" class="bg-white">
        <div id="nav-bar" class="container">
            <nav>
                <div class="f-left p-3 logo">
                    <a href="{{ url('/') }}">
                    <img src="{{ asset('img/logo.png') }}">
                </a>
                </div>
            </nav>
        </div>
    </header>

    <div id="" class="">
        @yield('content')
    </div>
    <div id="ajax-modal"></div>
    <!-- Ajax Loader -->
    <svg id="ajax-loader" class="loader" width="65px" height="65px" viewBox="0 0 66 66"
        xmlns="http://www.w3.org/2000/svg">
        <circle class="circle" fill="none" stroke-width="3" stroke-linecap="round" cx="33" cy="33"
            r="30"></circle>
    </svg>


    <script src="{{ asset('js/jquery-1.12.3.min.js') }}"></script>
    <script src="{{ asset('frontpage/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('plugins/jquery-validation/jquery.validate.min.js') }}"></script>
    <!-- JS Plugins -->
    <script src="{{ asset('js/plugins.js') }}"></script>

    <!-- JS Core -->
    <script src="{{ asset('js/core.js') }}"></script>
    <script>
        $(document).ready(function() {
            $('#home_login_form').validate({
                errorPlacement: function errorPlacement(error, element) {
                    if (element.attr("aria-hidden") == "true") {
                        element.parent().after(error);
                    } else {
                        error.insertAfter(element); // something else if it's not a checkbox
                    }
                },
                errorClass: 'font-12 text text-danger',
                errorElement: 'span',
                rules: {
                    email: {
                        required: true,
                        email: true
                    },
                    password: {
                        required: true,
                        maxlength: 50
                    },
                    sap_id: {
                        required: true,
                        maxlength: 50,
                        minlength: 3
                    }
                },
                messages: {
                    email: {
                        required: 'Please enter email',
                        email: 'Please enter valid email'
                    },
                    password: {
                        required: 'Please enter password',
                        maxlength: 'Maximum 50 characters allowed'
                    },
                    sap_id: {
                        required: 'Please enter SAP ID',
                        minlength: 'Please enter atleast 3 characters',
                        maxlength: 'Maximum 50 characters allowed'
                    }
                }
            });

            $('#set_password_form').validate({
                errorPlacement: function errorPlacement(error, element) {
                    if (element.attr("aria-hidden") == "true") {
                        element.parent().after(error);
                    } else {
                        error.insertAfter(element); // something else if it's not a checkbox
                    }
                },
                errorClass: 'font-12 text text-danger',
                errorElement: 'span',
                rules: {
                    new_password: {
                        required: true,
                        maxlength: 50,
                        minlength: 8
                    },
                    password_confirmation: {
                        required: true,
                        maxlength: 50,
                        minlength: 8,
                        equalTo: "#new_password"
                    }
                },
                messages: {
                    new_password: {
                        required: 'Please enter password',
                        minlength: 'Please enter atleast 8 characters',
                        maxlength: 'Maximum 50 characters allowed'
                    },
                    password_confirmation: {
                        required: 'Please enter confirm password',
                        minlength: 'Please enter atleast 8 characters',
                        equalTo: 'Confirm password is not same as password.',
                        maxlength: 'Maximum 50 characters allowed'
                    }
                }
            });
        });

        function validateLogin() {
            if ($('#home_login_form').valid() != true) {
                return false;
            } else {
                $('#home_login_form').submit();
            }
        }

        function validateSetPassword() {
            if ($('#set_password_form').valid() != true) {
                return false;
            } else {
                $('#set_password_form').submit();
            }
        }
    </script>
</body>

</html>
