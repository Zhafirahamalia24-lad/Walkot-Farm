<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" href="<?php echo e(asset('images/favicon.png')); ?>">
    <title>Walkot Farm</title>
    <link href="<?php echo e(asset('css/custom.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('css/color.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('css/responsive.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('css/owl.carousel.min.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('css/bootstrap.min.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('css/prettyPhoto.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('css/slick.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('css/all.min.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('css/animate.min.css')); ?>" rel="stylesheet">
</head>

<body>
    <div class="wrapper home2">
        <?php echo $__env->make('front.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php echo $__env->make('front.paging', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <section class="wf100 p80 current-projects">
            <div class="container text-center">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="section-title-2">
                            <img src="<?php echo e(asset('images/error-image.png')); ?>" alt="Error image" class="error-image">
                            <h1 class="error-title"><?php echo $__env->yieldContent('code'); ?></h1>
                            <h2 class="mb-2"><?php echo $__env->yieldContent('title'); ?></h2>
                            <p class="error-message"><?php echo $__env->yieldContent('message'); ?></p>
                            <a href="<?php echo e(url()->previous()); ?>" class="error-kembali mx-2">Kembali</a>
                            <a href="https://wa.me/+6281211255934?text=Halo! Saya menemukan permasalahan teknis <?php echo e($exception->getStatusCode()); ?> pada microsite Walkot-Farm Jakarta Barat pada saat mengakses dengan URL: <?php echo e(request()->url()); ?>. dan stack trace error: <?php echo e($exception->getMessage()); ?>" target="_blank" class="error-laporkan mx-2"><span>Laporkan</span></a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <?php echo $__env->make('front.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
    <script src="<?php echo e(asset('js/jquery-3.3.1.min.js')); ?>"></script>
    <script src="<?php echo e(asset('js/jquery-migrate-1.4.1.min.js')); ?>"></script>
    <script src="<?php echo e(asset('js/popper.min.js')); ?>"></script>
    <script src="<?php echo e(asset('js/bootstrap.min.js')); ?>"></script>
    <script src="<?php echo e(asset('js/owl.carousel.min.js')); ?>"></script>
    <script src="<?php echo e(asset('js/jquery.prettyPhoto.js')); ?>"></script>
    <script src="<?php echo e(asset('js/slick.min.js')); ?>"></script>
    <script src="<?php echo e(asset('js/custom.js')); ?>"></script>
    <script src="<?php echo e(asset('js/wow.min.js')); ?>"></script>
    <script>
        new WOW().init();
    </script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>

</html><?php /**PATH C:\laragon\www\Walkot-farm\resources\views/errors/minimal.blade.php ENDPATH**/ ?>