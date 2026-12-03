<header class="topbar">

    <div class="topbar-left">

        <button
            type="button"
            class="mobile-menu"
            id="mobileMenuButton"
            aria-label="Open navigation"
            aria-controls="sidebar"
            aria-expanded="false"
        >
            ☰
        </button>

        <span class="top-title">
            @yield('title', 'Library System')
        </span>

    </div>

    <div class="user-chip">

        <div class="user-details">

            <strong class="user-name">
                {{ auth()->user()->name }}
            </strong>

            <small class="role-badge {{ auth()->user()->isAdmin() ? 'role-admin' : 'role-librarian' }}">

                {{ auth()->user()->isAdmin() ? 'Administrator' : 'Librarian' }}

            </small>

        </div>

        <div class="avatar">
            {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
        </div>

    </div>

</header>
