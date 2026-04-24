<nav class="navbar navbar-expand-lg navbar-dark shadow-sm custom-navbar">
    <div class="container">
        <div class="d-flex w-100 align-items-center justify-content-between">

            <!-- Brand -->
            <a class="navbar-brand fw-semibold me-4" href="{{ route('dashboard') }}">
                URL Shortener
            </a>

            <!-- Left Menu -->
            <ul class="navbar-nav flex-row align-items-center gap-3 me-auto">

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                       href="{{ route('dashboard') }}">
                        Dashboard
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('urls.index') ? 'active' : '' }}"
                       href="{{ route('urls.index') }}">
                        Short URLs
                    </a>
                </li>

                @if(auth()->user()->hasAnyRole(['SuperAdmin', 'Admin']))
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('invite.create') ? 'active' : '' }}"
                       href="{{ route('invite.create') }}">
                        Invite
                    </a>
                </li>
                @endif

                @if(auth()->user()->hasRole('SuperAdmin'))
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('companies*') ? 'active' : '' }}"
                       href="/companies">
                        Companies
                    </a>
                </li>
                @endif

            </ul>

            <!-- Right User Dropdown -->
            <ul class="navbar-nav align-items-center">
                <li class="nav-item dropdown user-dropdown position-relative">
                    <details class="user-dropdown-details">
                        <summary class="user-dropdown-trigger">
                            <span class="user-dropdown-name">{{ Auth::user()->name }}</span>
                            <span class="user-dropdown-chevron"></span>
                        </summary>

                        <ul class="dropdown-menu dropdown-menu-end user-dropdown-menu">
                            <li>
                                <a class="dropdown-item user-dropdown-item {{ request()->routeIs('profile.edit') ? 'active' : '' }}"
                                   href="{{ route('profile.edit') }}">
                                   <i class="bi bi-person"></i> 
                                   Profile
                                </a>
                            </li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="dropdown-item user-dropdown-item user-dropdown-item-danger" type="submit">
                                        <i class="bi bi-box-arrow-right"></i> 
                                    Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </details>
                </li>
            </ul>

        </div>
    </div>
</nav>

<style>
    .custom-navbar {
    background: rgba(33, 37, 41, 0.95);
    backdrop-filter: blur(6px);
}

/* Nav Links */
.navbar .nav-link {
    padding: 0.4rem 0.75rem;
    border-radius: 0.4rem;
    font-size: 0.9rem;
    color: rgba(255,255,255,0.85);
    transition: all 0.2s ease;
}

.navbar .nav-link:hover {
    background: rgba(255,255,255,0.12);
    color: #fff;
}

.navbar .nav-link.active {
    background: rgba(255,255,255,0.2);
    color: #fff;
    font-weight: 500;
}

/* User Dropdown */
.user-dropdown-details {
    position: relative;
}

.user-dropdown-trigger {
    list-style: none;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.35rem 0.75rem;
    border-radius: 999px;
    border: 1px solid rgba(255,255,255,0.28);
    color: rgba(255,255,255,0.95);
    font-size: 0.875rem;
    transition: all 0.2s ease;
}

.user-dropdown-trigger:hover {
    background: rgba(255,255,255,0.12);
}

.user-dropdown-trigger::-webkit-details-marker {
    display: none;
}

.user-dropdown-chevron {
    width: 0.5rem;
    height: 0.5rem;
    border-right: 2px solid currentColor;
    border-bottom: 2px solid currentColor;
    transform: rotate(45deg);
    transition: 0.2s;
}

.user-dropdown-details[open] .user-dropdown-chevron {
    transform: rotate(225deg);
}

/* Dropdown Menu */
.user-dropdown-menu {
    display: none;
    position: absolute;
    top: calc(100% + 8px);
    right: 0;
    min-width: 11rem;
    padding: 0.4rem;
    border-radius: 0.6rem;
    background: #fff;
    box-shadow: 0 10px 24px rgba(0,0,0,0.2);
}

.user-dropdown-details[open] .user-dropdown-menu {
    display: block;
}

.user-dropdown-item {
    border-radius: 0.4rem;
    padding: 0.5rem 0.7rem;
    font-size: 0.9rem;
}

.user-dropdown-item:hover {
    background: #f1f4f8;
}

.user-dropdown-item-danger {
    color: #dc3545;
}

.user-dropdown-item-danger:hover {
    background: #fff1f2;
}
</style>

<script>
document.addEventListener('click', function (event) {
    document.querySelectorAll('.user-dropdown-details[open]').forEach(function (dropdown) {
        if (!dropdown.contains(event.target)) {
            dropdown.removeAttribute('open');
        }
    });
});
</script>
