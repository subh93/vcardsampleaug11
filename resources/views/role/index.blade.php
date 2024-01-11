@extends('layouts.master')
@section('content')
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>{{__('Roles List')}}</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{route('backend.dashboard')}}">{{__('Dashboard')}}</a></li>
                    <li class="breadcrumb-item active">{{__('Roles')}}</li>
                </ol>
            </div>
        </div>
    </div>
</section>
<div class="dashboard-wrapper mt-3">
    <div class="container-fluid">

        <div class="row">
            <div class="col-xl-6 offset-xl-1">
                @if(session()->get('success'))
                <div class="alert alert-success">
                    <a href="#" class="close" data-dismiss="alert" aria-label="close" title="close">×</a>
                    {{ session()->get('success') }}
                </div>
                @endif
                @if(session()->get('error'))
                <div class="alert alert-danger">
                    <a href="#" class="close" data-dismiss="alert" aria-label="close" title="close">×</a>
                    {{ session()->get('error') }}
                </div>
                @endif
                <div class="card">
                    <h5 class="card-header"><a href="{{route('roles.create')}}" class="btn btn-sm btn-primary"> {{__('Create Role')}} </a></h5>
                    <div class="card-body p-0">
                        <div class="table-responsive table-over-row">
                            <table class="table">
                                <thead class="bg-light">
                                    <tr class="border-0">
                                        <th class="border-0 text-primary" width="15%"># </th>
                                        <th class="border-0" width="30%">@sortablelink('name','Roles')</th>
                                        <!-- <th class="border-0" width="30%">@sortablelink('status','Status')</th> -->
                                        <th class="border-0 text-primary">Manage Permissions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                    $i = $lists->firstItem();
                                    @endphp
                                    @forelse($lists as $list)
                                    <tr>
                                        <td> {{ $i++ }} </td>
                                        <td> {{ $list->name }} </td>
                                        <!-- <td>
                                            @if($list->status == 1)
                                            <button class="btn btn-sm btn-primary">{{__('Active')}}</button>
                                            @else
                                            <button class="btn btn-sm btn-danger">{{__('Inactive')}}</button>
                                            @endif
                                        </td> -->
                                        <td>
                                            <a href="{{ route('roles.edit',$list->id) }}" class="btn btn-sm btn-success">{{ $list->id?__('Edit'):__('Add Edit') }}</a>
                                            <a href="{{ route('roles.permissions',$list->id) }}" class="btn btn-sm btn-success">{{ $list->permissions?__('Update Permission'):__('Add Permission') }}</a>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="text-center">
                                            {{ __('No role found') }}
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
