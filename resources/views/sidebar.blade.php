<div class="sidebar">
    <ul class="menu">
        <li class="{{ request()->routeIs('home') ? 'active' : '' }}">
            <a href="{{ route('home') }}">Home</a>
        </li>
        <li class="{{ request()->routeIs('about') ? 'active' : '' }}">
            <a href="{{ route('about') }}">About</a>\
        </li>
        <li class="{{ request()->routeIs('*user*') ? 'active' : '' }}">
            <a href="{{ route('user-list') }}">User</a>
        </li>
    </ul>
</div>
