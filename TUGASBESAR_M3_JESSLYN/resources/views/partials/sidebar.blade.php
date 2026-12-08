
<aside class="sidebar">
    <a class="brand" href="{{ url('/') }}">
        <span class="brand-mark">
            <svg viewBox="0 0 24 24" fill="none">
                <path d="m3.5 10 8.5-7 8.5 7v10.5h-17V10Z"
                    stroke="currentColor" stroke-width="1.8"
                    stroke-linejoin="round"/>
                <path d="M9 20.5v-7h6v7"
                    stroke="currentColor" stroke-width="1.8"/>
            </svg>
        </span>
        <span>
            <strong>ruang<span>kos</span></strong>
            <small>PROPERTY MANAGEMENT</small>
        </span>
    </a>

    <div class="sidebar-label">MENU UTAMA</div>

    <nav class="side-nav">
        <a class="nav-link {{ request()->getPathInfo() === '/' || request()->is('kos*') ? 'active' : '' }}"
           href="{{ url('/') }}">
            <span>⌂</span>
            <span>Master Kamar</span>
        </a>

        <a class="nav-link" href="#" onclick="return false;">
            <span>♙</span>
            <span>Data Penghuni</span>
        </a>

        <a class="nav-link" href="#" onclick="return false;">
            <span>▣</span>
            <span>Housekeeper</span>
        </a>

        <a class="nav-link" href="#" onclick="return false;">
            <span>◇</span>
            <span>Inventaris Aset</span>
        </a>
    </nav>

    <div class="sidebar-note">
        <span class="note-icon">✦</span>
        <strong>Kelola lebih mudah</strong>
        <p>Kelola kamar dan kebutuhan kos dalam satu tempat.</p>
    </div>

    <div class="sidebar-bottom">
        <div class="avatar">
            {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
        </div>

        <div class="user-meta">
            <strong>{{ auth()->user()->name }}</strong>
            <span>{{ ucfirst(auth()->user()->role) }}</span>
        </div>

        <form action="{{ url('/logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-button">
                Keluar
            </button>
        </form>
    </div>
</aside>
