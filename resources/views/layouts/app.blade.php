
<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $brandName ?? 'Festiva' }} — Event Management</title>

    @if (!empty($brandLogoUrl))
        <link rel="icon" href="{{ $brandLogoUrl }}">
    @endif

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet"
    >

    <link
        href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css"
        rel="stylesheet"
    >

    <style>
        :root {
            --page: #f7f7fb;
            --ink: #25233a;
            --card: #fff;
            --muted: #6c757d;
            --line: #ece8f2;

            --event-pattern: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='240' height='240' viewBox='0 0 240 240'%3E%3Cg fill='none' stroke='%23703b91' stroke-width='1.5' stroke-linecap='round' stroke-linejoin='round' opacity='.1'%3E%3Cpath d='M28 31l5 11m-11-5 11-5m-3 74 7 5m-7 0 7-5'/%3E%3Cpath d='M166 28h28v25h-28zM173 23v10m14-10v10m-14 10h14'/%3E%3Cpath d='M44 157c11-16 29-16 40 0-2 15-13 25-20 25s-18-10-20-25zM64 157v25m-15-16 5 5m25-5-5 5'/%3E%3Cpath d='M155 153h28v35h-28zM162 162h14m-14 8h14m-14 8h9'/%3E%3Cpath d='M117 86l6 13m-12-6 13-6'/%3E%3C/g%3E%3C/svg%3E");
        }

        html[data-theme="dark"] {
            --page: #15121d;
            --ink: #f2edf7;
            --card: #211c2c;
            --muted: #b9afc6;
            --line: #3c334b;

            --event-pattern: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='240' height='240' viewBox='0 0 240 240'%3E%3Cg fill='none' stroke='%23e6b6f1' stroke-width='1.5' stroke-linecap='round' stroke-linejoin='round' opacity='.12'%3E%3Cpath d='M28 31l5 11m-11-5 11-5m-3 74 7 5m-7 0 7-5'/%3E%3Cpath d='M166 28h28v25h-28zM173 23v10m14-10v10m-14 10h14'/%3E%3Cpath d='M44 157c11-16 29-16 40 0-2 15-13 25-20 25s-18-10-20-25zM64 157v25m-15-16 5 5m25-5-5 5'/%3E%3Cpath d='M155 153h28v35h-28zM162 162h14m-14 8h14m-14 8h9'/%3E%3Cpath d='M117 86l6 13m-12-6 13-6'/%3E%3C/g%3E%3C/svg%3E");
        }

        body.app-bg-pattern {
            background-color: var(--page);
            background-image: var(--event-pattern);
            background-repeat: repeat;
            background-attachment: fixed;
            color: var(--ink);
        }

        .brand {
            background: linear-gradient(125deg, #5b2d90, #e04b70);
        }
        .hero {
            background: linear-gradient(115deg, #47216e, #bd4167);
            color: #fff;
            border-radius: 24px;
        }

        .card {
            background: var(--card);
            color: var(--ink);
            border: 0;
            border-radius: 18px;
            box-shadow: 0 6px 24px #32205d19;
        }

        .table {
            --bs-table-bg: transparent;
            --bs-table-color: var(--ink);
            --bs-table-border-color: var(--line);
        }

        .text-muted {
            color: var(--muted) !important;
        }

        .form-control,
        .form-select,
        .input-group-text {
            background: var(--card);
            color: var(--ink);
            border-color: var(--line);
        }

        .nav-link {
            color: #e6dff4;
        }

        .nav-link:hover {
            color: #fff;
        }

        .select2-container {
            width: 100% !important;
        }

        .select2-selection {
            background: var(--card) !important;
            color: var(--ink) !important;
            border-color: var(--line) !important;
        }

        .brand-logo {
            height: 30px;
            max-width: 150px;
            object-fit: contain;
        }
        .dropdown-menu {
            background: var(--card);
            color: var(--ink);
            border: 1px solid var(--line);
            border-radius: 14px;
            box-shadow: 0 10px 30px #32205d26;
            padding: .4rem;
        }

        .dropdown-menu .dropdown-item {
            color: var(--ink);
            border-radius: 9px;
            padding: .5rem .75rem;
        }

        .dropdown-menu .dropdown-item:hover,
        .dropdown-menu .dropdown-item.active {
            background: var(--line);
            color: var(--ink);
        }

        .dropdown-menu .dropdown-divider {
            border-color: var(--line);
        }

        .nav-link.active {
            color: #fff;
            font-weight: 600;
        }
        @media (max-width: 767px) {
            body.app-bg-pattern {
                background-attachment: scroll;
            }
        }
    </style>
</head>

<body class="app-bg-pattern">

    {{-- Navigation --}}
    <nav class="navbar navbar-expand-lg brand px-3">
        <a
            class="navbar-brand text-white fw-bold d-flex align-items-center gap-2"
            href="{{ route('dashboard') }}"
        >
            @if (!empty($brandLogoUrl))
                <img
                    class="brand-logo"
                    src="{{ $brandLogoUrl }}"
                    alt="logo"
                >
            @else
                <span>✦</span>
            @endif

            <span>{{ $brandName ?? 'Festiva' }}</span>
        </a>

        <div class="navbar-nav ms-auto align-items-lg-center">
            <button
                id="theme-toggle"
                class="btn btn-sm btn-outline-light me-lg-2"
                type="button"
            >
                ◐
            </button>

            <a class="nav-link" href="{{ route('masters.index', 'games') }}">
                Games
            </a>

            <a class="nav-link" href="{{ route('masters.index', 'programs') }}">
                Programs
            </a>

            <a class="nav-link" href="{{ route('contributors.index') }}">
                Contributors
            </a>

            <a class="nav-link" href="{{ route('events.index') }}">
                Events
            </a>
            @php
                $unreadWebsiteMessages = \App\Models\SiteContactMessage::where('status', 'new')->count();
            @endphp

            <div class="nav-item dropdown">
                <a
                    class="nav-link dropdown-toggle {{ request()->routeIs('website.*') ? 'active' : '' }}"
                    href="#"
                    role="button"
                    data-bs-toggle="dropdown"
                    aria-expanded="false"
                >
                    <i class="bi bi-globe2"></i> Website

                    @if ($unreadWebsiteMessages > 0)
                        <span class="badge rounded-pill text-bg-danger">{{ $unreadWebsiteMessages }}</span>
                    @endif
                </a>

                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <a class="dropdown-item {{ request()->routeIs('website.content.*') ? 'active' : '' }}"
                           href="{{ route('website.content.edit') }}">
                            <i class="bi bi-pencil-square me-2"></i> Page content
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item {{ request()->routeIs('website.services.*') ? 'active' : '' }}"
                           href="{{ route('website.services.index') }}">
                            <i class="bi bi-stars me-2"></i> Services
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item {{ request()->routeIs('website.events.*') ? 'active' : '' }}"
                           href="{{ route('website.events.index') }}">
                            <i class="bi bi-images me-2"></i> Past events &amp; photos
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item {{ request()->routeIs('website.reviews.*') ? 'active' : '' }}"
                           href="{{ route('website.reviews.index') }}">
                            <i class="bi bi-star me-2"></i> Reviews
                        </a>
                    </li>

                    <li><hr class="dropdown-divider"></li>

                    <li>
                        <a class="dropdown-item d-flex justify-content-between align-items-center {{ request()->routeIs('website.messages.*') ? 'active' : '' }}"
                           href="{{ route('website.messages.index') }}">
                            <span><i class="bi bi-envelope me-2"></i> Messages &amp; replies</span>

                            @if ($unreadWebsiteMessages > 0)
                                <span class="badge rounded-pill text-bg-danger">{{ $unreadWebsiteMessages }}</span>
                            @endif
                        </a>
                    </li>

                    @if (config('site.public_url'))
                        <li>
                            <a class="dropdown-item" href="{{ config('site.public_url') }}" target="_blank" rel="noopener">
                                <i class="bi bi-box-arrow-up-right me-2"></i> Open the website
                            </a>
                        </li>
                    @endif
                </ul>
            </div>
            <a class="nav-link" href="{{ route('settings.edit') }}">
                Settings
            </a>

            <a class="nav-link" href="{{ route('profile.edit') }}">
                <i class="bi bi-person-circle"></i> Profile
            </a>

            <a class="nav-link" href="{{ route('logs.index') }}">
                Logs
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button class="btn btn-sm btn-outline-light ms-lg-2">
                    Sign out
                </button>
            </form>
        </div>
    </nav>

    {{-- Main Content --}}
    <main class="container py-4">

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @isset($event)
            @if (
                $event->budget?->total_budget !== null &&
                $event->grand_total > $event->budget->total_budget
            )
                <div class="alert alert-warning">
                    <strong>Budget cap exceeded.</strong>

                    This event is ₹{{ number_format($event->grand_total - $event->budget->total_budget, 2) }}
                    over the ₹{{ number_format($event->budget->total_budget, 2) }}
                    cap.
                </div>
            @endif
        @endisset

        @yield('content')

    </main>

    {{-- JavaScript Libraries --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Application Scripts --}}
    <script>
        $('.select2').select2();

        const html = document.documentElement;
        const themeToggle = document.getElementById('theme-toggle');
        const themeKey = 'festiva-theme';

        function setTheme(theme) {
            html.dataset.theme = theme;

            themeToggle.textContent = theme === 'dark'
                ? '☀'
                : '◐';
        }

        setTheme(localStorage.getItem(themeKey) || 'light');

        themeToggle.onclick = () => {
            const theme = html.dataset.theme === 'dark'
                ? 'light'
                : 'dark';

            localStorage.setItem(themeKey, theme);
            setTheme(theme);
        };
    </script>

</body>
</html>
