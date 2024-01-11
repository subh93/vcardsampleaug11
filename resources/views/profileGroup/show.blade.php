@extends('layouts.master')
@section('content')
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Show Profile Group</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('profileGroup.index') }}">Profiles</a></li>
                    <li class="breadcrumb-item active">Show Profile Group</li>
                </ol>
            </div>
        </div>
    </div>
</section>

<section class="content">
    <div class="container-fluid">

        <div class="col-lg-12">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">{{__('Details')}}</h3>
                </div>
                <form action="" id="add-form" method="POST">
                    @csrf
                    <div class="col-md-6 mb-4 col-lg-12 mt-3">
                        <div class="card">
                            <h5 class="card-header bg-light">
                                Profile Group Details
                                </a>
                            </h5>
                            <div class="card-body">
                                <div class="row">
                                    <div class="form-group col-lg-4">
                                        <label for="exampleInputContact">{{__('Group Name:')}}</label>
                                        <span>{{ $data->name }}</span>
                                    </div>
                                    <div class="form-group col-lg-4">
                                        <label for="exampleInputName">{{__(' Location:')}}</label>
                                        <span>{{$data->location}}</span>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

@endsection