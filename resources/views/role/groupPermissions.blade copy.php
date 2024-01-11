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
                <h1>{{ __('Role Permissions') }}</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('backend.dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('roles.index') }}">{{ __('Role List') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('Role Permissions') }}</li>
                </ol>
            </div>
        </div>
    </div>
</section>
<div class="dashboard-wrapper">
    <div class="container-fluid dashboard-content">
        <div class="row">
            <div class="col-xl-12">
                @if (session()->get('success'))
                <div class="alert alert-success">
                    {{ session()->get('success') }}
                </div>
                @endif
                @if (session()->get('error'))
                <div class="alert alert-danger">
                    {{ session()->get('error') }}
                </div>
                @endif
                <div class="card">
                    <h5 class="card-header"> {{ __('Update') }} {{ $role->name }} {{ __('role permissions') }} </h5>
                    <div class="card-body p-0">
                        @if ($permissions)
                        <form class="form-horizontal" method="post" action="{{ route('roles.update_permissions', $role->id) }}">
                            @csrf
                            @method('PUT')
                            <div class="card-body">
                                <div class="row">
                                    @foreach ($permissions as $permission)
                                    <div class="col">
                                        <label for="{{$permission->id}}">
                                            <input type="checkbox" name="grouppermission[]" id="{{$permission->id}}" value="{{$permission->id}}" {{in_array($permission->id,$existingPermissions)?"checked":""}}> {{$permission->group_name}}
                                        </label>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                            <div class="card-footer">
                                <button class="btn btn-primary">Submit</button>
                            </div>
                        </form>
                        @else
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12">
                                    <p class="text-center">Permissions not added, please add permissions first.</p>
                                </div>
                            </div>
                        </div>
                        @endif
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
