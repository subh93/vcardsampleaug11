@extends('layouts.admin')
@section('content')
<div class="dashboard-wrapper">
    <div class="container-fluid dashboard-content">
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="page-header" id="top">
                    <h2 class="pageheader-title"> {{ __('Permissions') }} </h2>
                    <div class="page-breadcrumb">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{route('home')}}" class="breadcrumb-link"> {{ __('Dashboard') }} </a></li>
                                <li class="breadcrumb-item active" aria-current="page"> {{ __('Permissions') }} </li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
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
                    <h5 class="card-header"><a href="{{route('permission.create')}}" class="btn btn-success float-left"> {{ __('Add Permission') }} </a></h5>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <form action="{{ route('permission.index') }}" method="get" id="searchForm">
                                <div class="row">
                                    <div class="col-md-2">
                                        <div class="form-group" style="margin-left: 10px;">
                                            <label>{{ __('Controller') }}</label>
                                            <input type="text"  name="controller" value="{{ Request::get('controller') }}" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>{{ __('Action') }}</label>
                                            <input type="text"  name="action" value="{{ Request::get('action') }}" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>{{ __('Name') }}</label>
                                            <input type="text"  name="name" value="{{ Request::get('name') }}" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>{{ __('Status') }}</label>
                                            {!! Common::status(Request::get('status')) !!}
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        {!! Common::norecInput(Request::get('norec')) !!}
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <button type="submit" class="btn btn-danger btn-mg" style="margin-top:25px">{{ __('Search') }}</button>
                                        </div>
                                    </div>
                                </div>
                            </form> 
                            <table class="table">
                                <thead class="bg-light">
                                    <tr class="border-0">
                                        <th class="border-0">{{ __('Controller') }}</th>
                                        <th class="border-0">{{ __('Action') }}</th>
                                        <th class="border-0">{{ __('Name') }}</th>
                                        <th class="border-0">{{ __('Status') }}</th>
                                        @if(Gate::check('access', App\Permission_edit::class))
                                            <th class="border-0">{{ __('Action') }}</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($lists as $list)
                                        <tr>
                                            <td> {{ $list->controller }} </td>
                                            <td> {{ $list->action }} </td>
                                            <td> {{ $list->display_name }} </td>
                                            <td> {!! Common::statusView($list->status) !!} </td>
                                            @if(Gate::check('access', App\Permission_edit::class))
                                                <td> 
                                                    <a href="{{ route('permission.edit',$list->id) }}" class="btn btn-sm btn-outline-light" >{{ __('Edit') }}</a>
                                                </td>
                                            @endif
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center">
                                                {{ __('No permission found') }}
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="pagination">
                        {{ $lists->appends(['norec' => Request::get('norec'),'name' => Request::get('name'),'controller' => Request::get('controller'),'action' => Request::get('action'),'status' => Request::get('status')])->links() }}
                    </div>
                    <div style="clear:both"></div>
                </div>
            </div>
        </div>
    </div>
</div>   
@endsection