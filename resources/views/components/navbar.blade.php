<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="/">
            <i class="fas fa-graduation-cap me-2"></i>
            <span>Zafago</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('user') ? 'active' : '' }}" href="/user">
                        <i class="fas fa-users me-1"></i> List User
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('user/create') ? 'active' : '' }}" href="/user/create">
                        <i class="fas fa-user-plus me-1"></i> Tambah User
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('profile/*') ? 'active' : '' }}" href="/profile/zaky/2317051065/A">
                        <i class="fas fa-user-circle me-1"></i> Profile
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>