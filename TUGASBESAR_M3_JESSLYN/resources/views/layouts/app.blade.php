
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'RuangKos')</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f5f7f6;
            color: #26352e;
        }

        .container {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 260px;
            background: #ffffff;
            padding: 28px 20px;
            border-right: 1px solid #e5e7eb;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
        }

        .logo {
            font-size: 25px;
            font-weight: bold;
            color: #248653;
            margin-bottom: 5px;
        }

        .logo span {
            color: #26352e;
        }

        .tagline {
            font-size: 10px;
            letter-spacing: 2px;
            color: #9ca3af;
            margin-bottom: 40px;
        }

        .menu-title {
            font-size: 11px;
            color: #9ca3af;
            font-weight: bold;
            margin-bottom: 15px;
            letter-spacing: 1px;
        }

        .menu a {
            display: block;
            text-decoration: none;
            color: #64748b;
            padding: 13px 15px;
            border-radius: 8px;
            margin-bottom: 7px;
            font-size: 14px;
            transition: 0.2s;
        }

        .menu a:hover,
        .menu a.active {
            background: #e9f5ed;
            color: #248653;
            font-weight: bold;
        }

        .sidebar-bottom {
            margin-top: auto;
            border-top: 1px solid #eeeeee;
            padding-top: 20px;
        }

        .user-name {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .user-role {
            font-size: 12px;
            color: #9ca3af;
            margin-bottom: 15px;
            text-transform: capitalize;
        }

        .logout-button {
            width: 100%;
            padding: 11px;
            border: 1px solid #e5e7eb;
            background: white;
            color: #dc5555;
            border-radius: 7px;
            cursor: pointer;
            font-size: 13px;
        }

        .logout-button:hover {
            background: #fff1f1;
        }

        /* MAIN CONTENT */
        .main {
            flex: 1;
            min-width: 0;
        }

        .topbar {
            background: #ffffff;
            padding: 22px 35px;
            border-bottom: 1px solid #e5e7eb;
        }

        .topbar h1 {
            font-size: 20px;
            color: #26352e;
        }

        .content {
            padding: 35px;
        }

        /* BUTTON */
        .btn {
            display: inline-block;
            padding: 11px 17px;
            background: #248653;
            color: white;
            border: none;
            border-radius: 7px;
            text-decoration: none;
            cursor: pointer;
            font-size: 13px;
        }

        .btn:hover {
            background: #196b40;
        }

        .btn-edit {
            background: #e9f5ed;
            color: #248653;
        }

        .btn-edit:hover {
            background: #d5ebdc;
        }

        .btn-delete {
            background: #fff0f0;
            color: #dc5555;
        }

        .btn-delete:hover {
            background: #ffe0e0;
        }

        /* TABLE */
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            margin-top: 25px;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #eeeeee;
            font-size: 13px;
        }

        th {
            background: #f8faf9;
            color: #64748b;
            font-weight: bold;
        }

        td {
            color: #475569;
        }

        /* FORM */
        .form-card {
            background: white;
            padding: 28px;
            border-radius: 10px;
            max-width: 750px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.03);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: bold;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid #dce2de;
            border-radius: 7px;
            font-size: 14px;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: #248653;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 190px;
                padding: 20px 12px;
            }

            .content {
                padding: 20px;
                overflow-x: auto;
            }

            .topbar {
                padding: 18px 20px;
            }
        }
    </style>
</head>

<body>

    <div class="container">

        <!-- SIDEBAR -->
        <aside class="sidebar">

            <div>
                <div class="logo">⌂ <span>RuangKos</span></div>
                <div class="tagline">PROPERTY MANAGEMENT</div>
            </div>

            <div class="menu">
                <p class="menu-title">MENU UTAMA</p>

                <a href="{{ url('/kos') }}"
                   class="{{ request()->is('kos*') ? 'active' : '' }}">
                    Master Kamar
                </a>

                <a href="#" onclick="return false;">
                    Data Penghuni
                </a>

                <a href="#" onclick="return false;">
                    Housekeeper
                </a>

                <a href="#" onclick="return false;">
                    Inventaris Aset
                </a>
            </div>

            <div class="sidebar-bottom">
                @auth
                    <p class="user-name">{{ auth()->user()->name }}</p>

                    <p class="user-role">
                        {{ auth()->user()->role }}
                    </p>

                    <form action="{{ url('/logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="logout-button">
                            Logout
                        </button>
                    </form>
                @endauth
            </div>

        </aside>

        <!-- MAIN CONTENT -->
        <main class="main">

            <header class="topbar">
                <h1>@yield('page-title', 'Dashboard')</h1>
            </header>

            <section class="content">
                @yield('content')
            </section>

        </main>

    </div>

</body>
</html>
