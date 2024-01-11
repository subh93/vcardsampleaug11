@extends('layouts.master')
@section('content')
<section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>{{__('Group Permissions List')}}</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="{{route('backend.dashboard')}}">{{__('Dashboard')}}</a></li>
            <li class="breadcrumb-item active">{{__('Group Permissions')}}</li>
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
                    <a href="{{route('group.permission.create')}}" class="btn btn-success float-left">{{__('Add Group Permission')}} </a>
                </h5>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <form action="{{ route('group.permission.index') }}" method="get" id="searchForm">
                            <div class="container">
                                <div class="row pt-3">
                                    <div class="col-md-2 m-tp-25 offset-md-1">
                                        <div class="form-group mb-0" style="margin-left: 10px;">
                                            <input type="text"  name="group" value="{{ Request::get('group') }}" class="form-control w-100" placeholder="{{ __('Group Name') }}">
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
                                            <button type="submit" class="btn btn-primary btn-mg" >{{ __('Search') }}</button>
                                            <a href="{{route('group.permission.index')}}" class="btn btn-danger">Reset</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <hr>
                        <table class="table">
                            <thead class="bg-light">
                                <tr class="border-0">
                                    <th class="border-0">SrNo.</th>
                                    <th class="border-0">@sortablelink('controller_name','Controller')</th>
                                    <th class="border-0">@sortablelink('group_name','Group Name')</th>
                                    <th class="border-0">@sortablelink('status','Status')</th>
                                    <th class="border-0">Edit</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(!empty($lists) && count($lists)>0)
                                @foreach($lists as $key => $list)
                                <tr>
                                    <td>
                                        {{ $lists->firstItem() + $key }}
                                    </td>
                                    <td>
                                        {{ $list->controller_name }}
                                    </td>
                                    <td>
                                        {{ $list->group_name }}
                                    </td>
                                    <td>
                                        @if($list->status == 1)
                                        <button class="btn btn-sm btn-primary">{{__('Active')}}</button>
                                        @else
                                        <button class="btn btn-sm btn-danger">{{__('Inactive')}}</button>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('group.permission.edit',$list->id) }}" class="btn btn-sm btn-success" >{{ __('Edit') }}</a>
                                    </td>
                                </tr>
                                @endforeach
                                @else
                                <tr>
                                    <td colspan="6" class="text-center">
                                        {{ __('No permission found') }}
                                    </td>
                                </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="pagination">

                </div>
            </div>
        </div>
    </div>
</section>
@endsection
