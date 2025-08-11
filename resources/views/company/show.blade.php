@extends('layouts.master')
@section('content')
<div class="bg-white px-3 py-1" style="display: flex; justify-content:space-between; align-items:center">
    <div>
        <h4 class=" text-bold my-0 mr-2" style="color: #0A58CA;">{{ __('Show Company') }}</h4>
        <li class="brdcmb text-muted mr-2 brdcrum"><a href="{{ route('backend.dashboard') }}">{{ __('Dashboard') }}</a>
        </li>>>  <li class="brdcmb mr-2 brdcrum"><a href="{{ route('company.index') }}">Company</a></li>>>
        <li class="brdcmb text-muted brdcrum">{{ __('Show Company') }}</li>
    </div>
</div>

<section class="content mt-3">
    <div class="container-fluid">

        <div class="col-lg-12">
            <!-- <div class="card card-primary"> -->

            <form action="" id="add-form" method="POST">
                @csrf
                <div class="col-md-6 mb-4 col-lg-12 mt-3">
                    <div class="card">
                        <h3 class="card-header bg-light">
                            <div style="display: flex; justify-content:space-between; align-items:center">
                                <div>
                                Company Details
                                </div>
                                <div>
                                    <a href="{{route('company.index')}}"><i style="color:black;" class="fa fa-times" aria-hidden="true"></i></a>
                                </div>
                            </div>
                            
                          
                        </h3>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12 col-sm-12 col-md-6 col-lg-8">
                                    <div class="form-group col-lg-10">
                                        <label for="exampleInputContact" style="width: 170px;text-align: right; margin-right: 25px;">{{__('Company Name:')}}</label>
                                        <span>{{ $data->name }}</span>
                                    </div>
                                    <div class="form-group col-lg-10">
                                        <label for="exampleInputName" style="width: 170px;text-align: right; margin-right: 25px;">{{__('Slug:')}}</label>
                                        <span>{{ $data->slug }}</span>
                                    </div>
                                    <div class="form-group col-lg-10">
                                        <label for="exampleInputName"style="width: 170px;text-align: right; margin-right: 25px;">{{__('Contact Person:')}}</label>
                                        <span>{{$data->contact_person}}</span>
                                    </div>
                                    <div class="form-group col-lg-10">
                                        <label for="exampleInputName"style="width: 170px;text-align: right; margin-right: 25px;">{{__(' Location:')}}</label>
                                        <span>{{$data->location}}</span>
                                    </div>
                                    <div class="form-group col-lg-10">
                                        <label for="exampleInputName"style="width: 170px;text-align: right; margin-right: 25px;">{{__('Description: ')}}</label>
                                        <span>{{$data->description}}</span>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-12 col-md-6 col-lg-4">
                                    <div class="form-group col-lg-12">
                                        <label for="exampleInputName"style="width: 170px;text-align: right; margin-right: 25px;">{{__('Logo: ')}}</label>
                                        <img src="{{asset('storage/locomedia/' . $data->logo)}}" class="img-fluid img-thumbnail mt-1" width="150">
                                        <!-- <img src="{{ $media_base_url.$data->logo }}" class="img-fluid img-thumbnail mt-1" width="300"> -->
                                    </div>
                                </div>



                            </div>
                        </div>
                    </div>
                </div>
            </form>
            <!-- </div> -->
        </div>
    </div>
</section>

@endsection