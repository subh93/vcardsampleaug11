<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Editor</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <link rel="stylesheet" href="{{ URL::asset('assets/dist/adminlte.min.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('plugins/iCheck/square/blue.css') }}">
    <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/css/intlTelInput.css" rel="stylesheet" />
</head>

<body class="hold-transition login-page">
    <div class="login-box">
        <div class="login-logo">
            <a href=""><b></b>Login </a>
        </div>
        <div class="card">
            <div class="card-body login-card-body">
                <p class="login-box-msg">Sign in to Your Dashboard</p>

                <form action="" method="">

                    <div class=" text-danger" id="successmsg">
                    </div>
                    <div class="form-group has-feedback" style="margin-top: 5px;" id="eml">
                        <span class="form-control-feedback" style="-webkit-text-stroke-width: thin;"> Enter Email</span>
                        <input id="email" type="text" class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}" name="email" value="{{ old('email') }}" style="margin-top: 10px;" required autofocus>
                    </div>
                    <div class="form-group has-feedback" style="margin-top: 5px; display:none" id="mob">
                        <span class="form-control-feedback" style="-webkit-text-stroke-width: thin;"> Enter Mobile Number</span>
                        <input id="phn" type="tel" name="telephone" class="form-control phn-input mt-2" placeholder="Your Telephone" required />
                    </div>
                    <div id="emlError" class="text-danger"></div>
                    <div id="phnError" class="text-danger"></div>
                    <div id="errormsg" class="text-danger">
                    </div>
                    <div id="otpbox" style="display: none;">
                        <div class="form-group has-feedback">
                            <span class=" form-control-feedback" style="-webkit-text-stroke-width: thin;"> Otp</span>
                            <input id="otp" type="text" class="form-control" style="margin-top: 10px;">
                        </div>
                        <div id="errorotpmsg" class="text-danger">
                        </div>
                        <div class="row justify-content-between">
                            <div class="col-4">
                                <button type="button" id="verifyotp" class="btn btn-primary btn-block btn-flat" style="margin-top: 4px;">Login</button>
                            </div>
                        </div>
                    </div>
                    <div class="row justify-content-between">
                        <div class="col-4">
                            <button type="button" id="sendotp" class="btn btn-primary btn-block btn-flat mt-2">sumbit</button>
                        </div>
                    </div>
                </form>
                <div class="mt-2"><a href="#" id="phone">Login with Phone number</a></div>
                <div class="mt-2"><a href="#" id="emllog" style="display: none;">Login with email</a></div>

            </div>
        </div>
        <script src="{{ URL::asset('plugins/jquery/jquery.min.js') }}"></script>
        <script src="{{asset('assets/js/jquery-3.6.0.min.js')}}"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/intlTelInput-jquery.min.js"></script>
        <script src="{{ URL::asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
        <script src="{{ URL::asset('plugins/iCheck/icheck.min.js') }}"></script>
        <script src="https://www.google.com/recaptcha/api.js" async defer></script>
        <script>
            $('#sendotp').on('click', function() {
                var email = $('#email').val();
                var phone = $('#phn').val();
                var phnInput = $("#phn");
                var selectedCountryData = phnInput.intlTelInput("getSelectedCountryData");
                var ccode = selectedCountryData.dialCode;
               
                $('#successmsg').text('');
                $('#errormsg').text('');
                $('#emlError').text('');
                $('#phnError').text('');
                if (!$('#eml').is(':hidden')) { // Email login
                    if (!email) {
                        $('#emlError').text('Please enter an email address.');
                        return;
                    }
                } else { // Phone login
                    if (!phone) {
                        $('#phnError').text('Please enter a phone number.');
                        return;
                    }
                }

                $.ajax({
                    url: "{{ route('send-login-otp') }}",
                    type: 'get',
                    data: {
                        email: email,
                        phone: phone,
                        ccode: ccode,
                    },
                    success: function(response) {

                        var type = response.type;
                        var msg = response.msg;
                        var data = response.data;
                        var code = response.code;

                        if (type === 'success') {

                            $('#successmsg').text(msg);
                            $('#otpbox').css('display', 'block');
                            $('#sendotp').css('display', 'none');

                        } else {
                            $('#errormsg').text(msg);
                        }

                    }
                });
            });

            $('#verifyotp').on('click', function() {
                var email = $('#email').val();
                var phone = $('#phn').val();
                var phnInput = $("#phn");
                var selectedCountryData = phnInput.intlTelInput("getSelectedCountryData");
                var ccode = selectedCountryData.dialCode;

                var otp = $('#otp').val();
                $('#successmsg').text('');
                $('#errormsg').text('');
                $.ajax({
                    url: "{{ route('verify-login-otp') }}",
                    type: 'get',
                    data: {
                        email: email,
                        phone: phone,
                        ccode: ccode,
                        otp: otp,
                    },
                    success: function(response) {

                        var type = response.type;
                        var msg = response.msg;
                        var data = response.data;
                        var code = response.code;

                        if (type === 'success') {
                            alert(msg)
                            window.location.reload();

                        } else {
                            $('#errorotpmsg').text(msg);
                        }

                    }
                });
            });

            $('#phone').on('click', function() {
                $('#eml').css('display', 'none');
                $('#mob').css('display', 'block');
                $('#phone').css('display', 'none');
                $('#emllog').css('display', 'block');
                $("#phn").intlTelInput({
                    initialCountry: "in",
                    separateDialCode: true,
                    // utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/11.0.4/js/utils.js"
                });
                $('#email').removeAttr('required');

                $('#email').val('');
                $('#emlError').text('');
            });
            $('#emllog').on('click', function() {
                $('#eml').css('display', 'block');
                $('#mob').css('display', 'none');
                $('#phone').css('display', 'block');
                $('#emllog').css('display', 'none');
              
                $('#phone').removeAttr('required');

                // Clear any existing error messages for email
                $('#phn').val('');
                $('#phnError').text('');
            });
        </script>

</body>

</html>