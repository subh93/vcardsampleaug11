@extends('layouts.master')
@section('content')
<div class="bg-white px-3 py-1" style="display: flex; justify-content:space-between; align-items:center">
    <div>
        <h4 class=" text-bold my-0 mr-2" style="color: #0A58CA;">{{ __('Company') }}</h4>
        <li class="brdcmb text-muted mr-2 brdcrum"><a href="{{ route('backend.dashboard') }}">{{ __('Dashboard') }}</a>
        </li>>>
        <li class="brdcmb text-muted brdcrum">{{ __('Company') }}</li>
    </div>
    <a href="{{ route('company.create') }}"><span class="btn btn-success">Create Company</span></a>
</div>

<section class="content mt-3">
    <div class="card">
        @if ($message = Session::get('success'))
        <div class="alert alert-success">
            <p class="my-0">{{ $message }}</p>
        </div>
        @endif
        <div class="card-header">
            <form action="{{ route('company.index') }}" request="get">
                <div class="row">
                    <div class="col-md-2 m-1">
                        <input type="text" name="name" class="form-control" placeholder=" Search Company Name " value="{{ Request::get('name') }}">
                    </div>
                    <!-- <div class="col-md-2 m-1">
                            <input type="text" name="phone" class="form-control" placeholder=" Search Phone Number "
                                value="{{ Request::get('phone') }}">
                        </div> -->
                    <div class="col-md-2 m-1">
                        <input type="text" name="location" class="form-control" placeholder=" Search Location " value="{{ Request::get('location') }}">
                    </div>
                    <div class="col-md-2 m-1">
                        <input type="text" name="contact_person" class="form-control" placeholder=" Search Contact Person " value="{{ Request::get('contact_person') }}">
                    </div>
                    <!-- <div class="col-md-2 m-1">
                            <input type="text" name="email" class="form-control" placeholder=" Email "
                                value="{{ Request::get('email') }}">
                        </div> -->
                    <div class="col-md-1 m-1">
                        <input type="submit" value="Search" class="btn btn-success">
                    </div>
                </div>
            </form>
        </div>
        <div class="card-body">
            <div class="row">
                @if (!empty($data) && count($data) > 0)
                @foreach ($data as $key => $comp)
                <div class="col-12 col-sm-6 col-md-4 d-flex mt-2">
                    <div class="card bg-light" style="width: 100%;">
                        <div class="card-header">
                            <div class="d-flex align-items-center justify-content-between">
                                <h6 class="my-0"><b>{{ $comp->name }}</b></h6>
                                @if ($comp->status == 1)
                                <span class="badge badge-success">Active</span>
                                @else
                                <span class="badge badge-danger">Inactive</span>
                                @endif
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <p class=""><b>Contact Person : </b> {{ $comp->contact_person }}</p>
                                    <!-- <p class=""><b>Phone : </b> {{ $comp->phone }}</p>
                                                <p class=""><b>Email : </b> {{ $comp->email }}</p> -->
                                    <p class=""><b>Location : </b> {{ $comp->location }}</p>
                                </div>
                                <div class="col-4">
                                    <img src="{{asset('storage/locomedia/' . $comp->logo)}}" class="img-fluid img-thumbnail mt-1" width="150">
                                    <!-- <img src="{{ $media_base_url . $comp->logo }}" class="img-fluid img-thumbnail mt-1" width="150"> -->
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <div class="row justify-content-between align-items-center">
                                <div class="row">
                                    <a style="margin-right: 10px" href="{{ route('company.show', $comp->id) }}" title="{{ __('View') }}"><button class="btn btn-sm btn-primary"><i class="fa fa-eye"></i></button></a>
                                    <a style="margin-right: 10px" href="{{ route('company.edit', $comp->id) }}" title="{{ __('Edit') }}"><button class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></button></a>

                                    <form action="{{ route('company.destroy', $comp->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button onclick="return confirm('Are you sure to delete company?')" type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                                    </form>
                                </div>
                                <div class="div">
                                    <a href="{{ route('profile-group.index')}}" class="btn btn-sm btn-success">Create Profile</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
                @else
                <div class="col-12 mt-2">
                    <div class="text-center">
                        No Data Found...
                    </div>
                </div>
                @endif
            </div>
        </div>
        <div class="card-footer">
            <div class="pagination">
                <div>
                    {{ $data->appends(Request::all())->links('pagination::bootstrap-4') }}
                </div>
                <div class="p-2">Showing {{ $data->firstItem() }} to {{ $data->lastItem() }} of {{ $data->total() }} items</div>
            </div>
        </div>
    </div>
</section>
@endsection