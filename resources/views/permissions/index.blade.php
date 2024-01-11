@extends('layouts.master')
@section('content')
<section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>{{__('Permissions List')}}</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="{{route('backend.dashboard')}}">{{__('Dashboard')}}</a></li>
            <li class="breadcrumb-item active">{{__('Permissions')}}</li>
          </ol>
        </div>
      </div>
    </div>
</section>
<section class="content">
    <div class="row">
        <div class="col-xl-12 p-2">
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
                <h5 class="card-header">
                    <a href="{{route('permissions.create')}}" class="btn btn-success float-left">{{__('Add Permission')}} </a>
                </h5>
                <div class="card-body p-0">
                    <div class="table-responsive table-over-row">
                        <form action="{{ route('permissions.index') }}" method="get" id="searchForm">
                            <div class="container">
                                <div class="row pt-3">
                                    <div class="col-md-2 m-tp-25 offset-md-1">
                                        <div class="form-group mb-0" style="margin-left: 10px;">
                                            <input type="text"  name="controller" value="{{ Request::get('controller') }}" class="form-control w-100" placeholder="{{ __('Search Controller') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-2 m-tp-25">
                                        <div class="form-group mb-0">
                                            <input type="text"  name="action" value="{{ Request::get('action') }}" class="form-control w-100" placeholder="{{ __('Search Action') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-3 m-tp-25">
                                        <div class="form-group mb-0">
                                            <input type="text"  name="name" value="{{ Request::get('name') }}" class="form-control w-100" placeholder="{{ __('Search Name') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-2 m-tp-25">
                                        <div class="form-group mb-0">
                                            <select name="status" class="form-control w-100">
                                                <option value="">{{__('Select Status')}}</option>
                                                <option value="1" {{Request::get('status') == 1?'selected':''}}>{{__('Active')}}</option>
                                                <option value="0" {{Request::get('status') === 0?'selected':''}}>{{__('Inactive')}}</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group mb-0">
                                            <button type="submit" class="btn btn-danger btn-mg" >{{ __('Search') }}</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <hr>
                        <table class="table">
                            <thead class="bg-light">
                                <tr class="border-0">
                                    <th class="border-0">@sortablelink('action','Action')</th>
                                    <th class="border-0">@sortablelink('display_name','Name')</th>
                                    <th class="border-0">@sortablelink('status','Status')</th>
                                    <th class="border-0 text-primary">Edit</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                $cntrl = "";
                                @endphp
                                @forelse($lists as $list)
                                @if(!($cntrl == $list->controller))
                                @php
                                $cntrl = $list->controller;
                                @endphp
                                <tr class="border-1 bg-secondary">
                                    <th class="border-1" colspan="6">{{'Controller: '.$list->controller}}</th>
                                </tr>
                                @endif
                                <tr>
                                    <td>
                                        {{ $list->action }}
                                    </td>
                                    <td>
                                        {{ $list->display_name }}
                                    </td>
                                    <td>
                                        @if($list->status == 1)
                                        <button class="btn btn-sm btn-primary">{{__('Active')}}</button>
                                        @else
                                        <button class="btn btn-sm btn-danger">{{__('Inactive')}}</button>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('permissions.edit',$list->id) }}" class="btn btn-sm btn-success" >{{ __('Edit') }}</a>
                                    </td>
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
                <div class="pagination">
                    {{ $lists->appends(['norec' => Request::get('norec'),'name' => Request::get('name'),'controller' => Request::get('controller'),'action' => Request::get('action'),'status' => Request::get('status')])->links() }}
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
