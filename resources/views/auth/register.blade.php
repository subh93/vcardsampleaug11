<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>My Card</title>
    <link rel="stylesheet" href="{{asset('assets/css/all.min.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/css/bootstrap.min.css')}}" />

    <link rel="stylesheet" href="{{asset('assets/sass/style.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/sass/vendor.css')}}" />

    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet" />

    <link href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css" rel="stylesheet" />

    <link href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/css/intlTelInput.css" rel="stylesheet" />
</head>

<body style="overflow: visible">
    <div id="preloader" style="display: none">
        <div data-loader="circle-side" style="display: none"></div>
    </div>
    <!-- /Preload -->

    <div id="loader_form">
        <div data-loader="circle-side-2"></div>
    </div>
    <!-- /loader_form -->

    <header>
        <div class="container-fluid">
            <div class="row">
                <div class="col-3">
                    <div id="logo_home">
                        <a href="https://locowiz.com/"><img src="https://locowiz.com/img/logo/locowiz-logo-white.png" alt="" width="" height="" /></a>
                    </div>
                </div>
                <div class="col-9">
                    <div id="social">
                        <ul>
                            <li>
                                <a href="https://www.facebook.com/LocoWizGlobal/"><i class="fa-brands fa-facebook"></i></a>
                            </li>
                            <li>
                                <a href="https://twitter.com/LocoWizGlobal"><i class="fa-brands fa-twitter"></i></a>
                            </li>
                            <li>
                                <a href="#0"><i class="fa-brands fa-instagram"></i></a>
                            </li>
                            <li>
                                <a href="https://www.linkedin.com/company/locowiz/?originalSubdomain=in"><i class="fa-brands fa-linkedin"></i></a>
                            </li>
                        </ul>
                    </div>
                    <!-- /social -->
                    <!-- <nav>
              <ul class="cd-primary-nav">
                <li><a href="#!" class="animated_link">Register Version</a></li>
                <li>
                  <a href="#!" class="animated_link">Reservation Version</a>
                </li>
                <li>
                  <a href="#!" class="animated_link">Questionare Version</a>
                </li>
                <li><a href="#!" class="animated_link">Review Version</a></li>
                <li><a href="#!" class="animated_link">About Us</a></li>
                <li><a href="#!" class="animated_link">Contact Us</a></li>
              </ul>
            </nav> -->
                </div>
            </div>
        </div>
        <!-- container -->
    </header>
    <!-- End Header -->

    <main>
        <div id="form_container">
            <div class="row">
                <div class="col-lg-5">
                    <div id="left_form">
                        <figure>
                            <img src="https://www.ansonika.com/mavia/img/registration_bg.svg" alt="" />
                        </figure>
                        <h2>Registration</h2>
                        <p class="text-justify">
                            The strategic goal of maximize online visibility, drive organic
                            traffic, and establish a continuous online presence for
                            sustained digital success
                        </p>
                        <a href="#0" id="more_info" data-bs-toggle="modal" data-bs-target="#more-info"><i class="fa-solid fa-circle-exclamation"></i></a>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div id="wizard_container" class="wizard" novalidate="novalidate">
                        <!-- <div id="top-wizard">
							<div id="progressbar" class="ui-progressbar ui-widget ui-widget-content ui-corner-all" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0"><div class="ui-progressbar-value ui-widget-header ui-corner-left" style="display: none; width: 0%;"></div></div>
						</div> -->
                        <!-- /top-wizard -->


                        <form name="example-1" id="wrapped" method="" action="" class="wizard-form">

                            <input id="website" name="website" type="text" value="#email" />
                            <!-- Leave for security protection, read docs for details -->
                            <div id="middle-wizard" class="wizard-branch wizard-wrapper">
                                <!-- registration form start -->

                                <div id="email_form" class="step wizard-step current" style="display: none">
                                    <h3 class="main_question wizard-header text-center fw-bold mt-2">
                                        Sign up for LocoWiz
                                    </h3>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <input type="text" name="fname" class="form-control required" placeholder="First name" id="first-name" required />
                                                <small id="fname"></small>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <input type="text" name="lname" class="form-control required" placeholder="Last name" id="last-name" required />
                                                <small id="lname"></small>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- /row -->

                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="" id="emailCheckbox" />
                                                    <label class="form-check-label" for="emailCheckbox">Register as phone number</label>
                                                </div>

                                                <input id="eml" type="email" name="email" class="form-control required email-input mt-3 phn-flag" placeholder="Enter Your Email" required />
                                                <small id="emlinput"></small>
                                                <input id="phn" type="tel" name="telephone" class="form-control phn-input mt-3" placeholder="Your Telephone" required />
                                                <small id="phninput"></small>
                                                <div id="responseMessage" class="alert" style="color: red;"></div>
                                            </div>
                                        </div>
                                        <!-- /row -->
                                    </div>
                                    <!-- registration form end -->
                                    <div id="bottom-wizard">
                                        <button type="button" class="forward_btn" id="forwardButton">
                                            Send OTP
                                        </button>
                                    </div>

                        </form>
                    </div>
                    
                    <!-- OTP form start-->
                    <div class="container ms-5 mt-4" id="otp-form">
                        <div class="position-relative">
                            <div class="card p-2 text-center">
                                <h6>
                                    Please enter the one time password <br />
                                    to verify your account
                                </h6>
                                <div>
                                    <span id="otpmsg" style="color: red;"></span>
                                    <!-- <small>*******9897</small> -->
                                </div>
                                <div id="otp" class="inputs d-flex flex-row justify-content-center mt-2">
                                    <input class="m-2 text-center form-control rounded input" type="text" id="first" maxlength="1" />
                                    <input class="m-2 text-center form-control rounded input" type="text" id="second" maxlength="1" />
                                    <input class="m-2 text-center form-control rounded input" type="text" id="third" maxlength="1" />
                                    <input class="m-2 text-center form-control rounded input" type="text" id="fourth" maxlength="1" />
                                    <input class="m-2 text-center form-control rounded input" type="text" id="fifth" maxlength="1" />
                                    <input class="m-2 text-center form-control rounded input" type="text" id="sixth" maxlength="1" />
                                </div>
                                <div id="otpMessage" class="alert" style="color: red;"></div>
                                <div class="mt-1">
                                    <button class="px-4 validate text-white" id="validate">
                                        Validate
                                    </button>
                                </div>
                            </div>
                            <div class="card-2">
                                <!-- <div class="content d-flex justify-content-center align-items-center">
                                    <span>Didn't get the code</span>
                                    <a href="" class="text-decoration-none ms-3">Resend</a>
                                </div> -->
                            </div>
                        </div>
                    </div>
                    <!-- OTP form end -->

                    <div class="container" id="success" style="display: none">
                        <h4 class="text-center fs-1">Thank You!!</h4>
                    </div>
                </div>
                <!-- /middle-wizard -->
                <!-- <div id="bottom-wizard">
                  <button type="submit" class="forward_btn" id="forwardButton">
                    Send OTP 
                  </button>
                </div> -->

                <!-- /bottom-wizard -->
                <!-- </form> -->
                <div id="bottom-wizard" style="margin-right: 118px;">
                <a href="{{route('login')}}">
                    <button type="button" class="forward_btn" id="forwardButton">
                        Login
                    </button>
                </a>
                </div>
            </div>
            <!-- /Wizard container -->
        </div>
        </div>
        <!-- /Row -->
        </div>
        <!-- /Form_container -->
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
        <span class="" style="
          transform: scaleX(0) scaleY(0);
          height: 2016.13px;
          width: 2016.13px;
          top: -1008.07px;
          left: -1008.07px;
        "></span>
    </div>
    <!-- cd-overlay-nav -->

    <div class="cd-overlay-content">
        <span class="" style="
          transform: scaleX(0) scaleY(0);
          height: 2016.13px;
          width: 2016.13px;
          top: -1008.07px;
          left: -1008.07px;
        "></span>
    </div>
    <!-- cd-overlay-content -->

    <!-- <a href="#0" class="cd-nav-trigger">Menu<span class="cd-icon"></span></a> -->

    <!-- Modal terms -->
    <div class="modal fade" id="terms-txt" tabindex="-1" role="dialog" aria-labelledby="termsLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="termsLabel">Terms and conditions</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>
                        Lorem ipsum dolor sit amet, in porro albucius qui, in
                        <strong>nec quod novum accumsan</strong>, mei ludus tamquam
                        dolores id. No sit debitis meliore postulant, per ex prompta
                        alterum sanctus, pro ne quod dicunt sensibus.
                    </p>
                    <p>
                        Lorem ipsum dolor sit amet, in porro albucius qui, in nec quod
                        novum accumsan, mei ludus tamquam dolores id. No sit debitis
                        meliore postulant, per ex prompta alterum sanctus, pro ne quod
                        dicunt sensibus. Lorem ipsum dolor sit amet,
                        <strong>in porro albucius qui</strong>, in nec quod novum
                        accumsan, mei ludus tamquam dolores id. No sit debitis meliore
                        postulant, per ex prompta alterum sanctus, pro ne quod dicunt
                        sensibus.
                    </p>
                    <p>
                        Lorem ipsum dolor sit amet, in porro albucius qui, in nec quod
                        novum accumsan, mei ludus tamquam dolores id. No sit debitis
                        meliore postulant, per ex prompta alterum sanctus, pro ne quod
                        dicunt sensibus.
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn_1" data-bs-dismiss="modal">
                        Close
                    </button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <!-- /.modal -->

    <!-- Modal info -->
    <div class="modal fade" id="more-info" tabindex="-1" role="dialog" aria-labelledby="more-infoLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="more-infoLabel">
                        Frequently asked questions
                    </h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>
                        Lorem ipsum dolor sit amet, in porro albucius qui, in
                        <strong>nec quod novum accumsan</strong>, mei ludus tamquam
                        dolores id. No sit debitis meliore postulant, per ex prompta
                        alterum sanctus, pro ne quod dicunt sensibus.
                    </p>
                    <p>
                        Lorem ipsum dolor sit amet, in porro albucius qui, in nec quod
                        novum accumsan, mei ludus tamquam dolores id. No sit debitis
                        meliore postulant, per ex prompta alterum sanctus, pro ne quod
                        dicunt sensibus. Lorem ipsum dolor sit amet,
                        <strong>in porro albucius qui</strong>, in nec quod novum
                        accumsan, mei ludus tamquam dolores id. No sit debitis meliore
                        postulant, per ex prompta alterum sanctus, pro ne quod dicunt
                        sensibus.
                    </p>
                    <p>
                        Lorem ipsum dolor sit amet, in porro albucius qui, in nec quod
                        novum accumsan, mei ludus tamquam dolores id. No sit debitis
                        meliore postulant, per ex prompta alterum sanctus, pro ne quod
                        dicunt sensibus.
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn_1" data-bs-dismiss="modal">
                        Close
                    </button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <!-- /.modal -->

    <!-- SCRIPTS -->
    <!-- Jquery-->
    <script src="{{asset('assets/js/jquery-3.6.0.min.js')}}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/intlTelInput-jquery.min.js"></script>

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

    <!-- otp script -->
    <!-- <script src="assets/js/main2.js"></script> -->
    <script>
        $('#forwardButton').on('click', function() {
            var firstName = $('#first-name').val();
            var lastName = $('#last-name').val();
            var email = $('#eml').val();
            var phone = $('#phn').val();
            var phnInput = $("#phn");
            var selectedCountryData = phnInput.intlTelInput("getSelectedCountryData");
            var ccode = selectedCountryData.dialCode;

            $.ajax({
                url: "{{ route('sendotp') }}",
                type: 'get',
                data: {
                    firstName: firstName,
                    lastName: lastName,
                    email: email,
                    phone: phone,
                    ccode: ccode,
                },
                success: function(response) {

                    var type = response.type;
                    var msg = response.msg;
                    var data = response.data;
                    var code = response.code;
                    var emailForm = document.getElementById("email_form");
                    var otpForm = document.getElementById("otp-form");
                    
                    if (type === 'success') {
                        emailForm.style.display = "none";
                        otpForm.style.display = "block";
                        $('#otpmsg').text(msg);
                        
                    } else {
                        $('#responseMessage').text(msg);
                        $('#responseMessage').show();
                    }

                }
            });
        });

        $('#validate').on('click', function() {

            var firstName = $('#first-name').val();
            var lastName = $('#last-name').val();
            var name = firstName + ' ' + lastName;
            var email = $('#eml').val();
            var phone = $('#phn').val();
            var phnInput = $("#phn");
            var selectedCountryData = phnInput.intlTelInput("getSelectedCountryData");
            var ccode = selectedCountryData.dialCode;
            var otp = '';

            otp += $('#first').val();
            otp += $('#second').val();
            otp += $('#third').val();
            otp += $('#fourth').val();
            otp += $('#fifth').val();
            otp += $('#sixth').val();

            $.ajax({
                url: "{{ route('verifyotp') }}",
                type: 'get',
                data: {
                    name:name,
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
                       window.location.reload();
                    } else {
                        
                        $('#otpmsg').text(msg);
                    }

                    // var otpForm = document.getElementById("otp-form");
                    // const successForm = document.getElementById("success");
                    // if (res === null || res === '') {
                    //     alert("register successfully");


                    // } else {

                    //     $('#otpMessage').text(res);
                    //     $('#otpMessage').show();
                    //     successForm.style.display = "none";
                    // }

                }
            });
        });

        const emailCheckbox = document.getElementById("emailCheckbox");
        const phoneNum = document.getElementById("phn");
        const email = document.getElementById("eml");
        const forwardButton = document.getElementById("forwardButton");
        const otpForm = document.getElementById("otp-form");
        const emailForm = document.getElementById("email_form");
        const verifyButton = document.getElementById("verifyButton");
        const successForm = document.getElementById("success");
        const validate = document.getElementById("validate");
        forwardButton.disabled = false;
        emailCheckbox.addEventListener("click", (e) => {
            if (emailCheckbox.checked) {
                email.style.display = "none";
                phoneNum.style.display = "block";

                $("#phn").intlTelInput({
                    initialCountry: "in",
                    separateDialCode: true,
                    // utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/11.0.4/js/utils.js"
                });
                email.value = '';
            } else {
                phoneNum.style.display = "none";
                email.style.display = "block";
                $("#phn").intlTelInput("destroy");
                emailCheckbox.style.display = "disabled";
            }
        });

        function validateEmailForm() {
            // Add your validation logic here
            // For example, check if the required fields are not empty
            const firstName = document.getElementById("first-name").value.trim();
            const lastName = document.getElementById("last-name").value.trim();
            const email = document.getElementById("eml").value.trim();
            const phoneNum = document.getElementById("phn").value.trim();
            const emailCheckbox = document.getElementById("emailCheckbox");

            if (!firstName || !lastName) {
                // If any required field is empty, show an alert or handle it accordingly
                alert("Please fill out all required fields in the signup form.");
                return false;
            } else if (emailCheckbox.checked && !phoneNum) {
                // If checkbox is checked, validate phone number
                alert("Please fill out the phone number field in the signup form.");
                return false;
            } else if (!email && !emailCheckbox.checked) {
                // If checkbox is not checked, validate email
                alert("Please fill out the email field in the signup form.");
                return false;
            }

            return true;
        }

        function handleForward() {
            if (validateEmailForm()) {
                //   emailForm.style.display = "none";
                //   otpForm.style.display = "block";
                //   forwardButton.style.display = "none";
                //   validate.style.display = "block";
                // You may want to add additional logic or validation here
                // Optionally, scroll to the OTP form
                otpForm.scrollIntoView({
                    behavior: "smooth"
                });
            }
        }

        forwardButton.addEventListener("click", (e) => {
            e.preventDefault(); // Prevent the default behavior of the link
            handleForward();
        });

        validate.addEventListener("click", () => {
            // Your verification logic here
            const isVerificationSuccessful = true; // Replace this with your actual verification logic

            if (isVerificationSuccessful) {
                otpForm.style.display = "block";
                successForm.style.display = "none";
            }
        });

        const inputs = document.getElementById("otp");
        inputs.addEventListener("input", function(e) {
            const target = e.target;
            const val = target.value;

            if (isNaN(val)) {
                target.value = "";
                return;
            }

            if (val != "") {
                const next = target.nextElementSibling;
                if (next) {
                    next.focus();
                }
            }
        });

        inputs.addEventListener("keyup", function(e) {
            const target = e.target;
            const key = e.key.toLowerCase();

            if (key == "backspace" || key == "delete") {
                target.value = "";
                const prev = target.previousElementSibling;
                if (prev) {
                    prev.focus();
                }
                return;
            }
        });
    </script>

</body>

</html>