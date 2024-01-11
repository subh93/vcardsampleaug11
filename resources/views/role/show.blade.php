@extends('layouts.admin')
@section('content')
<div class="main-page">
    <div class="container-fluid">
         <div class="row page-title-div">
            <div class="col-md-6">
                <h2 class="title">{{ __('Role View') }}</h2>
            </div>
        </div>
        <div class="row breadcrumb-div">
            <div class="col-md-6">
                <ul class="breadcrumb">
                    <li><a href="{{ route('role.index') }}"> {{ __('Role List') }}</a></li>
                    <li class="active">{{ __('Role View') }}</li>
                </ul>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-13 col-md-offset-0">
                <p></p>
                <div class="panel">
                    <div class="panel-heading">
                    </div>
                    <div class="col-md-1 pull-right">
                        <a href="{{ route('role.index') }}" class="btn btn-success">{{ __('Back') }}</a>
                    </div>
                    <div class="clearfix"></div>
                    <div class="panel-body p-20">
                        <div class="card-body"> 
                            @if(!empty($role->name))
                                <div class="form-group row align-items-center m-b-0">
                                    <label class="col-md-3">{{ __('Role Name') }}:</label>
                                    <div class="col-md-9">
                                       {{ $role->name }}
                                    </div>
                                </div>
                            @endif
                            @if(!empty($role->status))
                                <div class="form-group row align-items-center m-b-0">
                                    <label class="col-md-3">{{ __('Status') }}:</label>
                                    <div class="col-md-9">
                                      <!--{!! Common::statusView($role->status) !!}-->
                                    </div>
                                </div>
                            @endif
                            @if(!empty($role->created_at))
                                <div class="form-group row align-items-center m-b-0">
                                    <label class="col-md-3">{{ __('Created') }}:</label>
                                    <div class="col-md-9">
                                        {{ date('d-m-Y H:i:s',strtotime($role->created_at)) }}
                                    </div>
                                </div>
                            @endif
                            @if(!empty($role->updated_at))
                                <div class="form-group row align-items-center m-b-0">
                                    <label class="col-md-3">{{ __('Updated') }}:</label>
                                    <div class="col-md-9">
                                        {{ date('d-m-Y H:i:s',strtotime($role->updated_at)) }}
                                    </div>
                                </div>
                            @endif
                            @if(!empty($role->description))
                                <div class="form-group row align-items-center m-b-0">
                                    <label class="col-md-3">{{ __('Description') }}:</label>
                                    <div class="col-md-9">
                                        {{ $role->description }}
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection