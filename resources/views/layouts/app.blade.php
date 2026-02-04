<!doctype html>
<html lang="pt-PT" data-bs-theme="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="manifest" href="/manifest.webmanifest">
    <meta name="theme-color" content="#0b1220">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <title>@yield('title', 'ECO-ROTA')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link rel="apple-touch-icon" href="/pwa/icon-192.png">
    <style>
        :root {
            --brand: #0ea5e9;
            --brand2: #22c55e;
            --ink: #0b1220;
            --muted: #6b7280;
            --card: rgba(255, 255, 255, .92);
            --shadow: 0 10px 30px rgba(2, 6, 23, .08);
            --radius: 16px;

            --sb-w: 290px;
            --sb-w-collapsed: 88px;
        }

        [data-bs-theme="dark"] {
            --ink: #eef2ff;
            --card: rgba(17, 24, 39, .85);
            --shadow: 0 10px 30px rgba(0, 0, 0, .35);
        }

        <script>
            if ('serviceWorker' in navigator) {
                window.addEventListener('load', () => {
                    navigator.serviceWorker.register('/service-worker.js').catch(() => {});
                });
            }
        </script>body {
            background:
                radial-gradient(1000px 450px at 20% 0%, rgba(14, 165, 233, .16), transparent 55%),
                radial-gradient(900px 450px at 90% 10%, rgba(34, 197, 94, .14), transparent 55%),
                var(--bs-body-bg);
            min-height: 100vh;
        }

        .app-shell {
            display: flex;
            min-height: 100vh;
        }

        .app-sidebar {
            width: var(--sb-w);
            position: sticky;
            top: 0;
            height: 100vh;
            padding: 14px;
            background: var(--card);
            box-shadow: var(--shadow);
            border-right: 1px solid rgba(148, 163, 184, .25);
            transition: width .2s ease;
            z-index: 1040;
        }

        .app-sidebar.is-collapsed {
            width: var(--sb-w-collapsed);
        }

        .sb-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 12px;
            border-radius: 14px;
            background: linear-gradient(135deg, rgba(14, 165, 233, .18), rgba(34, 197, 94, .10));
            border: 1px solid rgba(148, 163, 184, .25);
        }

        .sb-brand .logo {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            background: rgba(14, 165, 233, .15);
            color: var(--brand);
            font-size: 22px;
        }

        .sb-title {
            line-height: 1.05
        }

        .sb-title b {
            display: block;
            color: var(--ink);
        }

        .sb-title small {
            color: var(--muted);
        }

        .sb-nav {
            margin-top: 14px;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .sb-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 12px;
            border-radius: 14px;
            text-decoration: none;
            color: var(--bs-body-color);
            border: 1px solid transparent;
        }

        .sb-link:hover {
            background: rgba(148, 163, 184, .10);
            border-color: rgba(148, 163, 184, .18);
        }

        .sb-link i {
            font-size: 20px;
            color: var(--muted);
        }

        .sb-link.active {
            background: rgba(14, 165, 233, .14);
            border-color: rgba(14, 165, 233, .28);
        }

        .sb-link.active i {
            color: var(--brand);
        }

        .app-sidebar.is-collapsed .sb-title,
        .app-sidebar.is-collapsed .sb-link span {
            display: none;
        }

        .app-sidebar.is-collapsed .sb-link {
            justify-content: center;
        }

        .sidebar-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(2, 6, 23, .35);
            z-index: 1039;
            display: none;
        }

        .sidebar-backdrop.show {
            display: block;
        }

        .app-main {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .app-topbar {
            position: sticky;
            top: 0;
            z-index: 1030;
            backdrop-filter: blur(10px);
            background: color-mix(in srgb, var(--bs-body-bg) 75%, transparent);
            border-bottom: 1px solid rgba(148, 163, 184, .20);
        }

        .topbar-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 14px;
            gap: 10px;
        }

        .tb-title b {
            display: block;
            font-size: 15px;
            color: var(--ink);
        }

        .tb-title small {
            color: var(--muted);
        }

        .app-content {
            padding: 14px;
        }

        .app-card {
            background: var(--card);
            border: 1px solid rgba(148, 163, 184, .22);
            box-shadow: var(--shadow);
            border-radius: var(--radius);
        }

        @media (max-width: 991.98px) {
            .app-sidebar {
                position: fixed;
                left: -110%;
                width: min(var(--sb-w), 92vw);
                height: 100vh;
                transition: left .2s ease;
            }

            .app-sidebar.is-open {
                left: 0;
            }
        }
    </style>

    @stack('styles')
