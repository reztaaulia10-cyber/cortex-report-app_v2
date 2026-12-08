<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') | Summary Report</title>

    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">

    <!-- Mazer Admin Dashboard (Bootstrap 5) via CDN -->
    <link rel="shortcut icon" href="https://cdn.jsdelivr.net/gh/zuramai/mazer@docs/demo/assets/compiled/svg/favicon.svg"
        type="image/x-icon">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/zuramai/mazer@docs/demo/assets/compiled/css/app.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/zuramai/mazer@docs/demo/assets/compiled/css/app-dark.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/zuramai/mazer@docs/demo/assets/compiled/css/iconly.css">

    <style>
        .ring-badge {
            font-size: .8rem;
        }

        .stats-icon {
            width: 45px;
            height: 45px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            color: #fff;
        }

        .stats-icon.blue {
            background: #4680ff;
        }

        .stats-icon.orange {
            background: #ffb64d;
        }

        .stats-icon.green {
            background: #2ed8b6;
        }

        .stats-icon.purple {
            background: #696cff;
        }

        .stats-icon.red {
            background: #ff5b5c;
        }

        .stats-icon.grey {
            background: #6c757d;
        }

        .activity-list li {
            margin-bottom: .5rem;
        }
    </style>

    @stack('css')
</head>

