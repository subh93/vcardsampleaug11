@extends('layouts.master')

@section('content')
<div class="bg-white px-3 py-1" style="display: flex; justify-content:space-between; align-items:center">
    <div>
        <h4 class=" text-bold my-0 mr-2" style="color: #0A58CA;">{{ __('My Profile') }}</h4>
        <li class="brdcmb text-muted mr-2 brdcrum"><a href="{{ route('backend.dashboard') }}">{{ __('Dashboard') }}</a>
        </li>>>
        <li class="brdcmb text-muted brdcrum">{{ __('My Profile') }}</li>
    </div>
    <div class="col-lg-2">

        <div style="float:right;">

            <select name="group" id="group" class="nav-link" style="border: 0px white;">
                @php
                $groups = App\Helpers\Common::profile();
                @endphp

                @foreach ($groups as $key => $value)
                <option value="{{ $key }}" {{((int)$key == (int)session('group_id'))?'selected':""}}>{{ $value }}</option>
                @endforeach
            </select>

        </div>
    </div>
</div>

<section class="content mt-3">
    <div class="card">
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
                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-3">
                    <div class="card">
                        <div class="card-body text-center">
                            @include('profile.profile_left_sidebar')
                        </div>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6">
                    <div class="card">
                        <div class="card-header">
                            @include('profile.header')
                        </div>
                        <div class="card-body">
                            <div class="genral">
                                @if(empty($servicess))
                               <form action="{{ route('profile.supdate') }}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 mb-2">
                                                <label for=""><strong>Logo:</strong></label>
                                                <input type="file" name="logo" class="form-control " placeholder="Add image" style="padding: 3px;" accept="image/*" required>
                                                <img id="image" src="" class="img-fluid img-thumbnail mt-1" width="150" style="display: none">
                                            </div>
                                            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 mb-2">
                                                <label for=""><strong>Tittle:</strong></label>
                                                <input type="text" id="img_name" name="tittle" class="form-control mt-1" placeholder="Add Tittle" style="padding: 3px;" value="{{ old('tittle') }}" required>
                                            </div>
                                            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 mb-1">
                                                <label for=""><strong>Description:</strong></label>
                                                <textarea class="form-control" id="desc" name="description" placeholder="Description" required>{{old('description')}}</textarea>
                                            </div>
                                            <input type="hidden" name="hidden" id="image_id" class="form-control " value="" style="padding: 3px;">
                                        </div>
                                    </div>
                                    <div class="text-right mt-3">
                                        <button class="btn bg-blue">Submit</button>
                                    </div>
                                </form> 
                                <hr>
                               
                               
                               <div class="row">
                                    @if (!empty($services) && count($services) > 0)
                                    <div class="col-12">Total: {{ count($services) }}</div>
                                    @foreach ($services as $service)
                                    <div class="col-xs-12 col-sm-12 col-md-6 col-lg-3 mt-3">
                                        <div class="card">
                                            <div class="card-body p-0">
                                                <div class="mb-3">
                                                    <img src="{{ $media_base_url . $service->icon }}" style="width:100% !important; height:200px">
                                                </div>
                                                <div class="text-center">
                                                    <h5>{{ $service->tittle }}</h5>
                                                    <p>{{ $service->description }}</p>
                                                </div>
                                            </div>
                                            <div class="card-footer">
                                                <a onclick="myfunction('{{ $service->id }}','{{ $service->tittle }}','{{ $service->icon }}','{{ $service->description }}')" class="btn btn-warning btn-sm"><i class="fa fa-edit"></i></a>
                                                <form action="{{ route('profile.sdelete', $service->id) }}" method="POST" style="display: inline-block">
                                                    @csrf
                                                    <button onclick="return confirm('Are you sure to delete service ?')" type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                    @endif
                                </div> 
                                @elseif(!empty($servicess))
                               <div class="row">
                                    @if (!empty($servicess) && count($servicess) > 0)
                                    <div class="col-12">Total: {{ count($servicess) }}</div>
                                    @foreach ($servicess as $service)
                                    <div class="col-xs-12 col-sm-12 col-md-6 col-lg-3 mt-3">
                                        <div class="card">
                                            <div class="card-body p-0">
                                                <div class="mb-3">
                                                    <img src="{{ $service['image'] }}" style="width:100% !important; height:200px">
                                                </div>
                                                <div class="text-center">
                                                    <h5>{{ $service['title'] }}</h5>
                                                    <p>{{ $service['desc'] }}</p>
                                                </div>
                                            </div>
                                           
                                        </div>
                                    </div>
                                    @endforeach
                                    @endif
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-3">
               
                    @include('profile.preview')
                </div>
            </div>
        </div>
    </div>
    </div>
</section>
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script>
    $('.template-radio').on('click', function() {

        var template = $(this).val();
        var id = {{request('id')}}
        $.ajax({
            url: "{{ route('updatetemp') }}",
            method: 'get',
            data: {
                id: id,
                template: template
            },
            success: function(response) {
               $('#temp').html(template);
               location.reload()
            },
        });

    });
    function myfunction(value, name, img, desc) {

        var id = value;
        var name = name;
        var url = 'https://locowiz.s3.ap-south-1.amazonaws.com/locomedia/';
        var img = url + img;
        var description = desc;
        $('#image_id').val(value);
        $('#img_name').val(name);
        $('#image').attr('src', img);
        $('#desc').text(description);
        $('#image').css('display', 'block');
    }
</script>

@endsection