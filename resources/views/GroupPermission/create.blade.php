@extends('layouts.master')
@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>{{ __('Group Permission Add Form') }}</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('backend.dashboard') }}">{{ __('Dashboard') }}</a></li>
                        <li class="breadcrumb-item"><a
                                href="{{ route('permissions.index') }}">{{ __('Permissions List') }}</a></li>
                        <li class="breadcrumb-item active">{{ __('Add Group Permission') }}</li>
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
                        <h5 class="card-header"> {{ __('Add Group Permission') }} </h5>
                        <form action="{{ route('group.permission.store') }}" method="post" id="addgroupform">
                            @csrf
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-8 mb-2">
                                        <label for="group_name">Enter Group Name</label>
                                        <select name="group" id="group_name" class="form-control" required>
                                            <option value="">Select Group Name</option>
                                            <option value="create">Create</option>
                                            <option value="read">Read</option>
                                            <option value="update">Update</option>
                                            <option value="delete">Delete</option>
                                        </select>
                                    </div>
                                    <div class="col-8 mb-2">
                                        <label for="">Controller</label>
                                        <select name="controller" id="controller" class="form-control" required>
                                            <option value="">Select Controller</option>
                                            @foreach ($controllers as $key => $controller)
                                                <option value="{{ $key }}">{{ $key }}</option>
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
        $('#controller').change(function() {
            var controller = $("#controller option:selected").val();
            $.ajax({
                type: 'get',
                url: '{{ route('get.actions') }}',
                data: {
                    controller: controller
                },
                success: function(res) {
                    if (res.status == 200) {
                        $('#actions').html('');
                        res.data.forEach(element => {
                            $('#actions').append('<div class="col"><label for="' + element +
                                '"><input value="' + element + '" type="checkbox" name="action[]" class="actions" id="' + element + '"> ' + element +
                                '</label></div>');
                        });
                    }
                }
            })
        })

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
                $('#addgroupform').submit();
            }else{
                alert('Please select atleast one action ')
            }
        }
    </script>
@endsection
