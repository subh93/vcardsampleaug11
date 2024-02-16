@extends('layouts.master')
@section('content')

<div class="bg-white px-3 py-1" style="display: flex; justify-content:space-between; align-items:center">
    <div>
        <h4 class=" text-bold my-0 mr-2" style="color: #0A58CA;">{{ __('Profile') }}</h4>
        <li class="brdcmb text-muted mr-2 brdcrum"><a href="{{ route('backend.dashboard') }}">{{ __('Dashboard') }}</a>
        </li>>>
        <li class="brdcmb text-muted brdcrum">{{ __('Profile') }}</li>
    </div>
    <a href="{{ route('profile-group.create') }}"><span class="btn btn-success">Create Profile</span></a>
</div>

<section class="content mt-3">
    <div class="card">
        @if ($message = Session::get('success'))
        <div class="alert alert-success">
            <p class="my-0">{{ $message }}</p>
        </div>
        @endif

        <div class="card-header">
            <div class="row">
                <div class="col-lg-10">
                    <form action="{{ route('profile-group.index') }}" request="get">
                        <div class="row">
                            <div class="col-md-2 m-1">
                                <input type="text" name="name" class="form-control" placeholder=" Search Profile Name " value="{{ Request::get('name') }}">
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
        <div class="card-body">
            <div class="row">
                @foreach ($data as $key => $comp)
                @php
                $activities = App\Models\Activity::where('profile_name',$comp->profile_name)->where('user_id',auth()->user()->id)->get();
                $total = count($activities);
                @endphp
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <!-- small box -->
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3>{{$total}}</h3>
                            <p>Total visted Profile {{$comp->profile_name}} </p>
                        </div>
                        <div class="icon">
                            <i class="fa fa-users" aria-hidden="true"></i>
                        </div>
                        <a href="{{ route('activity.index') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="row">
                @if (!empty($data) && count($data) > 0)
                @foreach ($data as $key => $comp)
                <div class="col-12 col-sm-6 col-md-4 d-flex mt-2">
                    <div class="card bg-light" style="width: 100%;">
                        <div class="card-header">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <input type="checkbox" class="radio" id="active" name="active" value="{{$comp->id}}" {{ ($comp->default == 1) ? 'checked' : '' }}>
                                    <label for="active">
                                        <h6 class="my-0"><b>{{ ucwords($comp->profile_name) }}</b></h6>
                                    </label><br>
                                </div>
                                <div style="cursor: pointer;" title="Preview">
                                    <a href="{{ route('visiting.card', ['name' => $comp->profile_slug ]) }}" target="_blank" class="btn btn-sm btn-dark"><i class="fa fa-eye"></i>
                                        Visiting Card</a>
                                </div>
                            </div>

                        </div>

                        <div class="card-body">
                            <div class="row">
                                <div class="col-12">
                                    <p class=""><b>Profile Name : </b> {{ ucwords($comp->profile_name) }}
                                        @if ($comp->status == 1)
                                        <span class="badge badge-success">Active</span>
                                        @else
                                        <span class="badge badge-danger">Inactive</span>
                                        @endif
                                    </p>
                                    @php
                                    $temp = App\Models\Template::select('template')->where('id',$comp->temp_id)->first();
                                    @endphp
                                    <p class=""><b>Template : </b>
                                        <span class="badge badge-primary">{{ ucwords($temp->template ?? "") }}</span>
                                    </p>
                                    @php
                                    $companys = App\Helpers\Common::profileGroup($comp->company_id);

                                    @endphp

                                    <p class=""><b>Company Name : </b>
                                        @foreach ($companys as $com)
                                        <span class="badge badge-primary">{{ $com }}</span>
                                        @endforeach
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <div class="row justify-content-between align-items-center">
                                <div class="row">
                                    <!-- <a style="margin-right: 10px" href="{{ route('profile-group.edit', $comp->id) }}" title="{{ __('Edit') }}"><button class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></button></a> -->
                                    @if($comp->default_profile != 1)
                                    <form action="{{ route('profile-group.destroy', $comp->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button onclick="return confirm('Are you sure to delete Profile-Group?')" type="submit" class="btn btn-sm btn-danger" style="margin-right: 10px; margin-left:0px "><i class="fas fa-trash"></i></button>
                                    </form>
                                    @endif
                                    <a style="margin-right: 10px; margin-left:0px " href="{{ route('profile.index', ['id'=>$comp->id]) }}" title="{{ __('Manage Profile') }}"><button class="btn btn-sm btn-primary"> <i class="nav-icon fa fa-user" aria-hidden="true"></i></button></a>

                                    <a style="margin-right: 10px; " href="{{ route('setting', ['id'=>$comp->id]) }}" title="{{ __('Setting') }}"><button class="btn btn-sm btn-secondary"><i class="nav-icon fa fa-cog" aria-hidden="true"></i></button></a>

                                    <!-- <a style="margin-right: 10px; " href="{{ route('menu.index', ['id'=>$comp->id]) }}" title="{{ __('Manage Menu') }}"><button class="btn btn-sm btn-success"><i class="nav-icon fa fa-bars" aria-hidden="true"></i></button></a> -->

                                    <a style="margin-right: 10px; " href="{{ route('card-list', ['id'=>$comp->id]) }}" title="{{ __('Card List') }}"><button class="btn btn-sm btn-info"><i class="fa fa-table" aria-hidden="true"></i></button></a>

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

<script src="https://code.jquery.com/jquery-3.7.1.slim.min.js" integrity="sha256-kmHvs0B+OpCW5GVHUNjv9rOmY0IvSIRcf7zGUDTDQM8=" crossorigin="anonymous">
</script>
<script>
    $('input[name="active"]').change(function() {
        var id = $(this).val();
        $('input[name="active"]').not(this).prop('checked', false);
        $.ajax({
            url: "{{ route('select') }}",
            type: 'get',
            data: {
                id: id
            },
            success: function(response) {
                if (response.default) {
                    var responseDefaultId = response.default.id;
                    $('input[name="active"]').each(function() {
                        var checkboxValue = $(this).val();
                        $(this).prop('checked', checkboxValue == responseDefaultId);
                    });
                }
            }
        });
    });
</script>

@endsection