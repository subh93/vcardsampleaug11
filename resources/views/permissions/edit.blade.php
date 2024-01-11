@extends('layouts.master')
@section('content')
@php
    $oldcntrl = old('controller')??$permission->controller;
@endphp
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>{{__('Permission Edit Form')}}</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="{{route('backend.dashboard')}}">{{__('Dashboard')}}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('permissions.index')}}">{{__('Permissions List')}}</a></li>
                    <li class="breadcrumb-item active">{{__('Edit Permission')}}</li>
                </ol>
            </div>
        </div>
    </div>
</section>
<div class="dashboard-wrapper">
    <div class="container-fluid dashboard-content">
        <div class="row">
            <div class="col-xl-10 offset-xl-1">
                <div class="row">
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                        <div class="card">
                            <h5 class="card-header"> {{__('Edit Permission')}}  <a href="#" class="btn btn-success float-right" onclick="history.back()"> {{__('back')}} </a></h5>
                            <div class="card-body">
                                <form class="form-horizontal" method="post" action="{{ route('permissions.update',$permission->id) }}">
                                    @csrf
                                    @method('PUT')
                                    <div class="form-group">
                                        <label class="col-form-label">{{ __('Controller Name') }}</label>
                                        <select class="form-control" name="controller" onchange="getActions(this.value);">
                                            <option class="form-control" value="">{{ __('Select Controller') }}</option>
                                            @foreach ($controllers as $controller_new)

                                                <option class="form-control" {{ $oldcntrl == $controller_new?'selected':'' }} value="{{ $controller_new }}">{{$controller_new}}</option>
                                            @endforeach
                                        </select>
                                        @error('controller')
                                        <div class="text text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label class="col-form-label">{{ __('Action Name') }}</label>
                                        <div class="action-ajax">
                                            <select class="form-control" name="action">
                                                <option class="form-control" value="">{{ __('Select Action') }}</option>
                                                @foreach ($actions as $action)
                                                    <option class="form-control" {{ Request::get('action')??$permission->action == $action?'selected':'' }} value="{{ $action }}">{{$action}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        @error('action')
                                        <div class="text text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label class="col-form-label">{{ __('Permission Name') }}</label>
                                        <input type="text" name="display_name" class="form-control" value="{{ old("display_name")??$permission->display_name }}" placeholder="{{ __('Permission Name') }}">
                                        @error('display_name')
                                        <div class="text text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label class="col-form-label">{{ __('Status') }}</label>
                                        <select name="status" class="form-control" required>
                                            <option selected="" value=""> {{ __('Select Status..') }} </option>
                                            <option value="1" {{(old("status")??$permission->status)==1?'selected':''}}>  {{ __('Active') }}  </option>
                                            <option value="0"  {{(old("status")??$permission->status)===0?'selected':''}}> {{ __('Inactive') }}  </option>
                                        </select>
                                        @error('status')
                                        <div class="text text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label class="col-form-label">{{ __('Description') }}</label>
                                        <textarea name="description" class="form-control">{{ old("description")??$permission->description }}</textarea>
                                        @error('description')
                                        <div class="text text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <button type="submit" class="btn btn-success">{{ __('Update') }}</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

                            <div class="panel-body">

                                    <div class="card-body">



                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
