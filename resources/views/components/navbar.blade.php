<nav class="navbar">
        <div class="logo">MyWebsite</div>

        <ul class="nav-links">
            <li>
                <a href="{{ route('halo') }}"
                   class="{{ request()->routeIs('halo') ? 'active' : '' }}">
                   Home
                </a>
            </li>

            <li>
                <a href="{{ route('beranda') }}"
                   class="{{ request()->routeIs('beranda') ? 'active' : '' }}">
                   Beranda
                </a>
            </li>

            <li>
                <a href="{{ route('tentangsaya') }}"
                   class="{{ request()->routeIs('tentangsaya') ? 'active' : '' }}">
                   TentangSaya
                </a>
            </li>

            <li>
                <a href="{{ route('portofolio') }}"
                   class="{{ request()->routeIs('portofolio') ? 'active' : '' }}">
                   Portofolio
                </a>
            </li>

            <li>
                <a href="{{ route('skill') }}"
                   class="{{ request()->routeIs('skill') ? 'active' : '' }}">
                   Skill
                </a>
            </li>

            <li>
                <a href="{{ route('kontak') }}"
                   class="{{ request()->routeIs('kontak') ? 'active' : '' }}">
                   Kontak
                </a>
            </li>
        </ul>
    </nav>