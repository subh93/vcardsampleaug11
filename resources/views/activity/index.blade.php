@extends('layouts.master')
@section('content')


<div class="bg-white px-3 py-1" style="display: flex; justify-content:space-between; align-items:center">
    <div>
        <h4 class=" text-bold my-0 mr-2" style="color: #0A58CA;">{{ __('Activity') }}</h4>
        <li class="brdcmb text-muted mr-2 brdcrum"><a href="{{ route('backend.dashboard') }}">{{ __('Dashboard') }}</a>
        </li>>>
        <li class="brdcmb text-muted brdcrum">{{ __('Activities') }}</li>
    </div>
</div>

<section class="content mt-3">
    <div class="card">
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
        <div class="card-header">
            <div class="row">
                <div class="col-lg-10">
                    <form action="{{ route('activity.index') }}" request="get">
                        <div class="row">
                            <div class="col-md-2 m-1">
                                <input type="text" name="name" class="form-control" placeholder=" Search by Profile " value="{{ Request::get('name') }}">
                            </div>
                            
                            <!-- <div class="col-md-2 m-1">
                            <input type="text" name="company_id" class="form-control" placeholder=" Search Company Name " value="{{ Request::get('contact_id') }}">
                        </div> -->
                            <div class="col-md-1 m-1">
                                <input type="submit" value="Search" class="btn btn-success">
                            </div>
                        </div>
                    </form>
                </div>

            </div>
        </div>
        @if (!empty($activities) && count($activities) > 0)
        <div class="card-body p-0">
            <div class="table-responsive table-over-row">
                <table class="table">
                    <thead class="bg-light">
                        <tr class="border-0">
                            <th class="border-0">SrNo.</th>
                            <th class="border-0">User Agent</th>
                            <th class="border-0">Date</th>
                            <th class="border-0">User IP Address</th>
                            <th class="border-0">Profile</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($activities as $key => $activity)
                        <tr>
                            <td>{{ $activities->firstItem() + $key }}</td>
                            <td>{{ $activity->user_agent }}</td>
                            <td>{{ $activity->created_at }}</td>
                            <td>{{ $activity->user_ip_address }}</td>
                            <td>
                                {{$activity->profile_name}}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @else
        <div class="col-12 mt-2">
            <div class="text-center">
                No Data Found...
            </div>
        </div>
        @endif

        <div class="card-footer">
            <div class="pagination">
                <div>
                    {{ $activities->appends(Request::all())->links('pagination::bootstrap-4') }}
                </div>
                <div class="p-2">Showing {{ $activities->firstItem() }} to {{ $activities->lastItem() }} of {{ $activities->total() }} items</div>
            </div>
        </div>

    </div>
</section>
@endsection