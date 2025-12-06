<ul class="nav flex-column">
    <li>
        <a href="{{ route('warga.dashboard') }}" class="{{ request()->routeIs('warga.dashboard') ? 'active' : '' }}">
            📊 Dashboard
        </a>
    </li>
    <li>
        <a href="{{ route('warga.ajuan.pilih') }}" class="{{ request()->routeIs('warga.ajuan.*') ? 'active' : '' }}">
            📝 Ajukan Surat
        </a>
    </li>
    <li>
        <a href="{{ route('dashboard') }}">
            🏠 Beranda
        </a>
    </li>
</ul>