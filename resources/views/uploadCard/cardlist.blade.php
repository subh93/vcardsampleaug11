@extends('layouts.master')
@section('content')

<div class="bg-white px-3 py-1" style="display: flex; justify-content:space-between; align-items:center">
    <div>
        <h4 class=" text-bold my-0 mr-2" style="color: #0A58CA;">{{ __('Upload Card') }}</h4>
        <li class="brdcmb text-muted mr-2 brdcrum"><a href="{{ route('backend.dashboard') }}">{{ __('Dashboard') }}</a>
        </li>>>
        <li class="mr-2 brdcrum brdcmb"><a href="{{ route('profile-group.index') }}">Profiles</a></li>>>
        <li class="brdcmb text-muted brdcrum">{{ __('Upload Card') }}</li>
    </div>
    @if(!empty($group_id))
    <a href="{{ route('upload-card',$group_id) }}"><span class="btn btn-success">Upload Card</span></a>
    @endif
</div>


<section class="content mt-3">
    <div class="card ">
        @if ($message = Session::get('success'))
        <div class="alert alert-success">
            <p class="my-0">{{ $message }}</p>
        </div>
        @endif
        @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Whoops!</strong> There were some problems with your input.<br><br>
            <ul>
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif
        <div class="card-body">
           
            <div class="row">

                @foreach ($cards as $key => $card)
                <div class="col-12 col-sm-6 col-md-4 d-flex mt-2">
                    <div class="card bg-light" style="width: 100%;">
                        <div class="card-header">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <h6 class="my-0"><b>Name : </b>{{ $card->name }}</h6>
                                    <h6 class="my-0 mt-1"><b>Company : </b>{{ $card->company_name }}</h6>
                                </div>
                                <div>

                                    <h6 class="my-0"><b>Phone:</b>
                                        @php
                                        $phoneNumber = explode(",", $card->phone);
                                        @endphp
                                        @if(!empty($phoneNumber))
                                        @foreach ($phoneNumber as $key => $phone)
                                        @if($key<=1) <span class="badge badge-primary">{{$phone}}</span>
                                            @endif
                                            @endforeach
                                            @endif
                                    </h6>
                                    <h6 class="my-0 mt-1"><b>Email:</b>
                                        <span class="badge badge-primary">{{ $card->email }}</span>
                                    </h6>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <p class=""><b>Address : </b> {{ $card->address }}</p>
                                    <p class=""><b>Meeting Note : </b> {{ $card->meeting_note }}</p>
                                    <p class=""><b>Next Meeting : </b> {{ $card->meeting_datetime }}</p>
                                    <p class=""><b>Profile Name : </b> {{ $profileName->profile_name }}</p>
                                </div>
                                <div>
                                    <img src="{{ $media_base_url.$card->card }}" class="img-fluid img-thumbnail mt-1" width="180">
                                </div>

                            </div>
                        </div>
                        <div class="card-footer">
                            <div class="row justify-content-between align-items-center">
                                <div class="row">
                                    <a style="margin-right: 10px" href="{{ route('card-show', $card->id) }}" title="{{ __('View') }}"><button class="btn btn-sm btn-primary"><i class="fas fa-eye"></i></button></a>
                                    <a style="margin-right: 10px" href="{{ route('card-edit', $card->id) }}" title="{{ __('Edit') }}"><button class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></button></a>

                                    <form action="{{ route('card-delete', $card->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button onclick="return confirm('Are you sure to delete company?')" type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach

            </div>
        </div>
    </div>
</section>


@endsection