<style>
    .active_nav a {
        background-color: blue;
        padding: 5px 10px;
        color: white !important;
    }

    .profile_header li {
        list-style: none;
    }

    .profile_header {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        margin: 0;
        padding: 0;
        gap: 1rem
    }
</style>
@php
$user = App\Models\User::where('id',auth()->user()->id)->first();
$id = session('group_id');
$group_id = App\Models\ProfileGroup::select('id','temp_id')->where('id', $id)->where('user_id', $user->id)->first();
$where = [];
$where[] = ['user_id','=',$user->id];
$where[] = ['status','=',1];
$where[] = ['profile_group_id','=',$group_id->id];
$where[] = ['temp_id','=',$group_id->temp_id];
$menus = App\Models\Menu::where($where)->orderBy('created_at','DESC')->get();
$temp = App\Models\Template::where('id',$group_id->temp_id)->first();
@endphp

<ul class="profile_header">
    <li class="{{ Request::is('*profile') ? 'active_nav' : '' }}"><a class="profile_nav" href="{{route('profile.index')}}">Home</a></li>
    @if($temp->template === 'basic')
    <li class="{{ Request::routeIs('profile.about') ? 'active_nav' : '' }}"><a class="profile_nav" href="{{route('profile.about',['slug'=>'about'])}}">About</a></li>
    @else
    @foreach (Config('project.modules') ?? [] as $module)
    @foreach ($menus as $menu)
    @if ($module == $menu->module)
    <li class="{{ Request::is('*'.$menu->menu_slug.'*') ? 'active_nav' : '' }}"><a class="profile_nav" href="{{url('/backend') . '/' . $menu->menu_slug . '/' . strtolower($menu->module) }}">{{ ucwords($menu->menu_name) }}</a></li>
    @endif
    @endforeach
    @endforeach
   
    <li>

        <span style="cursor: pointer;" title="Preview">
            <a href="{{Route('menu.index')}}" class="btn btn-sm btn-dark">
                </i>Manage Menu
            </a>
        </span>
    </li>
    @endif
</ul>