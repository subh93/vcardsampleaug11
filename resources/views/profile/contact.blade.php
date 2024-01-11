@extends('layouts.master')

@section('content')
    <link rel='stylesheet' href={{ asset('formiojs/dist/formio.full.min.css') }}>
    <style>
        .select2-selection {
            height: 37px !important;
        }

        .active {
            background-color: white;
            color: black;
            border-top-right-radius: 3px;
            border-top-left-radius: 3px;
        }

        .active a {
            color: black;
            background-color: white;
        }

        .active a:hover {
            color: black;
            background-color: white;
        }

        .error {
            color: red;
            font-size: 13px;
        }
    </style>
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-1">
                <div class="col-sm-6">
                    <h1>My Profile</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                        <li class="breadcrumb-item active">My Profile</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>


    @if ($message = Session::get('success'))
        <div class="alert alert-success">
            <p>{{ $message }}</p>
        </div>
    @endif

    <section class="content">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-3">
                        <div class="card">
                            <div class="card-body text-center">
                                @include('profile.profile_left_sidebar')
                            </div>
                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-9">
                        <div class="card">
                            <div class="card-header">
                                @include('profile.header')
                            </div>
                            <div class="card-body">
                                <div class="genral">
                                    <form>
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <div id='builder'></div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="card-footer">
                                                    <div class="float-right">
                                                        <button type="button" class="btn btn-success" onclick="SaveForm()">Submit</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </section>
    <script src={{ asset('formiojs/dist/formio.full.min.js') }}></script>
    <script type='text/javascript'>
        @if (!empty($data))
            var data = {!! $data !!};
            var form;
            var formTemplateToSave; // this is the serialized form template to save
            window.onload = function() {
                var builder = Formio.builder(document.getElementById('builder'), {
                    components: data.components,
                }, {}).then((_form) => {
                    form = _form;
                    form.on('change', function(payload) {
                        formTemplateToSave = JSON.stringify(form.schema, null, 4);
                    });

                    formTemplateToSave = JSON.stringify(form.schema, null, 4);
                })
            };
        @else
            var form;
            var formTemplateToSave; // this is the serialized form template to save
            window.onload = function() {
                var builder = Formio.builder(document.getElementById('builder'), {}, {
                    builder: {}
                }).then((_form) => {

                    form = _form;
                    form.on('change', function(payload) {
                        formTemplateToSave = JSON.stringify(form.schema, null, 4);
                    });

                    formTemplateToSave = JSON.stringify(form.schema, null, 4);
                });
            };
        @endif

        function SaveForm() {
            alert('funciton run');
            $.ajax({
                type: 'get',
                url: "{{ route('store-form') }}",
                data: {
                    formData: formTemplateToSave
                },
                success: function(res) {
                    if(res == 'success'){
                        location.reload()
                    }
                }
            })
        }
    </script>
@endsection
