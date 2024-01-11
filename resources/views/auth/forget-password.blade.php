@extends('layouts.auth')
@section('content')
<style>
   #email{
   width: 96%;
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
         <form method="POST" id="set_password_form" action="{{ route('forget.password.post')}}" autocomplete="nofill">
            @csrf
            <div class="input-group mb-3">
               <input id="email" type="text" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required placeholder="Enter your Email Address" autofocus aria-hidden="true" autocomplete="off">
               <div class="input-group-append">
                  <span id="basic-addon2" class=""> <a href="javascript::void(0);" onclick="validateSetPassword();">Go</a></span>
               </div>
               @error('email')
               <span class="invalid-feedback" role="alert">
               <strong>{{ $message }}</strong>
               </span>
               @enderror
            </div>
            <p style="font-size: 16px;">Heartiest congratulations for being <br>
               in the league of the extraordinary <br>
               for your loyalty, innovation and <br>
               sincere dedication.
            </p>
         </form>
      </div>
   </div>
</section>

@endsection
