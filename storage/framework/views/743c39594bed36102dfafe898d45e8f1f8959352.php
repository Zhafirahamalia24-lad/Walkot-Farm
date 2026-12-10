<!doctype html>
<html lang="en">
<head>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
      <meta name="description" content="">
      <meta name="author" content="">
      <link rel="icon" href="<?php echo e(asset('images/favicon.png')); ?>">
      <title>Walkot Farm - Home</title>
      <!-- CSS FILES START -->
      <link href="<?php echo e(asset('css/custom.css')); ?>" rel="stylesheet">
      <link href="<?php echo e(asset('css/color.css')); ?>" rel="stylesheet">
      <link href="<?php echo e(asset('css/responsive.css')); ?>" rel="stylesheet">
      <link href="<?php echo e(asset('css/owl.carousel.min.css')); ?>" rel="stylesheet">
      <link href="<?php echo e(asset('css/bootstrap.min.css')); ?>" rel="stylesheet">
      <link href="<?php echo e(asset('css/prettyPhoto.css')); ?>" rel="stylesheet">
      <link href="<?php echo e(asset('css/all.min.css')); ?>" rel="stylesheet">
      <link href="<?php echo e(asset('css/animate.min.css')); ?>" rel="stylesheet">
      <!-- CSS FILES End -->
   </head>
   <body>
      <div class="wrapper home2">
      <?php echo $__env->make('front.home.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      <?php echo $__env->make('front.home.slider', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      <?php echo $__env->make('front.home.about', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      <?php echo $__env->make('front.home.tanaman', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      <?php echo $__env->make('front.home.quick', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      <?php echo $__env->make('front.home.news', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      <?php echo $__env->make('front.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      </div>
      <!--   JS Files Start  -->
      <script src="<?php echo e(asset('js/jquery-3.3.1.min.js')); ?>"></script>
      <script src="<?php echo e(asset('js/jquery-migrate-1.4.1.min.js')); ?>"></script>
      <script src="<?php echo e(asset('js/popper.min.js')); ?>"></script>
      <script src="<?php echo e(asset('js/bootstrap.min.js')); ?>"></script>
      <script src="<?php echo e(asset('js/owl.carousel.min.js')); ?>"></script>
      <script src="<?php echo e(asset('js/jquery.prettyPhoto.js')); ?>"></script>
      <script src="<?php echo e(asset('js/isotope.min.js')); ?>"></script>
      <script src="<?php echo e(asset('js/custom.js')); ?>"></script>
      <script src="<?php echo e(asset('js/wow.min.js')); ?>"></script>
      <script src="<?php echo e(asset('js/all.min.js')); ?>"></script>
      <script>
      new WOW().init();
      </script>
      <?php echo $__env->yieldPushContent('scripts'); ?>
   </body>
</html>
<?php /**PATH /Users/bgsprtm/Herd/walkot-farm/resources/views/front/home/main.blade.php ENDPATH**/ ?>