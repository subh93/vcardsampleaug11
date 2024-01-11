@extends('layouts.master')
@section('content')

<div class="bg-white px-3 py-1" style="display: flex; justify-content:space-between; align-items:center">
    <div>
        <h4 class=" text-bold my-0 mr-2" style="color: #0A58CA;">{{ __('Update Menu') }}</h4>
        <li class="brdcmb text-muted mr-2 brdcrum"><a href="{{ route('backend.dashboard') }}">{{ __('Dashboard') }}</a>
        </li>>>
        <li class="brdcmb text-muted mr-2 brdcrum"><a href="{{ route('menu.index') }}">{{ __('Menu') }}</a></li>>>
        <li class="brdcmb text-muted brdcrum">{{ __('Update Menu') }}</li>
    </div>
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
            {{ session()->get('success') }}
        </div>
        @endif
        @if (session()->get('error'))
        <div class="alert alert-danger">
            {{ session()->get('error') }}
        </div>
        @endif
        <div class="row">
            <div class="col-xs-12 col-sm-12 col-md-6">
                <form action="{{ route('menu.update', $menus->id) }}" method="post">
                    <div class="card-body">
                        @csrf
                        <!-- <div class="row"> -->
                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 mb-2">
                            <label for="module">Select Module:</label>
                            <select name="module" id="module" class="form-control">
                                <option>Select Module:</option>
                                @foreach (Config('project')['modules'] as $key => $module)
                                <option value="{{ $module }}" {{ $menus->module == $module ? 'selected' : '' }}>
                                    {{ ucwords($module) }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <!-- </div> -->
                        <!-- <div class="row"> -->
                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                            <div class="form-group">
                                <strong>Menu Name:</strong>
                                <input type="text" name="name" id="name" placeholder="Name" value="{{ old('name') ?? $menus->menu_name }}" class="form-control mt-2">
                            </div>
                        </div>

                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                            <div class="form-group">
                                <strong>Status:</strong>
                                <select name="status" id="status" class="form-control mt-2">
                                    <option value="">Select Status</option>
                                    <option value="1" {{ $menus->status == 1 ? 'selected' : '' }}>Active
                                    </option>
                                    <option value="2" {{ $menus->status == 2 ? 'selected' : '' }}>Inactive
                                    </option>
                                </select>
                            </div>
                        </div>
                        <!-- </div> -->
                    </div>
                    <div class="col-xs-12 col-sm-12 col-md-12 mb-2 ml-3">
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </form>
            </div>
            <div class="col-xs-12 col-sm-12 col-md-6 my-2">
                <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                    <li class="nav-item" role="presentation">

                        <button id="backend-heading" style="display: none;" class="nav-link active" id="pills-home-tab" data-toggle="pill" data-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true">Backend Preview</button>
                    </li>
                    <li class="nav-item mx-2" role="presentation">
                        <button id="frontend-heading" style="display: none;" class="nav-link" id="pills-profile-tab" data-toggle="pill" data-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="false">Frontend Preview</button>
                    </li>
                </ul>
                <hr>
                <div class="tab-content" id="pills-tabContent">
                    <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                            <div id="image-container">
                                <h5 id="backend-heading" style="display: none;">Backend Preview</h5>
                                @foreach (Config('project')['modules'] as $key => $module)
                                <img src="{{ asset('img/backend-module/' . strtolower($module) . '.png') }}" alt="" style="width:100%; height:500px; display: none;border:1px solid black" id="img-backend-{{ $module }}">
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                            <div id="image-container">
                                <h5 id="frontend-heading" style="display: none;">Frontend Preview</h5>
                                @foreach (Config('project')['modules'] as $key => $module)
                                <img src="{{ asset('img/frontend-module/' . strtolower($module) . '.png') }}" alt="" style="width:100%; height:500px; display: none;border:1px solid black" id="img-frontend-{{ $module }}">
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
<script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>
<script>
    $(document).ready(function() {
        var selectedModule = $("#module").val();

        showPreviews(selectedModule);

        $("#module").change(function() {
            var selectedModule = $(this).val();

            showPreviews(selectedModule);
        });

        function showPreviews(module) {
            // Hide all previews first
            $('[id^="img-backend-"]').hide();
            $('[id^="img-frontend-"]').hide();
            $('#backend-heading').hide();
            $('#frontend-heading').hide();

            // Show the selected module previews
            $('#img-backend-' + module).show();
            $('#img-frontend-' + module).show();
            $('#backend-heading').show();
            $('#frontend-heading').show();
        }
    });
</script>
@endsection