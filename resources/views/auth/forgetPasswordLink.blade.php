@extends('layouts.auth')
@section('content')
<style>
    #email{
        color: white !important;
        -webkit-box-shadow: 0 0 0 30px black inset !important;
    }
    #password{
        color: white !important;
        -webkit-box-shadow: 0 0 0 30px black inset !important;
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
<section class="bg-img login-sec">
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
                        <form method="POST" id="set_password_form" action="{{ route('reset.password.post')}}" autocomplete="nofill">
                            @csrf
                             <input type="hidden" name="token" value="{{ $token }}">
                            <div class="mb-2">
                                <div class="input-group m-0 p-0">
                                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}">
                                @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                                </div>
                            </div>
                             <div class="mb-2">
                                <div class="input-group m-0 p-0">
                                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" value="{{ old('password') }}">
                                @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                                </div>
                            </div>
                             <div class="mb-2">
                                <div class="input-group m-0 p-0">
                                    <input id="password-confirm" type="password" class="form-control @error('password-confirm') is-invalid @enderror" name="password-confirm" value="{{ old('password-confirm') }}">
                                @error('password-confirm')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                                </div>
                            </div>
                            <div class="mb-4">
                            </div>
                         <a href="javascript::void(0);" onclick="validateSetPassword();">Submit</a>
                        </form>
                </div>
        </div>
</section>
@endsection
