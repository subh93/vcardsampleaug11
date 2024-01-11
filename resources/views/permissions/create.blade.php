@extends('layouts.master')
@section('content')
<script>
    var paddurl         = '{{ route("permissions.store") }}';
</script>
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>{{__('Permission Add Form')}}</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="{{route('backend.dashboard')}}">{{__('Dashboard')}}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('permissions.index')}}">{{__('Permissions List')}}</a></li>
                    <li class="breadcrumb-item active">{{__('Add Permission')}}</li>
                </ol>
            </div>
        </div>
    </div>
</section>
<div class="dashboard-wrapper">
    <div class="container-fluid dashboard-content">
        <div class="">
            <div class="col-xl-12">
                <div class="card">
                    @if(session()->get('success'))
                        <div class="alert alert-success">
                            {{ session()->get('success') }}
                        </div>
                    @endif
                    @if(session()->get('error'))
                        <div class="alert alert-danger">
                            {{ session()->get('error') }}
                        </div>
                    @endif
                    <h5 class="card-header"> {{__('Add Permission')}} </h5>
                    <div class="card-body p-0">
                        @if(!empty(count($cnt_actions)))
                        @php
                            $i = 0;
                        @endphp
                        @csrf
                        @foreach($cnt_actions as $cnt_name => $actions)
                            @if(empty($added_permissions[$cnt_name]) || (!empty($actions) && count($actions) > count($added_permissions[$cnt_name])))
                            <div class="col-12">
                                    <legend>
                                        <div class="checkbox checkbox-primary ml-2 m-tp-25">
                                            <h5 class="text-info" style="font-weight: normal"> {{ $cnt_name.' Controller :' }}</h5>
                                        </div>
                                    </legend>
                                    <table class="table table-hover" border="0">
                                        @foreach($actions as $action)
                                            @if($loop->first)
                                                <thead class="text-danger text-danger-bg">
                                                    <tr>
                                                        <td width="20%">{{ __('Controller Name') }}</td>
                                                        <td width="20%">{{ __('Action Name') }}</td>
                                                        <td width="25%">{{ __('Permission Name') }}</td>
                                                        <td width="20%">{{ __('Status') }}</td>
                                                        <td>{{ __('Action') }}</td>
                                                    </tr>
                                                </thead>
                                            @endif
                                            <tbody>
                                                @if(empty($added_permissions[$cnt_name]) || !in_array($action,$added_permissions[$cnt_name]))
                                                    @php
                                                        $i++;
                                                    @endphp
                                                    <tr>
                                                        <td class="controller">
                                                            <div class="value">{{ $cnt_name }}</div>
                                                            <div class="text text-danger"></div>
                                                        </td>
                                                        <td class="action">
                                                            <div class="value">{{ $action }}</div>
                                                            <div class="text text-danger"></div>
                                                        </td>
                                                        <td class="name">
                                                            <input type="text" name="display_name" class="form-control value" style="margin-bottom: 0px;" placeholder="{{ __('Permission Name') }}">
                                                            <div class="text text-danger"></div>
                                                        </td>
                                                        <td class="status">
                                                                <select class="form-control" name="status">
                                                                    <option selected="" value=""> {{__('Select Status..')}} </option>
                                                                    <option value="1"> {{__('Active')}} </option>
                                                                    <option value="0"> {{__('Inactive')}}  </option>
                                                                </select>
                                                            <div class="text text-danger"></div>
                                                        </td>
                                                        <td><button class="btn btn-primary btn-rounded btn-wide" onclick="addPermission(this)"><i class="fa fa-plus"></i>{{ __('Add') }}</button></td>
                                                    </tr>
                                                @endif
                                            </tbody>
                                        @endforeach
                                    </table>
                                </div>
                            <hr>
                            @endif
                        @endforeach
                        @endif
                        @if(empty($i))
                            <fieldset class="mt-15 customer_permission">
                                <legend>
                                    <div class="checkbox checkbox-primary ml-10">
                                        <label>{{ __('Info') }}</label>
                                    </div>
                                </legend>
                                <div class="col-sm-12">
                                    <table class="table table-hover table-bordered">
                                        <thead class="text-danger text-center">
                                            <tr><td>{{ __('All Permissions are added.') }}</td></tr>
                                        </thead>
                                    </table>
                                </div>
                            </fieldset>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
