<aside class="sidebar" id="sidebar">

    {{-- BRAND --}}
    <a class="brand" href="{{ route('dashboard') }}">

        <span class="brand-mark">📚</span>

        <span>
            <strong>LibraFlow</strong>
            <small>Library Management</small>
        </span>

    </a>

    <div class="nav-label">
        Workspace
    </div>

    {{-- NAVIGATION --}}
    <nav class="nav-links">

        {{-- DASHBOARD --}}
        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
           href="{{ route('dashboard') }}">

            <span class="nav-icon">⌂</span>
            Dashboard

        </a>

        {{-- BOOKS --}}
        <a class="nav-link {{ request()->routeIs('books.*') ? 'active' : '' }}"
           href="{{ route('books.index') }}">

            <span class="nav-icon">▤</span>
            Books

        </a>

        {{-- CATEGORIES --}}
        @if(auth()->user()->isAdmin())

            <a class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}"
               href="{{ route('categories.index') }}">

                <span class="nav-icon">◇</span>
                Categories

            </a>

        @endif

        {{-- MEMBERS --}}
        <a class="nav-link {{ request()->routeIs('borrowers.*') ? 'active' : '' }}"
           href="{{ route('borrowers.index') }}">

            <span class="nav-icon">♙</span>
            Members

        </a>

        {{-- BORROWINGS --}}
        <a class="nav-link {{ request()->routeIs('borrowings.*') ? 'active' : '' }}"
           href="{{ route('borrowings.index') }}">

            <span class="nav-icon">⇄</span>
            Borrowings

        </a>

        {{-- REGISTER LIBRARIAN --}}
        @can('create', \App\Models\User::class)

            @if(\Illuminate\Support\Facades\Route::has('register'))

                <a class="nav-link {{ request()->routeIs('register*') ? 'active' : '' }}"
                   href="{{ route('register') }}">

                    <span class="nav-icon">⊕</span>
                    Register Librarian

                </a>

            @endif

        @endcan

        {{-- MANAGE USERS --}}
        @can('viewAny', \App\Models\User::class)

            @if(\Illuminate\Support\Facades\Route::has('accounts.index'))

                <a class="nav-link {{ request()->routeIs('accounts.*') ? 'active' : '' }}"
                   href="{{ route('accounts.index') }}">

                    <span class="nav-icon">♙</span>
                    Manage Users

                </a>

            @endif

        @endcan

        {{-- LIBRARY REPORTS --}}
        @if(auth()->user()->isAdmin() && \Illuminate\Support\Facades\Route::has('reports.index'))

            <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}"
               href="{{ route('reports.index') }}">

                <span class="nav-icon">▥</span>
                Library Reports

            </a>

        @endif

        {{-- MY PROFILE --}}
        @if(\Illuminate\Support\Facades\Route::has('profile.index'))

            <a class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}"
               href="{{ route('profile.index') }}">

                <span class="nav-icon">⚙</span>
                My Profile

            </a>

        @endif

    </nav>

    {{-- LOGOUT --}}
    <div class="sidebar-bottom">

        <form method="POST" action="{{ route('logout') }}">

            @csrf

            <button type="submit" class="nav-link logout-btn">

                <span class="nav-icon">↪</span>
                Sign out

            </button>

        </form>

    </div>

</aside>
