@extends('layouts.master')
@section('content')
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
                <div class="col-xl-8">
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
                        <h5 class="card-header"> {{ __('Update') }} <strong>{{ $role->name }}</strong>
                            {{ __('role permissions') }} </h5>
                        <form class="form-horizontal" method="post"
                            action="{{ route('roles.update_permissions', $role->id) }}">
                            @csrf
                            @method('PUT')
                            <div class="card-body">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Privileges</th>
                                            <th>Create</th>
                                            <th>Read</th>
                                            <th>Update</th>
                                            <th>Delete</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (!empty($controller) && count($controller) > 0)
                                            @foreach ($controller as $cont)
                                                <tr>
                                                    <td>{{ $cont }}</td>
                                                    @foreach ($permissions as $permission)
                                                        @if ($permission->controller_name == $cont)
                                                            <td>
                                                                <input type="checkbox" name="grouppermission[]"
                                                                    value="{{ $permission->id }}" {{in_array($permission->id,$existingPermissions)?"checked":""}}>
                                                            </td>
                                                        @endif
                                                    @endforeach
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td class="text-center" colspan="5">No Data Found...</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                            <div class="card-footer">
                                <div class="d-flex justify-content-end">
                                    <button class="btn btn-primary">Save</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
