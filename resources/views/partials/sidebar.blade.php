<div class="sidebar">
    <div class="logo">
        <h2><i class="fas fa-heart"></i> AdminKu</h2>
        <p>Sistem Manajemen</p>
    </div>

    <ul class="nav-links">
        <li>
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fas fa-home"></i> Beranda
            </a>
        </li>
        <li>
            <a href="{{ route('pegawai.index') }}" class="{{ request()->routeIs('pegawai.*') ? 'active' : '' }}">
                <i class="fas fa-users"></i> Pegawai
            </a>
        </li>

        <li>
            <a href="{{ route('profile.index') }}" class="{{ request()->routeIs('profile.*') ? 'active' : '' }}">
                <i class="fas fa-user-circle"></i> Profil
            </a>
        </li>
    </ul>

    @php
        $sidebar_user = \App\Models\User::where('username', session('username'))->first();
    @endphp
    <div class="user-info">
        <div class="user-avatar overflow-hidden">
            @if($sidebar_user && $sidebar_user->foto && file_exists(public_path('assets/img/users/' . $sidebar_user->foto)))
                <img src="{{ asset('assets/img/users/' . $sidebar_user->foto) }}" class="w-100 h-100 object-fit-cover">
            @else
                <i class="fas fa-user"></i>
            @endif
        </div>
        <div class="user-details-mini">
            @if(session('admin_logged_in'))
                <h4>{{ session('username') }}</h4>
                <p>Administrator</p>
            @else
                <h4>Tamu</h4>
                <p>Pengunjung</p>
            @endif
        </div>
        <form action="{{ route('logout') }}" method="POST" id="logout-mini-form" class="d-none">
            @csrf
        </form>
        <a href="#" onclick="event.preventDefault(); document.getElementById('logout-mini-form').submit();"
            class="user-logout-mini" title="Keluar">
            <i class="fas fa-sign-out-alt"></i>
        </a>
    </div>
</div>