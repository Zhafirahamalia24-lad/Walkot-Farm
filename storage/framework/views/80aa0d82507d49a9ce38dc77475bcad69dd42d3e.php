<section class="wf100 p80 events">
<div class="event-grid">
    <div class="container">"
        <div class="row wow zoomIn" data-wow-delay="0.5s">
            <?php $__currentLoopData = $tanaman; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-lg-4 col-sm-6">
            <div class="event-post">
                <div class="event-thumb"> 
                    <a href="<?php echo e(asset('tanaman/detail/'.$t->id_tanaman)); ?>">
                        <i class="fas fa-link"></i>
                    </a> 
                    <img src="<?php echo e(asset('storage/images/tanaman/'.$t->gambar)); ?>" alt="">
                </div>
                <div class="event-txt">
                    <h5><a href="<?php echo e(asset('tanaman/detail/'.$t->id_tanaman)); ?>"><?php echo e($t->nama_tanaman_indonesia); ?></a></h5>
                    <p><?php echo e($t->nama_tanaman_latin); ?></p>
                </div>
            </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <div class="row">
            <div class="col-md-12">
            <div class="gt-pagination mt20 wow zoomIn" data-wow-delay="0.8s">
                <nav>
                    <?php echo e($tanaman->links()); ?>

                </nav>
            </div>
            </div>
        </div>
    </div>
</div>
</section><?php /**PATH /Users/bgsprtm/Herd/walkot-farm/resources/views/front/tanaman/list.blade.php ENDPATH**/ ?>