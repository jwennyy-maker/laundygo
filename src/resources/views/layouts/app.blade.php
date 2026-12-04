
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">

    <title>LaundryGo</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --b1: #2563eb;
            --b2: #06b6d4;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }

        .nav-lg {
            background: linear-gradient(120deg, var(--b1), var(--b2));
        }

        .card {
            border: 0;
            border-radius: 1rem;
            box-shadow: 0 2px 12px rgba(15,23,42,.07);
        }

        .btn-primary {
            background: linear-gradient(120deg, var(--b1), var(--b2));
            border: 0;
            border-radius: .65rem;
        }

        .btn-primary:hover {
            opacity: .9;
        }

        .form-control, .form-select {
            border-radius: .65rem;
            padding: .6rem .85rem;
        }

        .table>:not(caption)>*>* {
            padding: .7rem .5rem;
        }

        .st, .badge {
            padding: .35em .75em;
            border-radius: 99px;
            font-weight: 500;
            font-size: .75rem;
        }

        .st-menunggu_konfirmasi { background:#fef3c7; color:#92400e }
        .st-diterima { background:#dbeafe; color:#1e40af }
        .st-diproses { background:#e0e7ff; color:#3730a3 }
        .st-selesai { background:#dcfce7; color:#166534 }
        .st-diambil { background:#e2e8f0; color:#334155 }
        .st-ditolak { background:#fee2e2; color:#991b1b }
        .st-tersedia { background:#dcfce7; color:#166534 }
        .st-dipakai { background:#fef3c7; color:#92400e }
        .st-rusak { background:#fee2e2; color:#991b1b }

        .hero {
            background: linear-gradient(120deg, var(--b1), var(--b2));
            color: #fff;
            border-radius: 1rem;
        }

        .mesin {
            text-align: center;
            padding: 1rem;
        }

        .mesin .ic {
            font-size: 2rem;
        }

        .stat .ic {
            font-size: 1.8rem;
        }

        .stat h4 {
            font-weight: 700;
            margin: 0;
        }

        .side {
            background: linear-gradient(160deg, var(--b1), var(--b2));
            color: #fff;
            border-radius: 1rem 0 0 1rem;
        }

        @media(max-width:767px) {
            .side {
                border-radius: 1rem 1rem 0 0;
            }
        }
    </style>
</head>

<body>

<nav class="navbar nav-lg mb-4">
    <div class="container">

        <a class="navbar-brand fw-bold text-white" href="/">
            🧺 LaundryGo
        </a>

        @auth
        <div class="d-flex align-items-center gap-2">

            <span class="text-white small d-none d-sm-inline">
                {{ auth()->user()->name }} · {{ auth()->user()->role }}
            </span>

            @if(auth()->user()->role == 'pelanggan')

                <a href="/pelanggan/profile"
                   class="btn btn-sm btn-light rounded-pill px-3">
                    Profile
                </a>

            @else

                <form method="POST" action="/logout">
                    @csrf
                    <button type="submit"
                            class="btn btn-sm btn-light rounded-pill px-3">
                        Logout
                    </button>
                </form>

            @endif

        </div>
        @endauth

    </div>
</nav>

<div class="container pb-5">

    @if(session('ok'))
        <div class="alert alert-success rounded-3">
            {{ session('ok') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger rounded-3">
            @foreach($errors->all() as $e)
                <div>{{ $e }}</div>
            @endforeach
        </div>
    @endif

    @yield('content')

</div>

</body>
</html>
