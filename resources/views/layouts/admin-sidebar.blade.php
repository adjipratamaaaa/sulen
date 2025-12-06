<ul class="nav flex-column">
    <li>
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            📊 Dashboard
        </a>
    </li>
    <li>
        <a href="{{ route('admin.surat.index') }}" class="{{ request()->routeIs('admin.surat.*') ? 'active' : '' }}">
            📋 Kelola Surat
        </a>
    </li>
    <li>
        <a href="{{ route('dashboard') }}">
            🏠 Beranda
        </a>
    </li>
</ul>