<body>
    <script src="https://cdn.jsdelivr.net/gh/zuramai/mazer@docs/demo/assets/static/js/initTheme.js"></script>

    <div id="app">
        <div id="sidebar" class="active">
            <div class="sidebar-wrapper active">
                <div class="sidebar-header position-relative">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="logo">
                            <a href="{{ route('dashboard') }}" class="text-decoration-none">
                                <i class="bi bi-shield-lock-fill fs-5 text-primary"></i>
                                <span class="fw-bold" style="font-size: 13px">Summary Report</span>
                            </a>
                        </div>
                        <div class="theme-toggle d-flex gap-2  align-items-center mt-2">
                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                aria-hidden="true" role="img" class="iconify iconify--system-uicons" width="20"
                                height="20" preserveAspectRatio="xMidYMid meet" viewBox="0 0 21 21">
                                <g fill="none" fill-rule="evenodd" stroke="currentColor" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path
                                        d="M10.5 14.5c2.219 0 4-1.763 4-3.982a4.003 4.003 0 0 0-4-4.018c-2.219 0-4 1.781-4 4c0 2.219 1.781 4 4 4zM4.136 4.136L5.55 5.55m9.9 9.9l1.414 1.414M1.5 10.5h2m14 0h2M4.135 16.863L5.55 15.45m9.899-9.9l1.414-1.415M10.5 19.5v-2m0-14v-2"
                                        opacity=".3"></path>
                                    <g transform="translate(-210 -1)">
                                        <path d="M220.5 2.5v2m6.5.5l-1.5 1.5"></path>
                                        <circle cx="220.5" cy="11.5" r="4"></circle>
                                        <path d="m214 5l1.5 1.5m5 14v-2m6.5-.5l-1.5-1.5M214 18l1.5-1.5m-4-5h2m14 0h2">
                                        </path>
                                    </g>
                                </g>
                            </svg>
                            <div class="form-check form-switch fs-6">
                                <input class="form-check-input  me-0" type="checkbox" id="toggle-dark"
                                    style="cursor: pointer">
                                <label class="form-check-label"></label>
                            </div>
                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                aria-hidden="true" role="img" class="iconify iconify--mdi" width="20"
                                height="20" preserveAspectRatio="xMidYMid meet" viewBox="0 0 24 24">
                                <path fill="currentColor"
                                    d="m17.75 4.09l-2.53 1.94l.91 3.06l-2.63-1.81l-2.63 1.81l.91-3.06l-2.53-1.94L12.44 4l1.06-3l1.06 3l3.19.09m3.5 6.91l-1.64 1.25l.59 1.98l-1.7-1.17l-1.7 1.17l.59-1.98L15.75 11l2.06-.05L18.5 9l.69 1.95l2.06.05m-2.28 4.95c.83-.08 1.72 1.1 1.19 1.85c-.32.45-.66.87-1.08 1.27C15.17 23 8.84 23 4.94 19.07c-3.91-3.9-3.91-10.24 0-14.14c.4-.4.82-.76 1.27-1.08c.75-.53 1.93.36 1.85 1.19c-.27 2.86.69 5.83 2.89 8.02a9.96 9.96 0 0 0 8.02 2.89m-1.64 2.02a12.08 12.08 0 0 1-7.8-3.47c-2.17-2.19-3.33-5-3.49-7.82c-2.81 3.14-2.7 7.96.31 10.98c3.02 3.01 7.84 3.12 10.98.31Z">
                                </path>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="sidebar-menu">
                    <ul class="menu">
                        <li class="sidebar-title">Menu</li>

                        <li class="sidebar-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <a href="{{ route('dashboard') }}" class="sidebar-link">
                                <i class="bi bi-speedometer2"></i>
                                <span>Dashboard</span>
                            </a>
                        </li>

                        <li class="sidebar-title">Data</li>

                        <li class="sidebar-item {{ request()->routeIs('employees.*') ? 'active' : '' }}">
                            <a href="{{ route('employees.index') }}" class="sidebar-link">
                                <i class="bi bi-people-fill"></i>
                                <span>List Engineer</span>
                            </a>
                        </li>

                        @if (auth()->user()->isAdmin())
                            <li class="sidebar-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
                                <a href="{{ route('users.index') }}" class="sidebar-link">
                                    <i class="bi bi-person-badge-fill"></i>
                                    <span>Daftar Login</span>
                                </a>
                            </li>
                        @endif

                        <li class="sidebar-title">Summary Report</li>

                        <li class="sidebar-item  has-sub">
                            <a href="#" class='sidebar-link'>
                                <i class="bi bi-diagram-3-fill"></i>
                                <span>Report Deploy Ring</span>
                            </a>

                            <ul class="submenu">
                                <li class="submenu-item  {{ request('ring') === 'R1' ? 'active' : '' }}">
                                    <a href="{{ route('reports.index', ['ring' => 'R1']) }}" class="sidebar-link">
                                        <span>Ring 1 (R1)</span>
                                    </a>
                                </li>

                                <li class="submenu-item {{ request('ring') === 'R2' ? 'active' : '' }}">
                                    <a href="{{ route('reports.index', ['ring' => 'R2']) }}" class="sidebar-link">
                                        <span>Ring 2 (R2)</span>
                                    </a>
                                </li>
                                <li class="submenu-item {{ request('ring') === 'R3' ? 'active' : '' }}">
                                    <a href="{{ route('reports.index', ['ring' => 'R3']) }}" class="sidebar-link">
                                        <span>Ring 3 (R3)</span>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <li
                            class="sidebar-item {{ request()->routeIs('reports.index') && !request('ring') ? 'active' : '' }}">
                            <a href="{{ route('reports.index') }}" class="sidebar-link">
                                <i class="bi bi-journal-text"></i>
                                <span>Semua Report</span>
                            </a>
                        </li>
                        <li class="sidebar-item {{ request()->routeIs('reports.create') ? 'active' : '' }}">
                            <a href="{{ route('reports.create') }}" class="sidebar-link">
                                <i class="bi bi-plus-circle-fill"></i>
                                <span>Tambah Report</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <button class="sidebar-toggler btn x"><i class="bi bi-x"></i></button>
            </div>
        </div>

        <div id="main">
            <header class="mb-3">
                <nav class="navbar navbar-expand navbar-light">
                    <a href="#" class="burger-btn d-block">
                        <i class="bi bi-justify fs-3"></i>
                    </a>

                    <div class="collapse navbar-collapse justify-content-end" id="navbarSupportedContent">
                        <div class="dropdown">
                            <a href="#" data-bs-toggle="dropdown" aria-expanded="false">
                                <div class="user-menu d-flex">
                                    <div class="user-name text-end me-3">
                                        <h6 class="mb-0 text-gray-600">{{ auth()->user()->name }}</h6>
                                        <p class="mb-0 text-sm text-gray-600">{{ ucfirst(auth()->user()->role) }}</p>
                                    </div>
                                    <div class="user-img d-flex align-items-center">
                                        <div class="avatar avatar-md">
                                            <img src="https://ui-avatars.com/api/?background=696cff&color=fff&name={{ urlencode(auth()->user()->name) }}"
                                                alt="{{ auth()->user()->name }}">
                                        </div>
                                    </div>
                                </div>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" style="min-width: 11rem;">
                                <li>
                                    <h6 class="dropdown-header">Hai, {{ explode(' ', auth()->user()->name)[0] }}!</h6>
                                </li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item">
                                            <i class="icon-mid bi bi-box-arrow-left me-2"></i> Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </nav>
            </header>

            <div class="page-heading">
                <div class="page-title">
                    <div class="row">
                        <div class="col-12 col-md-6 order-md-1 order-last">
                            <h3>@yield('title', 'Dashboard')</h3>
                        </div>
                        <div class="col-12 col-md-6 order-md-2 order-first">
                            <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">@yield('title', 'Dashboard')</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            <section class="section">
                @hasSection('actions')
                    <div class="d-flex justify-content-end flex-wrap gap-2 mb-3">
                        @yield('actions')
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-light-success alert-dismissible fade show" role="alert">
                        <div class="alert-body">
                            <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-light-danger alert-dismissible fade show" role="alert">
                        <div class="alert-body">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ session('error') }}
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </section>

            <footer>
                <div class="footer clearfix mb-0 text-muted">
                    <div class="float-start">
                        <p>{{ now()->year }} &copy; Summary Report</p>
                    </div>
                    <div class="float-end">
                        <p>Deployment Cortex XDR &mdash; AVIRO</p>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/gh/zuramai/mazer@docs/demo/assets/static/js/components/dark.js"></script>
    <script
        src="https://cdn.jsdelivr.net/gh/zuramai/mazer@docs/demo/assets/extensions/perfect-scrollbar/perfect-scrollbar.min.js">
    </script>
    <script src="https://cdn.jsdelivr.net/gh/zuramai/mazer@docs/demo/assets/compiled/js/app.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/zuramai/mazer@docs/demo/assets/extensions/apexcharts/apexcharts.min.js">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // Konfirmasi hapus data (dipakai di seluruh halaman index/CRUD)
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.form-delete').forEach(function(form) {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    Swal.fire({
                        title: 'Hapus data ini?',
                        text: form.dataset.itemName ? ('"' + form.dataset.itemName +
                            '" akan dihapus permanen.') : 'Data akan dihapus permanen.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Ya, hapus',
                        cancelButtonText: 'Batal',
                        confirmButtonColor: '#ff5b5c',
                    }).then(function(result) {
                        if (result.isConfirmed) form.submit();
                    });
                });
            });
        });
    </script>

    @stack('js')
</body>

</html>
