@extends('layouts.master')
@section('content')
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>{{__('Role Edit Form')}}</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{route('backend.dashboard')}}">{{__('Dashboard')}}</a></li>
              <li class="breadcrumb-item"><a href="{{ route('roles.index')}}">{{__('Role List')}}</a></li>
              <li class="breadcrumb-item active">{{__('Edit Role')}}</li>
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
                                    <h4>{{ __('Edit Role') }}</h4>
                                </div>
                            </div>
                            <div class="card-body">
                                <form class="form-horizontal" method="post" action="{{ route('roles.update',$role->id) }}">
                                    @csrf
                                    @method('PUT')
                                    <div class="card-body">
                                        <div class="form-group row align-items-center m-b-0">
                                            <label class="col-md-3">{{ __('Role Name') }}</label>
                                            <div class="col-md-9 p-b-10 p-t-10">
                                                <input type="text" name="name" class="form-control" value="{{ old("name")??$role->name }}" placeholder="{{ __('Role Name') }}">
                                                @error('name')
                                                <div class="text text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="form-group row align-items-center m-b-0">
                                            <label class="col-md-3">{{ __('Description') }}</label> 
                                            <div class="col-md-9 p-b-10 p-t-10">
                                                <textarea name="description" class="form-control">{{ old("description")??$role->description }}</textarea>
                                                @error('description')
                                                <div class="text text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="form-group row align-items-center m-b-0">
                                            <label class="col-md-3">{{ __('Status') }}</label> 
                                            <!-- <div class="col-md-9 p-b-10 p-t-10">
                                                <select name="status" class="form-control" required>
                                                    <option selected="" value=""> {{ __('Select Status..') }} </option>
                                                    <option value="1" {{(old("status")??$role->status)==1?'selected':''}}>  {{ __('Active') }}  </option>  
                                                    <option value="0"  {{(old("status")??$role->status)===0?'selected':''}}> {{ __('Inactive') }}  </option>
                                                </select>
                                                @error('status')
                                                <div class="text text-danger">{{ $message }}</div>
                                                @enderror
                                            </div> -->
                                        </div>
                                        <div class="form-group text-center m-b-0">
                                            <button type="submit" class="btn btn-success btn-rounded btn-wide pull-right"><i class="fa fa-check"></i>{{ __('Update') }}</button>
                                        </div>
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