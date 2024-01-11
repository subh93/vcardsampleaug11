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
                                <form action="{{ route('profile.gupdate') }}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
                                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 mb-1">
                                            <label for=""><strong>Image:</strong></label>
                                            <input type="file" name="gallery" class="form-control p-1" placeholder="Add image" accept="image/*" required>
                                        </div>

                                        <div class="col-xs-12 col-sm-12 col-md-6 col-lg-3 mt-3" id="img_preview" style="display:none">
                                            <img id="image" src="{{ $media_base_url }}" class="img-fluid img-thumbnail" style="width: 100%,height:100%">
                                        </div>

                                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 mb-1 mt-2">
                                            <label for=""><strong>Name:</strong></label>
                                            <input type="text" name="name" class="form-control " id="img_name" placeholder="Add Tittle" required>
                                            <input type="hidden" name="hidden" id="image_id" class="form-control ">
                                        </div>

                                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 text-right mt-2">
                                            <button class="btn bg-blue">Submit</button>
                                        </div>
                                    </div>
                                </form>
                                <hr>
                                <div class="row">
                                    <div class="col-12">Total: {{ count($gallery) }}</div>
                                    @foreach ($gallery as $img)
                                    <div class="col-xs-12 col-sm-12 col-md-6 col-lg-3 mt-3">
                                        <div class="card">
                                            <div class="card-body p-0">
                                                <div class="text-center">
                                                    <img src="{{ $media_base_url . $img->gallery ??"" }}" style="width:100% !important; height:200px">
                                                    <p>{{ $img->name ??"" }}</p>
                                                </div>
                                            </div>
                                            <div class="card-footer row">
                                                <a onclick="myfunction('{{ $img->id }}','{{ $img->name }}','{{ $img->gallery }}')" type="button" class="btn btn-warning btn-sm mr-2"><i class="fa fa-edit"></i></a>
                                                <form action="{{ route('profile.gdelete', $img->id) }}" method="POST">
                                                    @csrf
                                                    <button onclick="return confirm('Are you sure to delete image ?')" type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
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
    function myfunction(id, name, img) {
        var value = id;
        var name = name;
        var url = 'https://locowiz.s3.ap-south-1.amazonaws.com/locomedia/';
        var img = url + img;
        $('#image_id').val(value);
        $('#img_name').val(name);
        $('#image').attr('src', img);
        $('#img_preview').css('display', 'block');
    }
</script>
@endsection