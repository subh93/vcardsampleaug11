@extends('layouts.master')
@section('content')

<div class="bg-white px-3 py-1" style="display: flex; justify-content:space-between; align-items:center">
    <div>
        <h4 class=" text-bold my-0 mr-2" style="color: #0A58CA;">{{ __('Upload Card') }}</h4>
        <li class="brdcmb text-muted mr-2 brdcrum"><a href="{{ route('backend.dashboard') }}">{{ __('Dashboard') }}</a>
        </li>>>
        <li class="brdcmb text-muted brdcrum">{{ __('Show Card') }}</li>
    </div>
</div>

<section class="content mt-3">
    <div class="container-fluid">

        <div class="col-lg-12">

            <form action="" id="add-form" method="POST">
                @csrf
                <div class="col-md-6 mb-4 col-lg-12 mt-3">
                    <div class="card">
                        <h5 class="card-header bg-light">
                            <div style="display: flex; justify-content:space-between; align-items:center">
                                <div>
                                    Card Details
                                </div>
                                <div>
                                    <a href="{{route('card-list',['id'=>$card->group_id])}}"><i style="color:black;" class="fa fa-times" aria-hidden="true"></i></a>
                                </div>
                            </div>
                        </h5>
                        <div class="card-body">
                            <div class="row">
                            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-8">
                            <div class="form-group col-lg-8">
                                    <label for="exampleInputName"style="width: 170px;text-align: right; margin-right: 25px;">{{__('Person Name:')}}</label>
                                    <span>{{$card->name}}</span>
                                </div>
                                <div class="form-group col-lg-8">
                                    <label for="exampleInputContact"style="width: 170px;text-align: right; margin-right: 25px;">{{__('Company Name:')}}</label>
                                    <span>{{ $card->name }}</span>
                                </div>
                                <div class="form-group col-lg-8">
                                    <label for="exampleInputName"style="width: 170px;text-align: right; margin-right: 25px;">{{__('Company_Url:')}}</label>
                                    <span>{{ $card->company_url }}</span>
                                </div>
                                <div class="form-group col-lg-8">
                                    <label for="exampleInputName"style="width: 170px;text-align: right; margin-right: 25px;">{{__('Email:')}}</label>
                                    <span>{{$card->email}}</span>
                                </div>
                                <div class="form-group col-lg-8">
                                    <label for="exampleInputName"style="width: 170px;text-align: right; margin-right: 25px;">{{__(' phone:')}}</label>
                                    <span>{{$card->phone}}</span>
                                </div>
                                <div class="form-group col-lg-8">
                                    <label for="exampleInputName"style="width: 170px;text-align: right; margin-right: 25px;">{{__(' meeting Type:')}}</label>
                                    <span>{{$card->meeting_type}}</span>
                                </div>
                                <div class="form-group col-lg-8">
                                    <label for="exampleInputName"style="width: 170px;text-align: right; margin-right: 25px;">{{__(' Next Meeting:')}}</label>
                                    <span>{{$card->meeting_datetime}}</span>
                                </div>
                                <div class="form-group col-lg-8">
                                    <label for="exampleInputName"style="width: 170px;text-align: right; margin-right: 25px;">{{__(' Meeting Url:')}}</label>
                                    <span>{{$card->meeting_url}}</span>
                                </div>
                                <div class="form-group col-lg-8">
                                    <label for="exampleInputName"style="width: 170px;text-align: right; margin-right: 25px;">{{__(' Virtual Meet Name:')}}</label>
                                    <span>{{$card->meeting_name}}</span>
                                </div>
                                <div class="form-group col-lg-8">
                                    <label for="exampleInputName"style="width: 170px;text-align: right; margin-right: 25px;">{{__(' Meeting Venue:')}}</label>
                                    <span>{{$card->meeting_venue}}</span>
                                </div>
                                <div class="form-group col-lg-8">
                                    <label for="exampleInputName"style="width: 170px;text-align: right; margin-right: 25px;">{{__('Address: ')}}</label>
                                    <span>{{$card->address}}</span>
                                </div>
                                <div class="form-group col-lg-12">
                                    <label for="exampleInputName"style="width: 170px;text-align: right; margin-right: 25px;">{{__('Meeting Note: ')}}</label>
                                    <span>{{$card->meeting_note}}</span>
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-4">
                            <div class="form-group col-lg-12">
                                    <label for="exampleInputName"style="width: 200px;text-align: right; margin-right: 25px;">{{__('Card: ')}}</label>
                                    <img src="{{ $media_base_url.$card->card }}" class="img-fluid img-thumbnail mt-1" width="">
                                </div>
                            </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

        </div>
    </div>
</section>

@endsection