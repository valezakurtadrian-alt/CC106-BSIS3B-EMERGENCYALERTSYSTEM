<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ auth()->check() && auth()->user()->role === 'sender' ? 'BFP / Barangay — Group 3 Emergency Alert' : 'Recipient Portal — Group 3 Emergency Alert' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --bg-canvas: #eef2f6;
            --drawer-width: 270px;
            --dark-grad: linear-gradient(135deg, #090d16 0%, #111827 52%, #291218 100%);
            --drawer-grad: linear-gradient(180deg, #090d16 0%, #111827 56%, #261116 100%);
            --active-grad: linear-gradient(90deg, #7f1d1d 0%, #991b1b 100%);
        }

        body {
            background-color: var(--bg-canvas);
            background-image: radial-gradient(rgba(15, 23, 42, 0.045) 1px, transparent 1px);
            background-size: 22px 22px;
            color: #1e293b;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            overflow-x: hidden;
        }

        /* Top Bar with Subtle Alert Watermark Symbols */
        .app-header {
            background: var(--dark-grad);
            color: #f8fafc;
            border-bottom: 1px solid rgba(255, 255, 255, 0.09);
            box-shadow: 0 8px 24px rgba(2, 6, 23, 0.28);
            position: sticky;
            top: 0;
            z-index: 1020;
            overflow: hidden;
        }

        .app-header::after {
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            height: 2px;
            background: linear-gradient(90deg, #7f1d1d 0%, #b45309 50%, #334155 100%);
            opacity: 0.85;
        }

        .header-watermark {
            position: absolute;
            inset: 0;
            pointer-events: none;
            overflow: hidden;
            opacity: 0.06;
            color: #ffffff;
        }

        .header-watermark i {
            position: absolute;
            font-size: 3.2rem;
        }

        .menu-trigger-btn {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.07);
            border: 1px solid rgba(255, 255, 255, 0.16);
            color: #f1f5f9;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.28rem;
            transition: transform 0.15s ease, background 0.18s ease, border-color 0.18s ease;
        }

        .menu-trigger-btn:hover,
        .menu-trigger-btn:focus {
            background: linear-gradient(135deg, #7f1d1d 0%, #991b1b 100%);
            border-color: rgba(248, 113, 113, 0.35);
            color: #ffffff;
            transform: scale(1.03);
        }

        .brand-badge {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: linear-gradient(135deg, rgba(153, 27, 27, 0.45), rgba(30, 41, 59, 0.65));
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: #fca5a5;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.05rem;
            flex-shrink: 0;
        }

        /* Slide-Out Navigation Drawer */
        .nav-drawer {
            width: var(--drawer-width) !important;
            background: var(--drawer-grad);
            color: #f8fafc;
            border-right: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 12px 0 36px rgba(2, 6, 23, 0.5);
            overflow: hidden;
        }

        .drawer-watermark {
            position: absolute;
            right: -18px;
            bottom: 95px;
            font-size: 8.5rem;
            color: #ffffff;
            opacity: 0.035;
            pointer-events: none;
            transform: rotate(-14deg);
        }

        .drawer-section-label {
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.09em;
            color: rgba(255, 255, 255, 0.42);
            padding: 0.5rem 0.5rem 0.35rem;
        }

        .drawer-link {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            padding: 0.65rem 0.85rem;
            margin-bottom: 0.32rem;
            border-radius: 10px;
            color: rgba(226, 232, 240, 0.82);
            text-decoration: none;
            font-size: 0.89rem;
            font-weight: 500;
            transition: transform 0.15s ease, background 0.18s ease, color 0.15s ease;
        }

        .drawer-link:hover {
            background: rgba(255, 255, 255, 0.08);
            color: #ffffff;
            transform: translateX(3px);
        }

        .drawer-link.active {
            background: var(--active-grad);
            border: 1px solid rgba(248, 113, 113, 0.25);
            color: #ffffff;
            font-weight: 600;
            box-shadow: 0 6px 16px rgba(127, 29, 29, 0.42);
        }

        .mode-pill {
            background: rgba(15, 23, 42, 0.72);
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 999px;
            padding: 0.3rem 0.72rem;
            font-size: 0.75rem;
            color: #cbd5e1;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            white-space: nowrap;
        }

        .btn-ping-grad {
            background: linear-gradient(90deg, #7f1d1d 0%, #9a3412 100%);
            border: 1px solid rgba(248, 113, 113, 0.25);
            color: #f8fafc;
            font-size: 0.81rem;
            font-weight: 600;
            border-radius: 9px;
            padding: 0.48rem 0.75rem;
            transition: transform 0.15s ease, filter 0.15s ease;
        }

        .btn-ping-grad:hover,
        .btn-ping-grad:focus {
            color: #ffffff;
            filter: brightness(1.12);
            transform: translateY(-1px);
        }

        .btn-logout-clean {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.18);
            color: #e2e8f0;
            font-size: 0.81rem;
            font-weight: 500;
            border-radius: 9px;
            padding: 0.48rem 0.75rem;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .btn-logout-clean:hover {
            background: rgba(153, 27, 27, 0.32);
            border-color: rgba(248, 113, 113, 0.4);
            color: #ffffff;
        }

        .card {
            border: 1px solid rgba(15, 23, 42, 0.07);
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 22px rgba(15, 23, 42, 0.07);
        }

        .card-header {
            background: transparent;
            border-bottom: 1px solid rgba(15, 23, 42, 0.06);
            font-weight: 600;
        }

        .table th {
            font-size: 0.76rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748b;
            background-color: #f8fafc;
            white-space: nowrap;
        }

        .btn {
            white-space: nowrap;
        }

        .status-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            display: inline-block;
            background-color: #10b981;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.22);
            animation: pulseDot 2.2s infinite;
        }

        @keyframes pulseDot {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.2); opacity: 0.7; }
        }
    </style>
</head>
<body>

    {{-- Top Bar with 3-Line Menu Button & Alert Background Watermarks --}}
    <header class="app-header px-3 px-md-4 py-2 d-flex justify-content-between align-items-center">
        <div class="header-watermark" aria-hidden="true">
            <i class="bi bi-exclamation-triangle" style="left: 22%; top: -10px; transform: rotate(-15deg);"></i>
            <i class="bi bi-broadcast" style="left: 52%; top: -8px; transform: rotate(10deg);"></i>
            <i class="bi bi-shield-exclamation" style="right: 16%; top: -10px; transform: rotate(-12deg);"></i>
        </div>

        <div class="d-flex align-items-center gap-3 position-relative">
            <button
                class="menu-trigger-btn"
                type="button"
                data-bs-toggle="offcanvas"
                data-bs-target="#navDrawer"
                aria-controls="navDrawer"
                aria-label="Open navigation menu"
                title="Open Menu"
            >
                <i class="bi bi-list"></i>
            </button>

            <a href="{{ route('dashboard') }}" class="text-decoration-none text-white d-flex align-items-center gap-2">
                <span class="brand-badge">
                    <i class="bi bi-broadcast-pin"></i>
                </span>
                <div class="lh-sm">
                    <div class="fw-bold small">
                        {{ auth()->check() && auth()->user()->role === 'sender' ? 'BFP / Barangay' : 'Recipient Portal' }}
                    </div>
                    <small class="text-white-50 d-none d-sm-inline" style="font-size: 0.72rem;">Emergency Alert</small>
                </div>
            </a>
        </div>

        <div class="d-flex align-items-center gap-2 position-relative">
            <span class="mode-pill">
                <span class="status-dot"></span>
                <span>Local Mode</span>
            </span>
        </div>
    </header>

    {{-- Collapsible Slide-Out Navigation Drawer --}}
    <div class="offcanvas offcanvas-start nav-drawer text-white" tabindex="-1" id="navDrawer" aria-labelledby="navDrawerLabel">
        <i class="bi bi-broadcast-pin drawer-watermark" aria-hidden="true"></i>

        <div class="offcanvas-header border-bottom border-white border-opacity-10 py-3 position-relative">
            <div class="d-flex align-items-center gap-2" id="navDrawerLabel">
                <span class="brand-badge">
                    <i class="bi bi-broadcast-pin"></i>
                </span>
                <div class="lh-sm">
                    <div class="fw-bold small">
                        {{ auth()->check() && auth()->user()->role === 'sender' ? 'BFP / Barangay' : 'Recipient Portal' }}
                    </div>
                    <small class="text-white-50" style="font-size: 0.7rem;">Group 3 Menu</small>
                </div>
            </div>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>

        <div class="offcanvas-body d-flex flex-column justify-content-between p-3 position-relative">
            <div>
                <div class="drawer-section-label">Navigation</div>
                <nav>
                    <a href="{{ route('dashboard') }}" class="drawer-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="bi bi-grid-1x2-fill"></i>
                        <span>Dashboard</span>
                    </a>

                    @if(auth()->check() && auth()->user()->role === 'sender')
                        <a href="{{ route('sender.alerts.index') }}" class="drawer-link {{ request()->routeIs('sender.alerts.*') ? 'active' : '' }}">
                            <i class="bi bi-bell-fill"></i>
                            <span>Alerts</span>
                        </a>
                        <a href="{{ route('sender.users.index') }}" class="drawer-link {{ request()->routeIs('sender.users.*') ? 'active' : '' }}">
                            <i class="bi bi-people-fill"></i>
                            <span>Accounts</span>
                        </a>
                    @elseif(auth()->check() && auth()->user()->role === 'recipient')
                        <a href="{{ route('recipient.alerts.index') }}" class="drawer-link {{ request()->routeIs('recipient.alerts.*') ? 'active' : '' }}">
                            <i class="bi bi-megaphone-fill"></i>
                            <span>Advisories</span>
                        </a>
                    @endif
                </nav>
            </div>

            <div class="pt-3 border-top border-white border-opacity-10">
                @auth
                    <div class="d-flex align-items-center gap-2 mb-3 px-1">
                        <i class="bi bi-person-circle text-secondary fs-5"></i>
                        <div class="text-truncate">
                            <div class="small fw-semibold text-white text-truncate">{{ auth()->user()->name }}</div>
                            <div class="text-white-50 text-uppercase" style="font-size: 0.68rem;">{{ auth()->user()->role }}</div>
                        </div>
                    </div>
                @endauth

                <div class="d-grid gap-2">
                    <button type="button" class="btn btn-ping-grad w-100" id="quickStatusBtn">
                        <i class="bi bi-lightning-charge-fill me-1"></i> Ping System
                    </button>

                    @auth
                        <form method="POST" action="{{ route('logout') }}" class="m-0 logout-form">
                            @csrf
                            <button type="submit" class="btn btn-logout-clean w-100">
                                <i class="bi bi-box-arrow-right me-1"></i> Log Out
                            </button>
                        </form>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    {{-- Full-Width Main Content --}}
    <main class="container-fluid px-3 px-md-4 py-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @yield('content')
    </main>

    {{-- System Ping Toast --}}
    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        <div id="systemToast" class="toast align-items-center text-bg-dark border-0 shadow-lg" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body d-flex align-items-center gap-2" id="systemToastBody">
                    <i class="bi bi-shield-check text-success fs-5"></i>
                    <span>Simulated local emergency alert system is online.</span>
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof bootstrap === 'undefined') return;

            const toastEl = document.getElementById('systemToast');
            const toastBody = document.getElementById('systemToastBody');
            const pingBtn = document.getElementById('quickStatusBtn');

            if (pingBtn && toastEl && toastBody) {
                pingBtn.addEventListener('click', function () {
                    const toast = new bootstrap.Toast(toastEl, { delay: 3200 });
                    const now = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', second: '2-digit' });
                    toastBody.innerHTML = '<i class="bi bi-shield-check text-success fs-5"></i><span>Group 3 Alert System active at ' + now + ' (Local Mode).</span>';
                    toast.show();
                });
            }

            document.querySelectorAll('.logout-form').forEach(function (form) {
                form.addEventListener('submit', function (e) {
                    if (!confirm('Are you sure you want to log out of your session?')) {
                        e.preventDefault();
                    }
                });
            });

            document.querySelectorAll('table').forEach(function (table) {
                if (!table.parentElement.classList.contains('table-responsive')) {
                    const wrapper = document.createElement('div');
                    wrapper.className = 'table-responsive';
                    table.parentNode.insertBefore(wrapper, table);
                    wrapper.appendChild(table);
                }
                table.classList.add('table', 'table-hover', 'align-middle', 'mb-0');
            });
        });
    </script>
</body>
</html>