@extends('layouts.master')
@section('content')
<div class="bg-white px-3 py-1" style="display: flex; justify-content:space-between; align-items:center">
    <div>
        <h4 class=" text-bold my-0 mr-2" style="color: #0A58CA;">{{ __('Menu') }}</h4>
        <li class="brdcmb text-muted mr-2 brdcrum"><a href="{{ route('backend.dashboard') }}">{{ __('Dashboard') }}</a>
        </li>>>
        <li class="brdcmb text-muted mr-2 brdcrum"><a href="{{ route('profile.index') }}">{{ __('My Profile') }}</a>
        </li>>>
        <li class="brdcmb text-muted brdcrum">{{ __('Menu') }}</li>
    </div>
    <a href="{{ route('menu.create') }}"><span class="btn btn-success">Create Menu</span></a>
</div>
<section class="content mt-3">
    <div class="card">

        @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Whoops!</strong> There were some problems with your input.<br><br>
            <ul>
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif
        @if (session()->get('success'))
        <div class="alert alert-success">
            <a href="#" class="close" data-dismiss="alert" aria-label="close" title="close">×</a>
            {{ session()->get('success') }}
        </div>
        @endif
        @if (session()->get('error'))
        <div class="alert alert-danger">
            <a href="#" class="close" data-dismiss="alert" aria-label="close" title="close">×</a>
            {{ session()->get('error') }}
        </div>
        @endif

        <div class="card-header">
            <div class="" style="display: flex; justify-content:space-between; align-items:center">
                <div class="">
                    <form action="{{ route('menu.index') }}" method="get" id="searchForm">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group mb-0">
                                    <input type="text" name="controller" value="{{ Request::get('controller') }}" class="form-control w-100" placeholder="{{ __('Menu Name') }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group mb-0">
                                    <input type="text" name="action" value="{{ Request::get('action') }}" class="form-control w-100" placeholder="{{ __('Module Name') }}">
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group mb-0">
                                    <button type="submit" class="btn btn-danger btn-mg">{{ __('Search') }}</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="">
                    <div style="float:right;">

                        <select name="group" id="group" class="nav-link" style="border: 0px white;">
                            @php
                            $groups = App\Helpers\Common::profile();
                            @endphp

                            @foreach ($groups as $key => $value)
                            <option value="{{ $key }}" {{((int)$key == (int)session('group_id'))?'selected':""}}>{{ $value }}</option>
                            @endforeach
                        </select>

                    </div>
                    <div>
                        
                    </div>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive table-over-row">
                <table class="table">
                    <thead class="bg-light">
                        <tr class="border-0">
                            <th class="border-0">SrNo.</th>
                            <th class="border-0">Menu Name</th>
                            <th class="border-0">Module Name</th>
                            <th class="border-0">Status</th>
                            <th class="border-0">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($menus as $key => $menu)
                        <tr>
                            <td>{{ $menus->firstItem() + $key }}</td>
                            <td>{{ $menu->menu_name }}</td>
                            <td>{{ $menu->module }}</td>
                            <td>
                                @if ($menu->status == 1)
                                <span class="badge badge-success">Active</span>
                                @else
                                <span class="badge badge-danger">Inactive</span>
                                @endif
                            </td>
                            <td><a href="{{ route('menu.edit', $menu->id) }}" class="btn btn-primary">Edit</a></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="pagination">

        </div>
    </div>

</section>
@endsection