@extends('layouts.admin')
@section('content')
<div class="main-page">
    <div class="container-fluid">
         <div class="row page-title-div">
            <div class="col-md-6">
                <h2 class="title">{{ __('Permission View') }}</h2>
            </div>
        </div>
        <div class="row breadcrumb-div">
            <div class="col-md-6">
                <ul class="breadcrumb">
                    <li><a href="{{ route('home') }}"><i class="fa fa-home"></i> {{ __('Home') }}</a></li>
                    <li><a href="{{ route('permission.index') }}"> {{ __('Permission List') }}</a></li>
                    <li class="active">{{ __('Permission View') }}</li>
                </ul>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-6 col-md-offset-0">
                <p></p>
                <div class="panel">
                    <div class="panel-heading">
                    </div>
                    <div class="col-md-4 pull-right">
                        <a href="{{ route('permission.index') }}" class="btn btn-success">{{ __('Back') }}</a>
                        @can('access', App\Permission_edit::class)    
                            <a href="{{ route('permission.edit',$permission->id) }}" class="btn btn-info" >{{ __('Edit') }}</a>
                        @endcan
                    </div>
                    <div class="clearfix"></div>
                    <div class="panel-body p-20">
                        <div class="card-body"> 
                            @if(!empty($permission->display_name))
                                <div class="form-group row align-items-center m-b-0">
                                    <label class="col-md-3">{{ __('Permission Name') }}:</label>
                                    <div class="col-md-9">
                                       {{ $permission->display_name }}
                                    </div>
                                </div>
                            @endif
                            @if(!empty($permission->controller))
                                <div class="form-group row align-items-center m-b-0">
                                    <label class="col-md-3">{{ __('Controller Name') }}:</label>
                                    <div class="col-md-9">
                                       {{ $permission->controller }}
                                    </div>
                                </div>
                            @endif
                            @if(!empty($permission->action))
                                <div class="form-group row align-items-center m-b-0">
                                    <label class="col-md-3">{{ __('Action Name') }}:</label>
                                    <div class="col-md-9">
                                       {{ $permission->action }}
                                    </div>
                                </div>
                            @endif
                            @if(!empty($permission->status))
                                <div class="form-group row align-items-center m-b-0">
                                    <label class="col-md-3">{{ __('Status') }}:</label>
                                    <div class="col-md-9">
                                      {!! Common::statusView($permission->status) !!}
                                    </div>
                                </div>
                            @endif
                            @if(!empty($permission->created_at))
                                <div class="form-group row align-items-center m-b-0">
                                    <label class="col-md-3">{{ __('Created') }}:</label>
                                    <div class="col-md-9">
                                        {{ date('d-m-Y H:i:s',strtotime($permission->created_at)) }}
                                    </div>
                                </div>
                            @endif
                            @if(!empty($permission->updated_at))
                                <div class="form-group row align-items-center m-b-0">
                                    <label class="col-md-3">{{ __('Updated') }}:</label>
                                    <div class="col-md-9">
                                        {{ date('d-m-Y H:i:s',strtotime($permission->updated_at)) }}
                                    </div>
                                </div>
                            @endif
                            @if(!empty($permission->description))
                                <div class="form-group row align-items-center m-b-0">
                                    <label class="col-md-3">{{ __('Description') }}:</label>
                                    <div class="col-md-9">
                                        {{ $permission->description }}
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