@extends('layouts.master')
@section('content')
<style>
    .mr-30 {
        margin-right: 30px !important;
    }

    fieldset {
        padding: 0.875em 1.75em 1.75em;
        border-width: 1px;
        border-style: solid;
        max-width: 100%;
        margin-bottom: 1.875em;
    }

    legend {
        color: #ffffff !important;
        width: 250px !important;
        font-size: 14px !important;
        background-color: #333 !important;
    }

    legend {
        font-weight: bold;
    }
</style>
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>{{__('Role Permissions')}}</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{route('backend.dashboard')}}">{{__('Dashboard')}}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('roles.index')}}">{{__('Role List')}}</a></li>
                    <li class="breadcrumb-item active">{{__('Role Permissions')}}</li>
                </ol>
            </div>
        </div>
    </div>
</section>
<div class="dashboard-wrapper">
    <div class="container-fluid dashboard-content">
        <div class="row">
            <div class="col-xl-12">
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
                <div class="card">
                    <h5 class="card-header"> {{__('Update')}} {{ $role->name }} {{__('role permissions')}} </h5>
                    <div class="card-body p-0">
                        <form class="form-horizontal" method="post" action="{{ route('roles.update_permissions',$role->id) }}">
                            @csrf
                            @method('PUT')
                            <div class="card-body">
                                @if(!empty(count($permissions)))
                                @foreach($permissions as $pkey => $permission)
                                @php
                                $nextCnt = $permissions[$pkey+1]->controller??"";
                                $prevCnt = $permissions[$pkey-1]->controller??"";
                                $checked = '';
                                if(!empty($existingPermissions) && in_array($permission->id, $existingPermissions)) {
                                $checked = 'checked';
                                }
                                @endphp
                                @if($loop->first || $permission->controller != $prevCnt)
                                <div class="col-sm-12">
                                    <fieldset class="mt-15 customer_permission p-10">
                                        <legend style="color:white">
                                            <div class="checkbox checkbox-primary ml-10 p-10">
                                                <input class="select_all_input float-left" id="select_all_{{ $permission->controller }}" type="checkbox" style="margin:5px;">
                                                <label for="select_all_{{ $permission->controller }}" style="color:white !important;margin-top: 5px;">{{ $permission->controller }}</label>
                                            </div>
                                        </legend>
                                        <div class="col-sm-12">
                                            <div class="row">
                                                @endif
                                                <div class="col-sm-4">
                                                    <div class="checkbox checkbox-primary pr-10">
                                                        <input name="permission_id[{{$permission->id}}]" value="0" type="hidden" class="child_checkbox" {{$checked}}>
                                                        <label for="checkbox_{{$permission->id}}">
                                                            <input name="permission_id[{{$permission->id}}]" value="{{$permission->id}}" type="checkbox" class="child_checkbox" id="checkbox_{{$permission->id}}" {{$checked}}>
                                                            {{ $permission->display_name }}</label>
                                                    </div>
                                                </div>
                                                @if($loop->last || $permission->controller != $nextCnt)
                                            </div>
                                        </div>
                                    </fieldset>
                                </div>
                                @endif
                                @endforeach
                                <div class="col-sm-12 text-center mb-40"><button type="submit" class="btn btn-success btn-rounded btn-wide pull-right"><i class="fa fa-check"></i> {{ __('Update') }}</button></div>
                                @else
                                <div class="col-sm-12">
                                    <p>{{ __('Permissions not added, please add permissions first.') }}</p>
                                </div>
                                @endif
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>
<script>
    $('.select_all_input').click(function() {
        if ($(this).prop('checked') === true) {
            $(this).closest('fieldset').find('.child_checkbox').prop('checked', true);
        } else {
            $(this).closest('fieldset').find('.child_checkbox').prop('checked', false);
        }
    });
    $('.select_all_input').each(function(i, obj) {
        var checkboxes = $(this).closest('fieldset').find('.child_checkbox');
        if (checkboxes.length == checkboxes.filter(':checked').length) {
            $(this).prop('checked', true);
        }
    });
</script>
@endsection
