<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Editor</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <link rel="stylesheet" href="{{ asset('assets/dist/adminlte.min.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/iCheck/square/blue.css') }}">
    <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">
</head>

<body class="hold-transition login-page">
    <div class="login-box">
        <div class="login-logo">
            <a href=""><b></b>Login</a>
        </div>
        <div class="card">
            <div class="card-body login-card-body">
                <p class="login-box-msg">Sign in to Your Dashboard</p>

                <form action="{{ route('login') }}" method="post">
                    @csrf
                    <div id="success-alert">
                        @if (Session::has('message'))
                        <p class="alert {{ Session::get('alert-class', 'alert-warning') }}">
                            {{ Session::get('message') }}
                        </p>
                        @endif
                    </div>
                    <div class="form-group has-feedback">
                        <span class="fa fa-envelope form-control-feedback"> Email Id</span>
                        <input id="email" type="email" class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}" name="email" value="{{ old('email') }}" required autofocus>
                        @if ($errors->has('email'))
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $errors->first('email') }}</strong>
                        </span>
                        @endif
                    </div>
                    <div class="form-group has-feedback">
                        <span class="fa fa-lock form-control-feedback"> Password</span>
                        <input id="password" type="password" class="form-control{{ $errors->has('password') ? ' is-invalid' : '' }}" name="password" required>

                        @if ($errors->has('password'))
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $errors->first('password') }}</strong>
                        </span>
                        @endif
                    </div>

                    @if(env('GOOGLE_RECAPTCHA_KEY'))
                    <div class="form-group row">
                        <div class="col-md-12 offset-md-12">
                            <div class="g-recaptcha" data-sitekey="{{ env('GOOGLE_RECAPTCHA_KEY') }}">
                            </div>
                            <span id="recapcha-error1" class="font-12 text text-danger" style=""></span>
                            @error("g-recaptcha-response")
                            <span class="invalid-feedback d-block" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>
                    </div>
                    @endif
                    <!-- <div class="form-group has-feedback">
                       <a href="{{ route('login-with-otp') }}"> <span class=""> Login with OTP</span></a>
                    </div> -->
                    <div class="row justify-content-between">
                        <div class="col-4">
                            <button type="submit" onclick="validateLogin(this);" class="btn btn-primary btn-block btn-flat">Sign In</button>
                        </div>
                        <!-- <div class="col-4">
                            <a href="{{route('register')}}">
                            <button type="button" class="btn btn-primary btn-block btn-flat">Register</button>
                            </a>
                        </div> -->

                    </div>
                    <!-- <div class="col-md-8 offset-md-4">
                    @if (Route::has('password.request'))
                    <a class="btn btn-link" href="{{ route('password.request') }}">
                                {{ __('Forgot Your Password?') }}
                                </a>
                    @endif
                    </div> -->
                    <!-- <div class="col-md-8 offset-md-7">
                        <a href="{{ url('forgot-password') }}">Forgot password</a>
                    </div> -->
                </form>
            </div>
        </div>
        <script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>
        <script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
        <script src="{{ asset('plugins/iCheck/icheck.min.js') }}"></script>
        <script src="https://www.google.com/recaptcha/api.js" async defer></script>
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
            function validateLogin(curr) {
                var rcres = grecaptcha.getResponse();
                if ($(curr).closest('form').valid() != true) {
                    return false;
                } else if (rcres.length) {
                    $('#recapcha-error1').css('display', 'none');
                    $('#recapcha-error1').text('');
                    $(curr).closest('form').submit();
                } else {
                    $('#recapcha-error1').css('display', 'block');
                    $('#recapcha-error1').text('Please check recaptcha');
                    return false;
                }
            }
        </script>
        <script type="text/javascript">
            var login_route = '{{ route("login") }}';
        </script>
</body>

</html>