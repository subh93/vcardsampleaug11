<style>
    .nav-link {
        color: black;
        text-decoration: none;
    }

    .nav-link.active {
        color: blue;
    }
</style>
<div class="bg-white" style="display: flex; justify-content:space-between; align-items:center">
    <div>
        <ul class="nav">
            @if(Request::routeIs('upload-card'))
            <li class="nav-item">
                <span class="nav-link {{ Request::routeIs('upload-card') ? 'active' : '' }}" style="{{ Request::routeIs('upload-card') ? 'background-color: blue; color:white; ' : '' }}">Upload-Card</span>
            </li>
            @endif
            @if(Request::routeIs('show-card'))
            <li class="nav-item">
                <span class="nav-link {{ Request::routeIs('upload-card') ? 'active' : '' }}" style="{{ Request::routeIs('upload-card') ? 'background-color: blue; color:white; ' : '' }}">Upload-Card</span>
            </li>
            <li class="nav-item" >
                <span class="nav-link {{ Request::routeIs('show-card') ? 'active' : '' }}" style="{{ Request::routeIs('show-card') ? 'background-color: blue;color:white;' : '' }}">Save-Card</span>
            </li>
            @endif
            @if(Request::routeIs('meeting-notes'))
            <li class="nav-item">
                <span class="nav-link {{ Request::routeIs('upload-card') ? 'active' : '' }}" style="{{ Request::routeIs('upload-card') ? 'background-color: blue; color:white; ' : '' }}">Upload-Card</span>
            </li>
            <li class="nav-item" >
                <span class="nav-link {{ Request::routeIs('show-card') ? 'active' : '' }}" style="{{ Request::routeIs('show-card') ? 'background-color: blue;color:white;' : '' }}">Save-Card</span>
            </li>
            <li class="nav-item" >
                <span class="nav-link {{ Request::routeIs('meeting-notes') ? 'active' : '' }}" style="{{ Request::routeIs('meeting-notes') ? 'background-color: blue; color:white;' : '' }}">Meeting-Note</span>
            </li>
            @endif
            @if(Request::routeIs('time'))
            <li class="nav-item">
                <span class="nav-link {{ Request::routeIs('upload-card') ? 'active' : '' }}" style="{{ Request::routeIs('upload-card') ? 'background-color: blue; color:white; ' : '' }}">Upload-Card</span>
            </li>
            <li class="nav-item" >
                <span class="nav-link {{ Request::routeIs('show-card') ? 'active' : '' }}" style="{{ Request::routeIs('show-card') ? 'background-color: blue;color:white;' : '' }}">Save-Card</span>
            </li>
            <li class="nav-item" >
                <span class="nav-link {{ Request::routeIs('meeting-notes') ? 'active' : '' }}" style="{{ Request::routeIs('meeting-notes') ? 'background-color: blue; color:white;' : '' }}">Meeting-Note</span>
            </li>
            <li class="nav-item" >
                <span class="nav-link {{ Request::routeIs('time') ? 'active' : '' }}" style="{{ Request::routeIs('time') ? 'background-color: blue; color:white;' : '' }}">Meeting Date&Time</span>
            </li>
            @endif
        </ul>

    </div>
    <div>

    </div>
</div>