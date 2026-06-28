<nav class="app-nav" id="main-nav">

    <!-- Logo -->
    <a href="{{ route('dashboard') }}" class="app-nav-logo">
        <x-application-logo class="block h-8 w-auto" />
        <span class="app-nav-logo-text">{{ str_replace('_', ' ', config('app.name', 'App')) }}</span>
    </a>

    <!-- Desktop nav links -->
    <div class="app-nav-links">
        <a href="{{ route('dashboard') }}"
           class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
           Dashboard
        </a>
        <a href="{{ route('expenses.index') }}" 
        class="nav-link {{ request()->routeIs('expenses*') ? 'active' : '' }}">
           Expenses
        </a>
        <a href="{{ route('reports.index') }}" 
        class="nav-link {{ request()->routeIs('reports*') ? 'active' : '' }}">
           Reports
        </a>
    </div>

    <!-- Right side -->
    <div class="app-nav-right">

        <!-- User dropdown (desktop) -->
        <div class="nav-dropdown" id="user-dropdown">
            <button class="nav-user-btn" onclick="toggleDropdown()" type="button" aria-expanded="false" aria-haspopup="true">
                <span class="nav-user-avatar">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </span>
                <span>{{ Auth::user()->name }}</span>
                <svg width="12" height="12" viewBox="0 0 20 20" fill="currentColor" style="opacity:.5">
                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                </svg>
            </button>

            <div class="nav-dropdown-menu" role="menu">
                <a href="{{ route('profile.edit') }}" class="nav-dropdown-item">
                    Profile
                </a>
                <hr class="nav-dropdown-divider">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="nav-dropdown-item" style="color: var(--danger);">
                        Log out
                    </button>
                </form>
            </div>
        </div>

        <!-- Hamburger (mobile) -->
        <button class="nav-hamburger" onclick="toggleMobileNav()" type="button" aria-label="Menu">
            <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path id="hamburger-open"  stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                <path id="hamburger-close" stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" style="display:none"/>
            </svg>
        </button>

    </div>
</nav>

<!-- Mobile menu -->
<div class="mobile-nav" id="mobile-nav" role="navigation">
    <p class="mobile-nav-meta">{{ Auth::user()->name }} · {{ Auth::user()->email }}</p>
    <hr class="mobile-nav-divider">
    <a href="{{ route('dashboard') }}"
       class="mobile-nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        Dashboard
    </a>
    <a href="{{ route('profile.edit') }}" class="mobile-nav-item">Profile</a>
    <hr class="mobile-nav-divider">
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="mobile-nav-item" style="background:none;border:none;width:100%;text-align:left;cursor:pointer;font-family:inherit;color:var(--danger);">
            Log out
        </button>
    </form>
</div>

<script>
function toggleDropdown() {
    const dd = document.getElementById('user-dropdown');
    dd.classList.toggle('open');
}
// Close when clicking outside
document.addEventListener('click', function(e) {
    const dd = document.getElementById('user-dropdown');
    if (dd && !dd.contains(e.target)) dd.classList.remove('open');
});

function toggleMobileNav() {
    const nav = document.getElementById('mobile-nav');
    const open = document.getElementById('hamburger-open');
    const close = document.getElementById('hamburger-close');
    nav.classList.toggle('open');
    open.style.display  = nav.classList.contains('open') ? 'none'  : 'block';
    close.style.display = nav.classList.contains('open') ? 'block' : 'none';
}
</script>