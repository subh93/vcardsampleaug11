
@extends('layouts.master')
@section('content')

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Dashboard</h1>
            </div>
        </div>
    </div>
</div>
<div class="content">
    <div class="container-fluid">
        @if (session()->get('success'))
        <div class="alert alert-success">
            <a href="#" class="close" data-dismiss="alert" aria-label="close" title="close">×</a>
            {{ session()->get('success') }}
        </div>
        @endif
        @if (session()->get('error'))
        <div class="alert alert-danger">
            <a href="#" class="close" data-dismiss="alert" aria-label="close" title="close">×</a>
            {{ session()->get('error') }}
        </div>
        @endif
    </div>
    @if((auth()->user()->hasRole('Client')))
    @if (empty($company_id) && !is_numeric($company_id))
    <div class="alert alert-warning alert-dismissible fade show" role="alert">
        <strong>Please Create Company! To Create <a href="{{ route('company.create') }}" class="btn btn-sm btn-success" style="text-decoration:none">Click Here</a></strong>
    </div>
    @endif
    @endif
</div>
<div class="content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-body">
                <div class="d-sm-flex align-items-center justify-content-around flex-wrap flex-md-nowrap custom-gap"> <!-- previously <div class="row"> -->
                    <div class="col-md-4 col-sm-6 mb-2 my-sm-0">
                        <!-- small box -->
                        <div class="small-box bg-info mb-0">
                            <div class="inner">
                                <h3>{{$company}}</h3>
                                
                                <p>Total Company</p>
                            </div>
                            <div class="icon">
                            <i class="fa fa-building" aria-hidden="true"></i>
                            </div>
                            <a href="{{ route('company.index') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6 my-2 my-sm-0">
                        <div class="small-box bg-primary mb-0">
                            <div class="inner">
                                <h3>{{$profiles}}</h3>
                                <p>Total Profiles</p>
                            </div>
                            <div class="icon">
                            <i class="fa fa-users" aria-hidden="true"></i>
                            </div>
                            <a href="{{ route('profile-group.index') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6 mt-2 my-sm-0">
                        <div class="small-box bg-success mb-0">
                            <div class="inner">
                                <h3>{{$card}}</h3>
                                <p>Total Card Uploaded</p>
                            </div>
                            <div class="icon">
                            <i class="fa fa-address-card" aria-hidden="true"></i>
                            </div>
                            <a href="{{route('card-list')}}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection