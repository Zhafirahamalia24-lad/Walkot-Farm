
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Admin | Walkot Farm</title>

    <style>
        /* =========================================
           1. GLOBAL RESET
        ========================================= */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            width: 100%;
            height: 100%;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            color: #25382f;
            background: #f5f7f5;
            overflow: hidden;
        }

        a {
            text-decoration: none;
        }


        /* =========================================
           2. MAIN DASHBOARD LAYOUT
        ========================================= */

        .dashboard-wrapper {
            display: grid;

            grid-template-columns: 248px minmax(0, 1fr);
            grid-template-rows: 76px minmax(0, 1fr);

            width: 100%;
            height: 100vh;
            height: 100dvh;

            overflow: hidden;
            background: #f5f7f5;
        }


        /* =========================================
           3. HEADER
        ========================================= */

        .header {
            grid-column: 1 / -1;
            grid-row: 1;

            display: flex;
            align-items: center;
            justify-content: space-between;

            padding: 0 32px;

            background: #145d49;
            color: #ffffff;

            /* Sudut header tetap siku */
            border-radius: 0;

            position: relative;
            z-index: 10;

            box-shadow: 0 2px 8px rgba(0, 0, 0, .08);
        }

        .header-title {
            font-size: 22px;
            font-weight: 650;
            letter-spacing: -.3px;
            line-height: 1.3;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .admin-info {
            display: flex;
            align-items: center;
            gap: 9px;

            font-size: 13px;
            font-weight: 500;

            color: rgba(255,255,255,.92);
            white-space: nowrap;
        }

        .admin-info::before {
            content: "";
            width: 8px;
            height: 8px;

            border-radius: 50%;
            background: #83d5a8;

            box-shadow: 0 0 0 4px rgba(131,213,168,.13);
        }

        .header-right form {
            margin: 0;
        }

        .logout-button {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 8px;

            min-width: 105px;
            height: 40px;

            padding: 0 18px;

            border: 1px solid rgba(255,255,255,.24);
            border-radius: 8px;

            background: #6fa88a;
            color: #ffffff;

            font-size: 13px;
            font-weight: 600;

            cursor: pointer;
            transition: all .2s ease;
        }

        .logout-button:hover {
            background: #80b99a;
            transform: translateY(-1px);
        }

        .logout-button:disabled {
            opacity: 1;
            cursor: default;
            transform: none;
        }


        /* =========================================
           4. SIDEBAR
        ========================================= */

        .sidebar {
            grid-column: 1;
            grid-row: 2;

            width: 100%;
            min-width: 0;
            min-height: 0;

            padding: 24px 16px;

            background: linear-gradient(
                180deg,
                #388b60 0%,
                #26734f 48%,
                #174f3a 100%
            );

            color: #ffffff;

            overflow-y: auto;
            overflow-x: hidden;

            border-right: 1px solid rgba(255,255,255,.08);
        }


        /* =========================================
           5. LOGO
        ========================================= */

        .logo-container {
            width: 100%;
            min-height: 142px;

            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;

            margin-bottom: 27px;
        }

        .logo-image {
            width: 94px;
            height: 94px;

            object-fit: contain;

            border-radius: 12px;
        }

        .logo-placeholder {
            width: 94px;
            height: 94px;

            display: flex;
            align-items: center;
            justify-content: center;

            background: rgba(255,255,255,.17);
            border: 1px solid rgba(255,255,255,.15);

            border-radius: 13px;

            color: #ffffff;
            font-size: 12px;
            font-weight: 500;

            text-align: center;
        }


        /* =========================================
           6. SIDEBAR NAVIGATION
        ========================================= */

        .sidebar-menu {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .menu-link {
            position: relative;

            display: flex;
            align-items: center;
            gap: 13px;

            width: 100%;
            min-height: 46px;

            padding: 11px 14px;

            border-radius: 10px;

            color: rgba(255,255,255,.88);

            font-size: 13px;
            font-weight: 500;

            white-space: nowrap;

            transition: all .22s ease;
        }

        .menu-link:hover {
            background: rgba(255,255,255,.13);
            color: #ffffff;
            transform: translateX(2px);
        }

        .menu-link.active {
            background: rgba(255,255,255,.22);
            color: #ffffff;

            font-weight: 650;

            box-shadow: inset 3px 0 0 #d0f0d9;
        }

        .menu-icon {
            display: flex;
            align-items: center;
            justify-content: center;

            width: 19px;
            height: 19px;

            flex-shrink: 0;
        }

        .menu-icon svg {
            display: block;

            width: 100%;
            height: 100%;

            fill: none;
            stroke: currentColor;

            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }


        /* =========================================
           7. MAIN CONTENT
           KONTEN TETAP KOSONG
        ========================================= */

        .main-content {
            grid-column: 2;
            grid-row: 2;

            width: 100%;
            min-width: 0;
            min-height: 0;

            background: #f5f7f5;

            overflow-y: auto;
            overflow-x: hidden;
        }


        /* =========================================
           8. TABLET RESPONSIVE
        ========================================= */

        @media  screen and (max-width: 900px) {

            .dashboard-wrapper {
                grid-template-columns: 220px minmax(0, 1fr);
                grid-template-rows: 70px minmax(0, 1fr);
            }

            .header {
                padding: 0 23px;
            }

            .header-title {
                font-size: 19px;
            }

            .header-right {
                gap: 13px;
            }

            .admin-info {
                font-size: 11px;
            }

            .sidebar {
                padding: 20px 13px;
            }

            .menu-link {
                font-size: 12px;
            }
        }


        /* =========================================
           9. MOBILE RESPONSIVE
        ========================================= */

        @media  screen and (max-width: 640px) {

            .dashboard-wrapper {
                display: flex;
                flex-direction: column;

                width: 100%;
                height: 100vh;
                height: 100dvh;

                overflow: hidden;
            }


            /* HEADER MOBILE */

            .header {
                flex: 0 0 65px;

                width: 100%;
                min-height: 65px;

                padding: 0 16px;
                gap: 10px;

                border-radius: 0;
            }

            .header-title {
                font-size: 15px;
                line-height: 1.35;
            }

            .header-right {
                gap: 8px;
            }

            .admin-info {
                display: none;
            }

            .logout-button {
                min-width: auto;
                height: 36px;

                padding: 0 12px;

                font-size: 11px;
            }


            /* SIDEBAR MOBILE */

            .sidebar {
                flex: 0 0 auto;

                width: 100%;
                min-height: 0;

                padding: 12px 14px;

                overflow: visible;

                background: linear-gradient(
                    90deg,
                    #287b53,
                    #195c40
                );
            }

            .logo-container {
                display: none;
            }

            .sidebar-menu {
                display: flex;
                flex-direction: row;
                align-items: center;

                gap: 7px;

                width: 100%;

                overflow-x: auto;
                overflow-y: hidden;

                flex-wrap: nowrap;

                padding-bottom: 3px;

                scrollbar-width: thin;
            }

            .menu-link {
                flex: 0 0 auto;

                width: auto;
                min-height: 40px;

                padding: 9px 12px;

                gap: 8px;

                border-radius: 8px;

                font-size: 11px;
            }

            .menu-link:hover {
                transform: none;
            }

            .menu-link.active {
                box-shadow: inset 0 -3px 0 #d0f0d9;
            }

            .menu-icon {
                width: 16px;
                height: 16px;
            }


            /* MAIN CONTENT MOBILE */

            .main-content {
                flex: 1 1 auto;

                width: 100%;
                min-height: 0;

                overflow-y: auto;
                overflow-x: hidden;
            }
        }


        /* =========================================
           10. SMALL MOBILE
        ========================================= */

        @media  screen and (max-width: 380px) {

            .header {
                padding: 0 11px;
            }

            .header-title {
                font-size: 13px;
            }

            .logout-button {
                height: 33px;
                padding: 0 9px;
                font-size: 10px;
            }

            .sidebar {
                padding: 10px 9px;
            }

            .menu-link {
                padding: 8px 10px;
                font-size: 10px;
            }
        }


        /* =========================================
           11. ACCESSIBILITY
        ========================================= */

        .menu-link:focus-visible,
        .logout-button:focus-visible {
            outline: 2px solid #ffffff;
            outline-offset: 3px;
        }

    </style>
</head>

<body>

    <div class="dashboard-wrapper">


        <!-- =====================================
             HEADER
        ====================================== -->

        <header class="header">

            <h1 class="header-title">
                Selamat datang, Admin Panen
            </h1>

            
<div class="header-right">

    <span class="admin-info">
        <?php echo e(auth()->user()->name ?? 'Admin Panen'); ?>

        - Walkot Farm
    </span>

    <form action="<?php echo e(route('admin.logout')); ?>" method="POST">
        <?php echo csrf_field(); ?>

        <button type="submit" class="logout-button">
            Log out
        </button>
    </form>

</div>


        </header>



        <!-- =====================================
             SIDEBAR
        ====================================== -->

        <aside class="sidebar">


            <!-- LOGO PEMKOT -->

            <div class="logo-container">

                <?php if(file_exists(public_path('images/logo-pemkot.png'))): ?>

                    <img
                        src="<?php echo e(asset('images/logo-pemkot.png')); ?>"
                        alt="Logo Pemkot"
                        class="logo-image"
                    >

                <?php else: ?>

                    <div class="logo-placeholder">
                        Logo Pemkot
                    </div>

                <?php endif; ?>

            </div>



            <!-- MENU NAVIGASI -->

            <nav class="sidebar-menu">


                <!-- DASHBOARD -->

                <a
                    href="<?php echo e(route('admin.dashboard')); ?>"
                    class="menu-link <?php echo e(request()->is('admin/dashboard') ? 'active' : ''); ?>"
                >

                    <span class="menu-icon">

                        <svg viewBox="0 0 24 24">
                            <rect x="3" y="3" width="7" height="7" rx="1"/>
                            <rect x="14" y="3" width="7" height="7" rx="1"/>
                            <rect x="3" y="14" width="7" height="7" rx="1"/>
                            <rect x="14" y="14" width="7" height="7" rx="1"/>
                        </svg>

                    </span>

                    <span>Dashboard</span>

                </a>



                <!-- SIAP PANEN -->

                <a
                    href="<?php echo e(url('/admin/siap-panen')); ?>"
                    class="menu-link <?php echo e(request()->is('admin/siap-panen*') ? 'active' : ''); ?>"
                >

                    <span class="menu-icon">

                        <svg viewBox="0 0 24 24">
                            <path d="M12 21v-9"/>
                            <path d="M12 13C6 13 4 9 4 5c5 0 8 2 8 8Z"/>
                            <path d="M12 16c0-5 3-8 8-8 0 5-3 8-8 8Z"/>
                        </svg>

                    </span>

                    <span>Siap Panen</span>

                </a>



                <!-- KATALOG -->

                <a
                    href="<?php echo e(url('/admin/katalog')); ?>"
                    class="menu-link <?php echo e(request()->is('admin/katalog*') ? 'active' : ''); ?>"
                >

                    <span class="menu-icon">

                        <svg viewBox="0 0 24 24">
                            <path d="m12 3 9 5-9 5-9-5 9-5Z"/>
                            <path d="M3 8v9l9 5 9-5V8"/>
                            <path d="M12 13v9"/>
                        </svg>

                    </span>

                    <span>Katalog</span>

                </a>



                <!-- STOK PENJUALAN -->

                <a
                    href="<?php echo e(url('/admin/stok-penjualan')); ?>"
                    class="menu-link <?php echo e(request()->is('admin/stok-penjualan*') ? 'active' : ''); ?>"
                >

                    <span class="menu-icon">

                        <svg viewBox="0 0 24 24">
                            <path d="M4 20V11"/>
                            <path d="M10 20V5"/>
                            <path d="M16 20v-8"/>
                            <path d="M22 20H2"/>
                        </svg>

                    </span>

                    <span>Stok penjualan</span>

                </a>



                <!-- HISTORY & AUDIT -->

                <a
                    href="<?php echo e(url('/admin/history-audit')); ?>"
                    class="menu-link <?php echo e(request()->is('admin/history-audit*') ? 'active' : ''); ?>"
                >

                    <span class="menu-icon">

                        <svg viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="9"/>
                            <path d="M12 7v5l3 2"/>
                        </svg>

                    </span>

                    <span>History & Audit</span>

                </a>


            </nav>

        </aside>



        <!-- =====================================
             MAIN CONTENT
             KONTEN DIKOSONGKAN TERLEBIH DAHULU
        ====================================== -->

        <main class="main-content">

        </main>


    </div>

</body>
</html>
<?php /**PATH C:\laragon\www\Walkot-farm\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>