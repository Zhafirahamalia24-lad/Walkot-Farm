
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Masuk | Walkot Farm</title>

    <style>
        /* =====================================
           RESET GLOBAL
        ===================================== */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            width: 100%;
            min-height: 100%;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f3f5f4;
            color: #26332d;
        }

        /* =====================================
           LOGIN LAYOUT
        ===================================== */

        .login-page {
            display: grid;
            grid-template-columns: 52.4% 47.6%;
            width: 100%;
            min-height: 100vh;
            min-height: 100dvh;
        }

        /* =====================================
           LEFT PANEL
        ===================================== */

        .brand-panel {
            position: relative;

            min-height: 100vh;
            min-height: 100dvh;

            display: flex;
            flex-direction: column;

            padding: 60px;

            color: white;
            background-color: #075b43;

            background-image:
                linear-gradient(
                    90deg,
                    rgba(0, 73, 53, .88),
                    rgba(0, 73, 53, .68)
                ),
                url("<?php echo e(asset('images/login-bg.jpg')); ?>");

            background-size: cover;
            background-position: center;

            border-radius: 0 0 45px 0;
        }

        /* LOGO */

        .brand-logo {
            width: 138px;
            height: 138px;

            display: flex;
            align-items: center;
            justify-content: center;

            background: rgba(255,255,255,.22);
            border-radius: 17px;

            overflow: hidden;
        }

        .brand-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 10px;
        }

        .logo-placeholder {
            font-size: 14px;
            font-weight: 500;
        }

        /* BRAND TEXT */

        .brand-copy {
            margin-top: auto;
            margin-bottom: auto;

            padding-top: 55px;
            padding-bottom: 40px;
        }

        .brand-copy h1 {
            font-size: clamp(32px, 3.3vw, 54px);
            line-height: 1.17;
            font-weight: 700;
            margin-bottom: 25px;
        }

        .brand-copy p {
            font-size: 20px;
            line-height: 1.6;
            max-width: 510px;
        }

        .brand-footer {
            font-size: 15px;
            color: rgba(255,255,255,.9);
        }

        /* =====================================
           RIGHT PANEL
        ===================================== */

        .login-panel {
            display: flex;
            justify-content: center;
            align-items: center;

            padding: 45px;

            background: #f3f5f4;
        }

        .login-card {
            width: 100%;
            max-width: 476px;

            padding: 44px 40px 48px;

            background: #ffffff;

            border: 1px solid #e1e6e3;
            border-radius: 20px;

            box-shadow: 0 3px 12px rgba(0,0,0,.025);
        }

        .login-title {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 10px;
            color: #202d27;
        }

        .login-description {
            font-size: 16px;
            line-height: 1.5;
            color: #707a74;
            margin-bottom: 32px;
        }

        /* =====================================
           FORM
        ===================================== */

        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            display: block;
            font-size: 15px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        .form-control {
            width: 100%;
            height: 58px;

            padding: 0 16px;

            border: 1px solid #c7ceca;
            border-radius: 12px;

            outline: none;

            font-size: 16px;
            color: #26332d;

            background: white;

            transition: .2s;
        }

        .form-control:focus {
            border-color: #17664e;
            box-shadow: 0 0 0 3px rgba(23,102,78,.10);
        }

        .form-control::placeholder {
            color: #929a95;
        }

        /* =====================================
           REMEMBER PASSWORD
        ===================================== */

        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;

            gap: 10px;
            margin-bottom: 28px;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 9px;

            font-size: 14px;
            cursor: pointer;
        }

        .remember input {
            width: 21px;
            height: 21px;
            accent-color: #17664e;
            cursor: pointer;
        }

        .forgot-link {
            color: #17664e;
            font-size: 14px;
            font-weight: 600;
        }

        .forgot-link:hover {
            text-decoration: underline;
        }

        .forgot-disabled {
            color: #17664e;
            font-size: 14px;
            font-weight: 600;
        }

        /* =====================================
           LOGIN BUTTON
        ===================================== */

        .login-button {
            width: 100%;
            height: 60px;

            border: none;
            border-radius: 11px;

            background: #17664e;
            color: white;

            font-size: 17px;
            font-weight: 700;

            cursor: pointer;

            transition: .2s;
        }

        .login-button:hover {
            background: #10543f;
        }

        .login-button:disabled {
            opacity: .7;
            cursor: wait;
        }

        /* =====================================
           FOOTER
        ===================================== */

        .login-footer {
            text-align: center;
            font-size: 14px;
            color: #78817c;

            margin-top: 28px;
        }

        /* =====================================
           ALERT NOTIFICATION
        ===================================== */

        .alert-error {
            padding: 12px 14px;
            margin-bottom: 20px;

            background: #fff0f0;
            border: 1px solid #f0cccc;
            border-radius: 8px;

            color: #b42318;
            font-size: 13px;
            line-height: 1.5;
        }

        .alert-error ul {
            padding-left: 18px;
        }

        .alert-success {
            padding: 12px 14px;
            margin-bottom: 20px;

            background: #e9f7ee;
            border: 1px solid #c6e8d1;
            border-radius: 8px;

            color: #17664e;
            font-size: 13px;
        }

        /* =====================================
           TABLET RESPONSIVE
        ===================================== */

        @media (max-width: 900px) {

            .login-page {
                grid-template-columns: 45% 55%;
            }

            .brand-panel {
                padding: 35px;
            }

            .brand-logo {
                width: 100px;
                height: 100px;
            }

            .brand-copy h1 {
                font-size: 34px;
            }

            .brand-copy p {
                font-size: 16px;
            }

            .login-panel {
                padding: 25px;
            }

            .login-card {
                padding: 35px 28px;
            }
        }

        /* =====================================
           MOBILE RESPONSIVE
        ===================================== */

        @media (max-width: 600px) {

            .login-page {
                display: flex;
                flex-direction: column;

                min-height: 100vh;
                min-height: 100dvh;
            }

            .brand-panel {
                min-height: 290px;
                padding: 25px;

                border-radius: 0;
            }

            .brand-logo {
                width: 65px;
                height: 65px;
                border-radius: 10px;
            }

            .brand-copy {
                margin-top: 28px;
                margin-bottom: 0;
                padding: 0;
            }

            .brand-copy h1 {
                font-size: 28px;
                margin-bottom: 10px;
            }

            .brand-copy p {
                font-size: 14px;
                line-height: 1.5;
            }

            .brand-footer {
                display: none;
            }

            .login-panel {
                flex: 1;
                padding: 30px 18px;
            }

            .login-card {
                max-width: 450px;
                padding: 30px 23px;
                border-radius: 15px;
            }

            .login-title {
                font-size: 27px;
            }

            .login-description {
                font-size: 14px;
                margin-bottom: 25px;
            }

            .form-control {
                height: 52px;
                font-size: 14px;
            }

            .login-button {
                height: 53px;
                font-size: 16px;
            }

            .remember,
            .forgot-link,
            .forgot-disabled {
                font-size: 12px;
            }
        }

        /* =====================================
           SMALL MOBILE
        ===================================== */

        @media (max-width: 360px) {

            .brand-panel {
                min-height: 255px;
            }

            .brand-copy h1 {
                font-size: 24px;
            }

            .login-card {
                padding: 25px 18px;
            }

            .form-options {
                flex-wrap: wrap;
            }
        }

    </style>
