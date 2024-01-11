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
                        <form method="POST" id="home_login_form" action="{{route('forget.email.post')}}" autocomplete="off">
                            @csrf
                            <div class="mb-2">
                                <div class="input-group m-0 p-0">
                                    <input id="sap_id" type="" class="form-control @error('sap_id') is-invalid @enderror" name="sap_id" value="{{ old('sap_id') }}" required placeholder="Enter Your Sap Id" autofocus aria-hidden="true" autocomplete="off">
                                @error('sap_id')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                                </div>
                            </div>
                            <div class="mb-4">
                                <div class="input-group m-0 p-0">
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" placeholder="Enter Your Email" required aria-hidden="true" autocomplete="off">
                                @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                                </div>
                            </div>
                            <a href="javascript::void(0)" onclick="validateLogin();">Submit</a>

                        </form>

                    </div>
            </div>
</section>
<!--<section class="para-sec py-3">
        <div class="container">
                <div class="row">
                        <div class="col-12">
                                <p>HCL Achievers' League is an annual reward and recognition event hosted for the elite group of HCLites who are not only vital to the rise of HCL but instrumental in the realization of a futuristic vision. Their presence alone is a promise of success in times of great uncertainty. The HCL Achievers' League is a Galaxy of stars which have been identified under °Infinity for EO to E3 employees, Hall of Fame, Diversity, HCL Foundation, Long Service awardees for 30 Years, Ultimate ldeapreneurship, Red-ladder, Sparks S HCL Passion Clubs. </p>
                        </div>
                </div>
        </div>
</section>-->
<script type="text/javascript">
    var login_route = '{{ route('login') }}';
</script>
@endsection
