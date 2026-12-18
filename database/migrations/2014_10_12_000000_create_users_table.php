
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin Panen | Walkot Farm</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #eeeeee;
            padding: 20px;
            color: #222;
        }

        .dashboard {
            max-width: 1440px;
            min-height: calc(100vh - 40px);
            margin: auto;
            display: grid;
            grid-template-columns: 170px 1fr;
            grid-template-rows: 80px 1fr;
            background: white;
        }

        /* HEADER */
        .header {
            grid-column: 1 / 3;
            background: #145e4b;
            color: white;
            border-radius: 0 0 18px 18px;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h1 {
            font-family: Georgia, serif;
            font-size: 29px;
            font-weight: normal;
        }

        .admin-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .admin-info span {
            font-family: Georgia, serif;
            font-size: 14px;
        }

        .logout {
            background: #70ae91;
            color: white;
            border: none;
            padding: 8px 22px;
            border-radius: 7px;
            cursor: pointer;
        }

        /* SIDEBAR */
        .sidebar {
            background: linear-gradient(
                to bottom,
                #4db77b,
                #35a36b,
                #185b43
            );
            padding: 25px 10px;
            color: white;
        }

        .logo {
            width: 120px;
            height: 120px;
            object-fit: contain;
            display: block;
            margin: 0 auto 25px;
        }

        .menu {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .menu a {
            text-decoration: none;
            color: white;
            padding: 10px 15px;
            border-radius: 25px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 15px;
            transition: .2s;
        }

        .menu a:hover,
        .menu a.active {
            background: rgba(255,255,255,.25);
        }

        .menu-icon {
            width: 20px;
            text-align: center;
        }

        /* MAIN CONTENT */
        .main {
            padding: 20px 16px 40px;
            background: white;
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 15px;
        }

        .page-heading h2 {
            font-size: 21px;
            margin-bottom: 6px;
        }

        .page-heading p {
            font-size: 13px;
        }

        .btn-add {
            background: #49b77b;
            color: white;
            text-decoration: none;
            padding: 8px 20px;
            border-radius: 25px;
            font-size: 14px;
            white-space: nowrap;
        }

        .btn-add:hover {
            background: #319c65;
        }

        /* TABLE */
        .table-card {
            width: min(660px, 100%);
            min-height: 260px;
            margin: 200px auto 0;
            padding: 12px 23px 20px;
            border: 1px solid #999;
            border-radius: 14px;
            box-shadow: 0 5px 20px rgba(0,0,0,.08);
        }

        .table-card h3 {
            font-size: 16px;
            font-weight: normal;
            margin: 0 0 12px 9px;
        }

        .table-responsive {
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 610px;
            border-collapse: collapse;
            text-align: left;
        }

        th {
            padding: 10px 9px;
            border-bottom: 1px solid #777;
            font-size: 13px;
            font-weight: normal;
            white-space: nowrap;
        }

        td {
            padding: 13px 9px;
            border-bottom: 1px solid #eee;
            font-size: 13px;
        }

        .status {
            background: #e5f5eb;
            color: #267a4c;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
        }

        .aksi {
            color: #218453;
            text-decoration: none;
        }

        .empty {
            text-align: center;
            color: #888;
            padding: 30px;
        }

        /* RESPONSIVE */
        @media (max-width: 760px) {
            body {
                padding: 0;
            }

            .dashboard {
                min-height: 100vh;
                display: flex;
                flex-direction: column;
            }

            .header {
                min-height: 80px;
                gap: 10px;
            }

            .header h1 {
                font-size: 20px;
            }

            .admin-info span {
                display: none;
            }

            .sidebar {
                padding: 12px;
            }

            .logo {
                display: none;
            }

            .menu {
                flex-direction: row;
                overflow-x: auto;
            }

            .menu a {
                white-space: nowrap;
                font-size: 13px;
            }

            .main {
                padding: 22px 15px;
            }

            .table-card {
                margin-top: 65px;
                padding: 14px 12px;
            }
        }

        @media (max-width: 430px) {
            .header {
                flex-wrap: wrap;
            }

            .page-heading {
                flex-direction: column;
            }

            .btn-add {
                align-self: flex-start;
            }
        }
    </style>
</head>

<body>

<div class="dashboard">

    <!-- HEADER -->
    <header class="header">

        <h1>Selamat Datang, Admin Panen</h1>

        <div class="admin-info">
            <span>
                {{ auth()->user()->name ?? 'Admin Panen' }}
                · Walkot Farm
            </span>

            @if (\Illuminate\Support\Facades\Route::has('logout'))
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="logout">
                        Log Out
                    </button>
                </form>
            @endif
        </div>

    </header>


    <!-- SIDEBAR -->
    <aside class="sidebar">

        <img
            src="{{ asset('images/logo-walkot.png') }}"
            alt="Logo Walkot Farm"
            class="logo"
        >

        <nav class="menu">

            <a href="{{ url('/admin/dashboard') }}"
               class="{{ request()->is('admin/dashboard') ? 'active' : '' }}">
                <span class="menu-icon">▦</span>
                Dashboard
            </a>

            <a href="{{ url('/admin/siap-panen') }}"
               class="{{ request()->is('admin/siap-panen*') ? 'active' : '' }}">
                <span class="menu-icon">♧</span>
                Siap Panen
            </a>

            <a href="{{ url('/admin/katalog') }}"
               class="{{ request()->is('admin/katalog*') ? 'active' : '' }}">
                <span class="menu-icon">⬡</span>
                Katalog
            </a>

            <a href="{{ url('/admin/stok-penjualan') }}"
               class="{{ request()->is('admin/stok-penjualan*') ? 'active' : '' }}">
                <span class="menu-icon">▥</span>
                Stok penjualan
            </a>

            <a href="{{ url('/admin/history-audit') }}"
               class="{{ request()->is('admin/history-audit*') ? 'active' : '' }}">
                <span class="menu-icon">◷</span>
                History & Audit
            </a>

        </nav>
    </aside>


    <!-- MAIN CONTENT -->
    <main class="main">

        <div class="page-heading">

            <div>
                <h2>Data harian siap panen</h2>

                <p>
                    {{ now()->locale('id')->translatedFormat('l, d F Y') }}
                </p>
            </div>

            <a href="{{ url('/admin/siap-panen/create') }}"
               class="btn-add">
                + Data siap panen
            </a>

        </div>


        <!-- TABEL DATA PANEN -->
        <section class="table-card">

            <h3>Data Panen perkecamatan</h3>

            <div class="table-responsive">

                <table>

                    <thead>
                        <tr>
                            <th>Kecamatan</th>
                            <th>Tanaman</th>
                            <th>Berat</th>
                            <th>Tgl Panen</th>
                            <th>Status Trek</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse (($panen ?? collect()) as $item)

                            <tr>
                                <td>{{ data_get($item, 'kecamatan', '-') }}</td>

                                <td>
                                    {{ data_get($item, 'tanaman', '-') }}
                                </td>

                                <td>
                                    {{ data_get($item, 'berat', '-') }}
                                </td>

                                <td>
                                    {{ data_get($item, 'tanggal_panen') ? \Carbon\Carbon::parse(data_get($item, 'tanggal_panen'))->locale('id')->translatedFormat('d M Y') : '-' }}
                                </td>

                                <td>
                                    <span class="status">
                                        {{ data_get($item, 'status_trek', '-') }}
                                    </span>
                                </td>

                                <td>
                                    @if(data_get($item, 'id'))
                                        <a class="aksi"
                                           href="{{ url('/admin/siap-panen/' . data_get($item, 'id') . '/edit') }}">
                                            Edit
                                        </a>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="empty">
                                    Belum ada data siap panen.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </section>

    </main>

</div>

</body>
</html>