</head>

<body>

<div class="login-page">

    <!-- =================================
         LEFT PANEL
    ================================== -->

    <section class="brand-panel">

        <!-- LOGO -->

        <div class="brand-logo">

            <?php if(file_exists(public_path('images/logo-pemkot.png'))): ?>

                <img
                    src="<?php echo e(asset('images/logo-pemkot.png')); ?>"
                    alt="Logo Pemkot Jakarta Barat"
                >

            <?php else: ?>

                <span class="logo-placeholder">
                    Logo Pemkot
                </span>

            <?php endif; ?>

        </div>


        <!-- BRAND DESCRIPTION -->

        <div class="brand-copy">

            <h1>
                Walkot Farm<br>
                Dashboard Admin
            </h1>

            <p>
                Kelola hasil panen, katalog, dan stok penjualan
                urban farming Kota Administrasi Jakarta Barat.
            </p>

        </div>


        <!-- FOOTER -->

        <div class="brand-footer">
            Kota Administrasi Jakarta Barat
        </div>

    </section>


    <!-- =================================
         RIGHT PANEL
    ================================== -->

    <section class="login-panel">

        <div class="login-card">

            <h2 class="login-title">
                Masuk
            </h2>

            <p class="login-description">
                Gunakan akun admin yang diberikan oleh pengelola.
            </p>


            <!-- NOTIFIKASI ERROR -->

            <?php if($errors->any()): ?>

                <div class="alert-error">

                    <ul>
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>

                </div>

            <?php endif; ?>


            <!-- NOTIFIKASI BERHASIL -->

            <?php if(session('status')): ?>

                <div class="alert-success">
                    <?php echo e(session('status')); ?>

                </div>

            <?php endif; ?>


            <!-- FORM LOGIN -->

            <form
                action="<?php echo e(url('/admin/login')); ?>"
                method="POST"
            >

                <?php echo csrf_field(); ?>


                <!-- USERNAME / EMAIL -->

                <div class="form-group">

                    <label for="login">
                        Username atau email
                    </label>

                    <input
                        type="text"
                        name="login"
                        id="login"
                        class="form-control"
                        placeholder="Contoh: admin.panen"
                        value="<?php echo e(old('login')); ?>"
                        autocomplete="username"
                        required
                        autofocus
                    >

                </div>


                <!-- PASSWORD -->

                <div class="form-group">

                    <label for="password">
                        Password
                    </label>

                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="form-control"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required
                    >

                </div>


                <!-- REMEMBER ME -->

                <div class="form-options">

                    <label class="remember">

                        <input
                            type="checkbox"
                            name="remember"
                            value="1"
                        >

                        <span>Ingat saya</span>

                    </label>


                    <!-- LUPA PASSWORD -->

                    <?php if(\Illuminate\Support\Facades\Route::has('password.request')): ?>

                        <a
                            href="<?php echo e(route('password.request')); ?>"
                            class="forgot-link"
                        >
                            Lupa password?
                        </a>

                    <?php else: ?>

                        <span
                            class="forgot-disabled"
                            title="Fitur reset password belum diaktifkan"
                        >
                            Lupa password?
                        </span>

                    <?php endif; ?>

                </div>


                <!-- TOMBOL LOGIN -->

                <button
                    type="submit"
                    class="login-button"
                >
                    Masuk
                </button>

            </form>


            <!-- FOOTER LOGIN -->

            <div class="login-footer">
                Belum punya akun? Hubungi Super Admin.
            </div>

        </div>

    </section>

</div>

</body>
</html>
<?php /**PATH C:\laragon\www\Walkot-farm\resources\views/admin/auth/login.blade.php ENDPATH**/ ?>