</head>

<body>
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>
    @php
        use App\Support\Access;

        $r = request()->route()?->getName() ?? '';
        $u = auth()->user();
        $role = (string) ($u?->role ?? 'motorista');

        $is = fn($name) => $r === $name ? 'active' : '';
        $isStarts = fn($prefix) => str_starts_with($r, $prefix) ? 'active' : '';

        $canDashboard = $u && Access::can($role, 'dashboard');
        $canPontosRead = $u && Access::can($role, 'pontos_read');
        $canPontosManage = $u && Access::can($role, 'pontos_manage');
        $canUsersManage = $u && Access::can($role, 'users_manage');

        // futuros
        $canRotasRead = $u && Access::can($role, 'rotas_read');
        $canRotasManage = $u && Access::can($role, 'rotas_manage');
        $canRelatorios = $u && Access::can($role, 'relatorios_read');
    @endphp
    <div class="app-shell">
        <aside class="app-sidebar" id="appSidebar">
            <div class="sb-brand">
                <div class="logo"><i class='bx bxs-leaf'></i></div>
                <div class="sb-title">
                    <b>ECO-ROTA</b>
                    <small>Recolha inteligente</small>
                </div>
            </div>

            @php
                $r = request()->route()?->getName();
                $u = auth()->user();
                $role = (string) ($u?->role ?? 'motorista');
                $is = fn($name) => $r === $name ? 'active' : '';
            @endphp

            <nav class="sb-nav">
                {{-- DASHBOARD --}}
                @if ($canDashboard)
                    <a class="sb-link {{ $is('dashboard') }}" href="{{ route('dashboard') }}">
                        <i class='bx bxs-dashboard'></i><span>Dashboard</span>
                    </a>
                @endif

                {{-- PONTOS --}}
                @if ($canPontosRead)
                    <a class="sb-link {{ $isStarts('pontos.') }}" href="{{ route('pontos.index') }}">
                        <i class='bx bxs-map-pin'></i><span>Pontos</span>
                    </a>
                @endif

                {{-- BAIRROS (gestão) --}}
                @if ($canPontosManage)
                    <a class="sb-link {{ $isStarts('bairros.') }}" href="{{ route('bairros.index') }}">
                        <i class='bx bxs-buildings'></i><span>Bairros</span>
                    </a>
                @endif

                {{-- UTILIZADORES (admin) --}}
                @if ($canUsersManage)
                    <a class="sb-link {{ $isStarts('admin.users.') }}" href="{{ route('users.index') }}">
                        <i class='bx bxs-user-detail'></i><span>Utilizadores</span>
                    </a>
                @endif

                {{-- ROTAS (módulo 3) --}}
                @if ($u && Access::can($role, 'rotas_manage'))
                    <a class="sb-link {{ $isStarts('rotas.') }}" href="{{ route('rotas.index') }}">
                      <i class="bx bx-arrow-big-right-line"> </i><span>Rotas</span>
                    </a>
                @endif

                {{-- MINHAS ROTAS (Motorista) --}}
                @if (auth()->check() && \App\Support\Access::can((string) auth()->user()->role, 'rotas_execute'))
                    <a class="sb-link {{ str_starts_with(request()->route()?->getName() ?? '', 'motorista.rotas.') ? 'active' : '' }}"
                        href="{{ route('motorista.rotas.index') }}">
                        <i class='bx bxs-truck'></i><span>Minhas Rotas</span>
                    </a>
                @endif
                @if ($u && \App\Support\Access::can($role, 'relatorios_read'))
                    <a class="sb-link {{ str_starts_with($r, 'relatorios.') ? 'active' : '' }}"
                        href="{{ route('relatorios.index') }}">
                        <i class='bx bxs-report'></i><span>Relatórios</span>
                    </a>
                @endif
                <a class="btn btn-primary" href="{{ route('exports.relatorios.pdf', request()->query()) }}">
                    <i class='bx bxs-file-pdf'></i> Exportar PDF
                </a>
            </nav>

            <div class="mt-auto pt-3">
                <div class="app-card p-3">
                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-circle d-grid place-items-center"
                            style="width:38px;height:38px;background:rgba(14,165,233,.14);">
                            <i class='bx bxs-user'></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="fw-semibold text-truncate">{{ $u?->name ?? '—' }}</div>
                            <small class="text-secondary text-truncate d-block">{{ strtoupper($role) }}</small>
                        </div>
                    </div>
                    <form class="mt-3" method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-outline-secondary w-100">
                            <i class='bx bx-log-out'></i> Sair
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <main class="app-main">
            <div class="app-topbar">
                <div class="topbar-inner">
                    <div class="d-flex align-items-center gap-2">
                        <button class="btn btn-light border d-lg-none" id="btnSidebarOpen">
                            <i class='bx bx-menu'></i>
                        </button>

                        <button class="btn btn-light border d-none d-lg-inline-flex" id="btnSidebarCollapseTop">
                            <i class='bx bx-chevrons-left'></i>
                        </button>

                        <div class="tb-title">
                            <b>@yield('page_title', 'ECO-ROTA')</b>
                            <small>@yield('page_subtitle', 'Painel de controlo')</small>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-2">
                        <button class="btn btn-light border" id="btnTheme">
                            <i class='bx bx-moon'></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="app-content">
                @if (session('success'))
                    <div class="alert alert-success app-card p-3">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger app-card p-3">{{ session('error') }}</div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function() {
            const sidebar = document.getElementById('appSidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            const btnOpen = document.getElementById('btnSidebarOpen');
            const btnCollapse = document.getElementById('btnSidebarCollapseTop');
            const btnTheme = document.getElementById('btnTheme');

            const KEY = 'ecorota.sidebar.collapsed';
            const KEY_THEME = 'ecorota.theme';

            function openMobile() {
                sidebar.classList.add('is-open');
                backdrop.classList.add('show');
            }

            function closeMobile() {
                sidebar.classList.remove('is-open');
                backdrop.classList.remove('show');
            }

            btnOpen?.addEventListener('click', openMobile);
            backdrop?.addEventListener('click', closeMobile);

            // Desktop collapse
            function setCollapsed(v) {
                if (v) {
                    sidebar.classList.add('is-collapsed');
                    btnCollapse?.querySelector('i')?.classList.replace('bx-chevrons-left', 'bx-chevrons-right');
                } else {
                    sidebar.classList.remove('is-collapsed');
                    btnCollapse?.querySelector('i')?.classList.replace('bx-chevrons-right', 'bx-chevrons-left');
                }
                localStorage.setItem(KEY, v ? '1' : '0');
            }
            if (window.matchMedia('(min-width: 992px)').matches) {
                setCollapsed(localStorage.getItem(KEY) === '1');
            }
            btnCollapse?.addEventListener('click', () => setCollapsed(!sidebar.classList.contains('is-collapsed')));

            // Theme toggle (light/dark)
            function applyTheme(t) {
                document.documentElement.setAttribute('data-bs-theme', t);
                const ico = btnTheme?.querySelector('i');
                if (ico) {
                    ico.className = (t === 'dark') ? 'bx bx-sun' : 'bx bx-moon';
                }
                localStorage.setItem(KEY_THEME, t);
            }
            applyTheme(localStorage.getItem(KEY_THEME) || 'light');
            btnTheme?.addEventListener('click', () => {
                const cur = document.documentElement.getAttribute('data-bs-theme') || 'light';
                applyTheme(cur === 'dark' ? 'light' : 'dark');
            });

            // Close sidebar on route click (mobile)
            sidebar.querySelectorAll('a.sb-link').forEach(a => {
                a.addEventListener('click', () => {
                    if (window.matchMedia('(max-width: 991.98px)').matches) closeMobile();
                });
            });
        })();
    </script>

    @stack('scripts')
</body>

</html>
