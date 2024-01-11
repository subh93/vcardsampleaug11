@extends('layouts.master')
@section('content')
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>{{__('Role Form')}}</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{route('backend.dashboard')}}">{{__('Dashboard')}}</a></li>
              <li class="breadcrumb-item"><a href="{{ route('roles.index')}}">{{__('Role List')}}</a></li>
              <li class="breadcrumb-item active">{{__('Create Role')}}</li>
            </ol>
          </div>
        </div>
      </div>
    </section>
    <div class="main-page">
        <section class="section"> 
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-8 offset-md-2">
                        <div class="card">
                            <div class="card-heading" style="padding: 20px;">
                                <div class="card-title">
                                    <h4>{{ __('Create Role') }}</h4>
                                </div>
                            </div>
                            <div class="card-body">
                                <form class="form-horizontal" method="post" action="{{ route('roles.store') }}">
                                    @csrf
                                    <div class="form-group row align-items-center m-b-0">
                                        <label class="col-sm-4 control-label">{{ __('Role Name') }}</label>
                                        <div class="col-sm-8">
                                            <input type="text" name="name" class="form-control" value="{{ old("name") }}" placeholder="{{ __('Role Name') }}">
                                            @error('name')
                                            <div class="text text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group row align-items-center m-b-0">
                                        <label class="col-sm-4 control-label">{{ __('Description') }}</label> 
                                        <div class="col-sm-8">
                                            <textarea name="description" class="form-control">{{ old("description") }}</textarea>
                                            @error('description')
                                            <div class="text text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <!-- <div class="form-group row align-items-center m-b-0">
                                        <label class="col-sm-4 control-label">{{ __('Status') }}</label>
                                        <div class="col-md-8 p-b-10 p-t-10">
                                                <select name="status" class="form-control">
                                                    <option selected="" value=""> {{ __('Select Status..') }} </option>
                                                    <option value="1"> {{ __('Active') }} </option>  
                                                    <option value="0"> {{ __('Inactive') }}  </option>
                                                </select>
                                                @error('status')
                                                <div class="text text-danger">{{ $message }}</div>
                                                @enderror
                                        </div>
                                    </div> -->
                                    <div class="form-group text-center m-b-0">
                                        <button type="submit" class="btn btn-success btn-rounded btn-wide"><i class="fa fa-check"></i> {{ __('Save') }}</button>    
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