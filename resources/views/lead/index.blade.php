@extends('layouts.master')
@section('content')

<div class="bg-white px-3 py-1" style="display: flex; justify-content:space-between; align-items:center">
    <div>
        <h4 class=" text-bold my-0 mr-2" style="color: #0A58CA;">{{ __('Lead') }}</h4>
        <li class="brdcmb text-muted mr-2 brdcrum"><a href="{{ route('backend.dashboard') }}">{{ __('Dashboard') }}</a>
        </li>>>
        <li class="brdcmb text-muted brdcrum">{{ __('Leads') }}</li>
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
        <div class="card-body p-0">
            <div class="table-responsive table-over-row">
                <table class="table">
                    <thead class="bg-light">
                        <tr class="border-0">
                            <th class="border-0">SrNo.</th>
                            <th class="border-0">Name</th>
                            <th class="border-0">Email</th>
                            <th class="border-0">Date & Time</th>
                            <th class="border-0">Subject</th>
                            <th class="border-0">Message</th>
                            <th class="border-0">Profile Name</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($leads as $key => $lead)
                        <tr>
                            <td>{{$leads->firstItem() + $key}}</td>
                            <td>{{$lead->name}}</td>
                            <td>{{$lead->email}}</td>
                            <td>{{$lead->created_at}}</td>
                            <td>{{$lead->subject}}</td>
                            <td>{{$lead->message}}</td>
                            <td>{{$lead->profile_name}}</td> 
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="pagination p-3">
            {!! $leads->appends(Request::all())->links() !!}
        </div>
    </div>
</section>
@endsection
