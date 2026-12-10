<section class="wf100 p100 inner-header">
    <?php if(isset($jenis_page)): ?>
    <div class="container wow slideInDown">
        <?php if($jenis_page == "Tanaman"): ?>
        <h1>Tanaman <?php echo e(ucwords($jenis)); ?> </h1>
        <ul>
            <li><a href="<?php echo e(asset('/')); ?>">Beranda</a></li>
            <li><a href="<?php echo e(asset('tanaman/kategori/'.$jenis)); ?>"> Tanaman <?php echo e(ucwords($jenis)); ?> </a></li>
            <?php if($subpage == "detail"): ?>
            <li><a href="#"> <?php echo e($tanaman->nama_tanaman_indonesia); ?> </a></li>
            <?php endif; ?>
        </ul>

        <?php elseif($jenis_page == "Tentang"): ?>
        <h1><?php echo e($jenis_page); ?> </h1>
        <ul>
            <li><a href="<?php echo e(asset('/')); ?>">Beranda</a></li>
            <li><a href="<?php echo e(asset('/tentang')); ?>">Tentang Walkot Farm</a></li>
        </ul>

        <?php elseif($jenis_page == "Kegiatan"): ?>
        <h1><?php echo e($jenis_page); ?> </h1>
        <ul>
            <li><a href="<?php echo e(asset('/')); ?>">Beranda</a></li>
            <li><a href="<?php echo e(asset('/kegiatan')); ?>">Kegiatan Walkot Farm</a></li>
        </ul>

        <?php elseif($jenis_page == "Login"): ?>
        <h1><?php echo e($jenis_page); ?> </h1>
        <ul>
            <li><a href="<?php echo e(asset('/')); ?>">Beranda</a></li>
            <li><a href="<?php echo e(asset('/login')); ?>">Login</a></li>
        </ul>

        <?php else: ?>
        <h1><?php echo e($jenis_page); ?> </h1>
        <ul>
            <li><a href="<?php echo e(asset('/')); ?>">Beranda</a></li>
        </ul>
        <?php endif; ?>
    </div>
    <?php endif; ?>
</section><?php /**PATH /Users/bgsprtm/Herd/walkot-farm/resources/views/front/paging.blade.php ENDPATH**/ ?>