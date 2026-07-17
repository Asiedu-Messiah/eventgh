<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'EventGH') — Ghana Event Ticketing</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --brand-purple: #4B2E83;
            --brand-gold: #E8AA3E;
            --brand-coral: #FF6F5E;
            --brand-dark: #1E1330;
        }
        body { font-family: 'Inter', sans-serif; background: #F7F5FB; color: var(--brand-dark); }
        h1, h2, h3, h4, .brand-font { font-family: 'Poppins', sans-serif; }
        .navbar-brand { font-family: 'Poppins', sans-serif; font-weight: 700; color: var(--brand-purple) !important; }
        .navbar-brand span { color: var(--brand-gold); }
        .btn-brand { background: var(--brand-purple); border-color: var(--brand-purple); color: #fff; }
        .btn-brand:hover { background: #3a2367; border-color: #3a2367; color: #fff; }
        .btn-gold { background: var(--brand-gold); border-color: var(--brand-gold); color: var(--brand-dark); font-weight: 600; }
        .btn-gold:hover { background: #d99a2b; border-color: #d99a2b; color: var(--brand-dark); }
        .btn-outline-brand { border-color: var(--brand-purple); color: var(--brand-purple); }
        .btn-outline-brand:hover { background: var(--brand-purple); border-color: var(--brand-purple); color: #fff; }
        .text-brand { color: var(--brand-purple); }
        .bg-brand { background: var(--brand-purple); }
        .badge-featured { background: var(--brand-gold); color: var(--brand-dark); }
        .event-card { border: none; border-radius: 14px; overflow: hidden; box-shadow: 0 2px 12px rgba(30,19,48,0.08); transition: transform .15s ease, box-shadow .15s ease; }
        .event-card:hover { transform: translateY(-4px); box-shadow: 0 8px 24px rgba(30,19,48,0.14); }
        .event-banner { height: 170px; background: linear-gradient(135deg, var(--brand-purple), var(--brand-coral)); display: flex; align-items: center; justify-content: center; color: #fff; font-family: 'Poppins', sans-serif; font-weight: 600; font-size: 1.1rem; text-align: center; padding: 1rem; }
        .hero { background: linear-gradient(135deg, var(--brand-purple) 0%, #2c1a4d 100%); color: #fff; padding: 4rem 0 5rem; }
        .sidebar { background: #fff; border-right: 1px solid #eee; }
        @media (min-width: 992px) { .sidebar { min-height: calc(100vh - 60px); } }
        .sidebar a { color: var(--brand-dark); text-decoration: none; display: block; padding: .65rem 1rem; border-radius: 8px; margin-bottom: 2px; }
        .sidebar a.active, .sidebar a:hover { background: var(--brand-purple); color: #fff; }
        .stat-card { border: none; border-radius: 14px; box-shadow: 0 2px 12px rgba(30,19,48,0.06); }
        .ticket-stub { border: 2px dashed var(--brand-purple); border-radius: 14px; background: #fff; }
        footer { background: var(--brand-dark); color: #cfc6de; }
    </style>
    @stack('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">Event<span>GH</span></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="nav">
                <ul class="navbar-nav me-auto ms-3">
                    <li class="nav-item"><a class="nav-link" href="{{ route('events.index') }}">Browse Events</a></li>
                    @auth
                        @if (auth()->user()->role === 'attendee')
                            <li class="nav-item"><a class="nav-link" href="{{ route('attendee.tickets') }}">My Tickets</a></li>
                        @endif
                        @if (auth()->user()->role === 'organizer')
                            <li class="nav-item"><a class="nav-link" href="{{ route('organizer.dashboard') }}">Organizer Dashboard</a></li>
                        @endif
                        @if (auth()->user()->role === 'admin')
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">Admin</a></li>
                        @endif
                    @endauth
                </ul>
                <ul class="navbar-nav align-items-lg-center">
                    @guest
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Log in</a></li>
                        <li class="nav-item"><a class="btn btn-brand btn-sm ms-2" href="{{ route('register') }}">Sign up</a></li>
                    @else
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">{{ auth()->user()->name }}</a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button class="dropdown-item">Log out</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    @if (session('status'))
        <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index:1080">
            <div id="status-toast" class="toast align-items-center text-bg-success border-0" role="alert">
                <div class="d-flex">
                    <div class="toast-body">{{ session('status') }}</div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            </div>
        </div>
    @endif

    <main>
        @yield('content')
    </main>

    <footer class="py-4 mt-5">
        <div class="container text-center small">
            &copy; {{ date('Y') }} EventGH — Buy and sell event tickets across Ghana.
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const statusToastEl = document.getElementById('status-toast');
        if (statusToastEl) {
            new bootstrap.Toast(statusToastEl, { delay: 4000 }).show();
        }

        document.addEventListener('submit', function (e) {
            const message = e.target.dataset.confirm;
            if (message && ! confirm(message)) {
                e.preventDefault();
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
