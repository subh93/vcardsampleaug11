@extends('layouts.master')

@section('content')

<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-9">
                <h1>{{__('Create Password')}}</h1>
            </div>
            <div class="col-sm-3">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('backend.dashboard')}}">{{__('Home')}}</a></li>
                    <li class="breadcrumb-item active">{{__('Create Password')}}</li>
                </ol>
            </div>
        </div>
    </div>
</section>

<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-3">
            </div>

            <div class="col-md-6">
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">{{__('Create Password')}}</h3>
                    </div>

                    <form action="{{ route('createpassword') }}" method="POST">
                        @csrf
                        <div class="card-body">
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

                            @if ($message = Session::get('success'))
                            <div class="alert alert-success">
                                <strong>Success!</strong> {{ $message }}
                            </div>
                            @endif

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group ">
                                        <label for="password">{{__('Create Password')}}</label>
                                        <input id="new_password" type="password" class="form-control" name="password" autocomplete="current-password" placeholder="Enter  password">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group ">
                                        <label for="new_confirm_password">{{__('Confirm Password')}}</label>
                                        <input id="new_confirm_password" type="password" class="form-control" name="confirm_password" autocomplete="current-password" placeholder="Enter confirm password" />
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary">{{__('Create Password')}}</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-md-3">
            </div>
        </div>
    </div>
</section>
@endsection