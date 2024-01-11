@extends('layouts.master')
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>{{ __('Group Permission Update Form') }}</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('backend.dashboard') }}">{{ __('Dashboard') }}</a></li>
                        <li class="breadcrumb-item"><a
                                href="{{ route('permissions.index') }}">{{ __('Permissions List') }}</a></li>
                        <li class="breadcrumb-item active">{{ __('Update Group Permission') }}</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>
    <div class="dashboard-wrapper">
        <div class="container-fluid dashboard-content">
            <div class="">
                <div class="col-xl-12">
                    <div class="card">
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
                        <h5 class="card-header"> {{ __('Update Group Permission') }} </h5>
                        <form action="{{ route('group.permission.update',$group->id) }}" method="post" id="editgroupform">
                            @csrf
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-8 mb-2">
                                        <label for="">Enter Group Name</label>
                                        <input type="text" name="group" value="{{$group->group_name??""}}" id="group_name" placeholder="Enter Group" class="form-control"
                                            required>
                                    </div>
                                    <div class="col-8 mb-2">
                                        <label for="">Controller</label>
                                        <select name="controller" id="controller" class="form-control" onchange="getAction()" required>
                                            <option value="">Select Controller</option>
                                            @foreach ($controllers as $key => $controller)
                                                <option value="{{ $key }}" {{$group->controller_name == $key?"selected":""}}>{{ $key }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-8">
                                        <label for="">Actions</label>
                                        <div id="actions" class="row">

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer">
                                <button type="button" class="btn btn-primary" onclick="saveGroup()">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>
    <script>
        @if(!empty($group->controller_name))
            $('#controller').trigger( "change" );
        @endif
        function getAction() {
            var controller = $("#controller option:selected").val();
            var actions = '{{$group->permission_name}}';
            var actionArray = actions.split(",");
            console.log(actionArray);
            $.ajax({
                type: 'get',
                url: '{{ route('get.actions') }}',
                data: {
                    controller: controller,
                },
                success: function(res) {
                    if (res.status == 200) {
                        $('#actions').html('');
                        res.data.forEach(element => {
                            var selected = '';
                            if (actionArray.includes(element)) {
                                selected = 'checked';
                            }
                            $('#actions').append('<div class="col"><label for="' + element +
                                '"><input value="' + element + '" type="checkbox" '+selected+' name="action[]" class="actions" id="' + element + '"> ' + element +
                                '</label></div>');
                        });
                    }
                }
            })
        }

        function saveGroup() {
            var action = [];
            var checkboxs = $('.actions');
            var controller = $("#controller option:selected").val();
            var group = $('#group_name').val();
            checkboxs.each(function() {
                if ($(this).prop('checked') == true) {
                    action.push($(this).val());
                }
            });
            if (action.length > 0) {
                $('#editgroupform').submit();
            }else{
                alert('Please select atleast one action ')
            }
        }
    </script>
@endsection
