@php
if (!defined('AST_VRSN')) {
define('AST_VRSN', 2.000057);
}
@endphp

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- <link href="{{asset('')}}" rel="icon"> --}}
    <title>Maviator</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}">
    <!-- IonIcons -->
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="{{ asset('dist/css/adminlte.min.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/select2/css/select2.min.css') }}">
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />

    {{-- SUMMERNOTE CDN --}}
    <link rel="stylesheet" href="{{ asset('plugins/summernote/summernote-bs4.min.css') }}">
    @yield('css')
    <style>
    .hidden {
        display: none;
    }

    .select2-selection--single {
        height: 37px !important;
    }

    .brdcmb {
        list-style: none;
        display: inline-block;
    }

    /* Only for Backend->index.blade.php */
    /* Start */
    .custom-gap {
        row-gap: 0;
    }

    @media (min-width: 576px) and (max-width: 991.98px) {
        .custom-gap {
            row-gap: 1rem;
        }
    }
    /* End */
    </style>
    <script>
    // rename myToken as you like
    window.myToken = <?php echo json_encode([
            'csrfToken' => csrf_token(),
        ]); ?>
    </script>
</head>

<body class="hold-transition sidebar-mini">
    <input type="hidden" value="{{ url('') }}" id="baseurl">
    <div id="app">
        <!-- Site wrapper -->
        <div class="wrapper ">
            <!-- Navbar -->
            @include('inc.head')

            <!-- Main Sidebar Container -->
            @include('inc.sidebar')

            <div class="content-wrapper">
                @yield('content')
            </div>

            <!-- footer -->
            @include('inc.footer')

        </div>
        <!-- ./wrapper -->
        <!-- jQuery -->
        <script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>
        <!-- Bootstrap -->
        <script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
        <!-- AdminLTE -->
        <script src="{{ asset('dist/js/adminlte.js') }}"></script>
        <script src="{{ asset('plugins/select2/js/select2.min.js') }}"></script>
        <script src="{{ asset('plugins/jquery-validation/jquery.validate.min.js') }}"></script>
        <script src="{{ asset('plugins/summernote/summernote-bs4.min.js') }}"></script>
        <script src="{{ asset('js/validate.js?v=' . AST_VRSN) }}"></script>
        <script>
        $(function() {
            $.validator.addMethod("regex", function(value, element, param) {
                return this.optional(element) ||
                    value.match(typeof param == 'string' ? new RegExp(param) : param);
            });
        });
        $('#myModal').on('shown.bs.modal', function() {
            $('#myInput').trigger('focus')
        });
        $('.select2').select2();
        </script>


        @yield('js')
    </div>
</body>

</html>