@extends('layouts.auth')

@section('content')
<style>
    #sap_id{
        width: 96%;
        color: white !important;
        -webkit-box-shadow: 0 0 0 30px black inset !important;
    }
    #new_password{
        color: white !important;
        -webkit-box-shadow: 0 0 0 30px black inset !important;
    }
    #password-confirm{
        color: white !important;
        -webkit-box-shadow: 0 0 0 30px black inset !important;
    }
    #basic-addon2{
        margin-left: -27px;
        z-index: 99999;
        cursor: pointer;
    }
    /* Change the white to any color */
    input:-webkit-autofill,
    input:-webkit-autofill:hover, 
    input:-webkit-autofill:focus, 
    input:-webkit-autofill:active{
        -webkit-text-fill-color: #fff;
        -webkit-box-shadow: 0 0 0 30px black inset !important;
    }
</style>
@if (Session::get('sap_verified') == true)
<section class="bg-img login-sec">
    <div class="bg-circle-img">
        <div class="circle-text-area">
            <h2>Welcome Achievers</h2>
            @if ($message = Session::get('error'))
            <div class="m-2">
                <div class="alert alert-danger p-0 mb-0" id="alert1" style="font-size: 12px ">
                    {{$message}}
                </div>
            </div>
            @endif
            @if ($message = Session::get('success'))
            <div class="m-2">
                <div class="alert alert-success p-0 mb-0" id="alert1" style="font-size: 12px ">
                    {{$message}}
                </div>
            </div>
            @endif
            <div class="my-1">
                <div class="alert alert-success p-0 mb-0" id="alert1" style="font-size: 12px ">
                    {{'SAP ID is verified, Set your password.'}}
                </div>
            </div>
            <form method="POST" id="set_password_form" action="{{ route('password.set',$enc_id) }}" autocomplete="nofill">
                @csrf
                <div class=" mb-2">
                    <div class="input-group m-0 p-0">
                    <input id="new_password" type="password" placeholder="Enter Password" class="form-control @error('new_password') is-invalid @enderror" name="new_password" required autocomplete="new-password" aria-hidden='true'>
                    @error('new_password')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                    </div>
                </div>
                <div class="mb-4">
                    <div class="input-group m-0 p-0">
                    <input id="password-confirm" type="password" placeholder="Confirm Password" class="form-control" name="password_confirmation" required autocomplete="new-password" aria-hidden='true'>
                    @error('password_confirmation')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                    </div>
                </div>
                <a href="javascript::void(0);" onclick="validateSetPassword();">Set Password</a>
            </form>
        </div>
    </div>
</section>
@else
<form method="POST" id="home_login_form" action="{{ route('verify.sapid.post',$enc_id) }}" autocomplete="nofill">
@csrf
<section class="bg-img welcome-sec">
    <div class="bg-circle-img">
        <div class="circle-text-area">
            <h2>Welcome <br> Achievers</h2>
            @if ($message = Session::get('error'))
            <div class="m-2">
                <div class="alert alert-danger p-0 mb-0" id="alert1" style="font-size: 12px ">
                    {{$message}}
                </div>
            </div>
            @endif
            @if ($message = Session::get('success'))
            <div class="m-2">
                <div class="alert alert-success p-0 mb-0" id="alert1" style="font-size: 12px ">
                    {{$message}}
                </div>
            </div>
            @endif

            <div class="input-group mb-3">
                <input id="sap_id" type="text" minlength="3" maxlength="20" class="form-control @error('sap_id') is-invalid @enderror" name="sap_id" value="{{ old('sap_id') }}" required placeholder="Enter your SAP ID" autofocus aria-hidden="true" autocomplete="off">
                <div class="input-group-append">
                    <span class="input-group-text" id="basic-addon2" onclick="validateLogin();">GO</span>
                </div>
                @error('sap_id')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
                @enderror
            </div>
            <p style="font-size: 16px;">Heartiest congratulations for being <br>
                in the league of the extraordinary <br>
                for your loyalty, innovation and <br>
                sincere dedication.</p>
        </div>
    </div>
</section>
</form>
@endif
<!--<section class="para-sec py-3">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <p>HCL Achievers' League is an annual reward and recognition event hosted for the elite group of HCLites who are not only vital to the rise of HCL but instrumental in the realization of a futuristic vision. Their presence alone is a promise of success in times of great uncertainty. The HCL Achievers' League is a Galaxy of stars which have been identified under °Infinity for EO to E3 employees, Hall of Fame, Diversity, HCL Foundation, Long Service awardees for 30 Years, Ultimate ldeapreneurship, Red-ladder, Sparks S HCL Passion Clubs. </p>
            </div>
        </div>
    </div>
</section>        -->
<script type="text/javascript">
    var login_route = "{{ route('login') }}";
</script>
@endsection
