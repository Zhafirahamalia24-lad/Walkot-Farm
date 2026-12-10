<header class="header-style-1 wow fadeIn">
    <nav class="navbar navbar-expand-lg">
        <a class="navbar-brand" href="<?php echo e(asset('/')); ?>"><img src="<?php echo e(asset('storage/images/logo/LogoJakartaBarat.png')); ?>" width="100%" alt=""></a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"> <i class="fas fa-bars"></i> </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav mr-auto">
                <li class="nav-item"> <a class="nav-link" href="<?php echo e(asset('/')); ?>">Beranda</a> </li>
                <li class="nav-item"> <a class="nav-link" href="<?php echo e(asset('/tentang')); ?>">Tentang</a> </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Tanaman </a>
                    <ul class="dropdown-menu">
                        <li><a href="<?php echo e(asset('tanaman/kategori/toga')); ?>">Tanaman Toga</a></li>
                        <li><a href="<?php echo e(asset('tanaman/kategori/produktif')); ?>">Tanaman Produktif</a></li>
                        <li><a href="<?php echo e(asset('tanaman/kategori/hias')); ?>">Tanaman Hias</a></li>
                    </ul>
                </li>
                <li class="nav-item"> <a class="nav-link" href="<?php echo e(asset('/berita')); ?>">Berita</a> </li>
            </ul>
        </div>
    </nav>
</header><?php /**PATH /Users/bgsprtm/Herd/walkot-farm/resources/views/front/home/header.blade.php ENDPATH**/ ?>