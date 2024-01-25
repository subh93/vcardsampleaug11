@php 
$id = session('loginFromId');
@endphp
@if(!empty($id))
<p class="mb-0 d-block px-3 py-2 text-center text-bold text-white bg-secondary sticky-top ">You are logged in as {{auth()->user()->name}}! <a  href="{{route('loginAsAdmin',$id)}}">Click here to go back to your login</a></p>
@endif
<!-- Navbar -->
<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
    </ul>
    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
        <!-- Navbar Search -->
     
        <li class="nav-item">
            <a class="nav-link" data-widget="navbar-search" href="#" role="button">
                <i class="fas fa-search"></i>
            </a>
            <div class="navbar-search-block">
                <form class="form-inline">
                    <div class="input-group input-group-sm">
                        <input class="form-control form-control-navbar" type="search" placeholder="Search" aria-label="Search">
                        <div class="input-group-append">
                            <button class="btn btn-navbar" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                            <button class="btn btn-navbar" type="button" data-widget="navbar-search">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                <i class="fas fa-expand-arrows-alt"></i>
            </a>
        </li>


        <li class="nav-item dropdown show">
            <a class="nav-link float-left" data-toggle="dropdown" href="#" aria-expanded="true">
                <i class="far fa-user"></i>
                {{Auth::user()->name}}
            </a>
            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right" style="left: inherit; right: 0px;">
                <div class="card card-widget widget-user-2 shadow-sm" style="margin:0px;">
                    <!-- Add the bg color to the header using any of the bg-* classes -->
                    <div class="widget-user-header bg-warning">
                        <div class="widget-user-image">
                            <img class="img-circle elevation-2" src="{{asset('img/profile-icon.png')}}" alt="User Image">
                        </div>
                        <!-- /.widget-user-image -->
                        <h6 class="widget-user-username" style="font-size: 17px">{{Auth::user()->name}}</h6>
                        @if(!empty(Auth::user()->roles->pluck('name')->toArray()) && Auth::user()->roles->pluck('name')->toArray()[0])
                        <h5 class="badge badge-info" style="margin-left: 10px">{{Auth::user()->roles->pluck('name')->toArray()[0]}}</h5>
                        @endif
                    </div>
                    <div class="card-footer p-0">
                        <ul class="nav flex-column">
                                                       <!-- <li class="nav-item">
                                <a href="#" class="nav-link">
                                    <i class="fa fa-user"></i>&nbsp;
                                    My Profile <span class="float-right badge bg-primary"></span>
                                </a>
                            </li> -->
                            @php 
                            $password = App\Models\User::select('password')->where('id',auth()->user()->id)->first();
                            @endphp
                            @if(empty($password->password))
                            <li class="nav-item">
                                <a href="{{ route('createpassword') }}" class="nav-link">
                                    <i class="fa fa-key"></i>&nbsp;
                                    Create Password <span class="float-right badge bg-primary"></span>
                                </a>
                            </li>
                            @else
                            <li class="nav-item">
                                <a href="{{ route('changepassword') }}" class="nav-link">
                                    <i class="fa fa-key"></i>&nbsp;
                                    Change Password <span class="float-right badge bg-primary"></span>
                                </a>
                            </li>
                            @endif
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="fas fa-sign-out-alt"></i>&nbsp;
                                    {{ __('Logout') }} <span class="float-right badge bg-info"></span>
                                </a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                    @csrf
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </li>
    </ul>
</nav>
<!-- /.navbar -->