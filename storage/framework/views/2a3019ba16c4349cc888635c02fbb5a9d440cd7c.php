<section class="wf100 p80 current-projects">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 wow fadeInLeft">
                <div class="section-title-2">
                    <h5>Tanaman Yang Terdaftar Pada</h5>
                    <h2>Walkot Farm</h2>
                </div>
            </div>
            <div class="col-lg-6 wow fadeInRight">
                <ul class="nav" id="myTab" role="tablist">
                    <?php $__currentLoopData = $tanaman; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li class="nav-item"> <a class="nav-link" id="<?php echo e($key); ?>-tab" data-toggle="tab" href="#<?php echo e($key); ?>" role="tab" aria-controls="<?php echo e($key); ?>-tab" aria-selected="true">Tanaman <?php echo e(ucwords($key)); ?></a> </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 wow zoomIn" data-wow-delay="0.8s">
                <div class="tab-content" id="myTabContent">
                    <?php $__currentLoopData = $tanaman; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="tab-pane fade" id="<?php echo e($key); ?>" role="tabpanel" aria-labelledby="<?php echo e($key); ?>-tab">
                        <div class="cpro-slider owl-carousel owl-theme">
                            <?php $__currentLoopData = $t; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $h): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="item">
                                <div class="pro-box">
                                    <img src="storage/images/tanaman/<?php echo e($h->gambar); ?>" alt="Gambar Tanaman">
                                    <h5><?php echo e($h->nama_tanaman_indonesia); ?></h5>
                                    <div class="pro-hover">
                                        <h6><?php echo e($h->nama_tanaman_latin); ?></h6>
                                        <p><?php echo Str::limit($h->keterangan, 100); ?></p>
                                        <a href="<?php echo e(asset('tanaman/detail/'.$h->id_tanaman)); ?>">Baca Selengkapnya</a>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>
        <?php $__env->startPush('scripts'); ?>
        <script>
            $(document).ready(function() {
                $("#produktif-tab").addClass('active');
                $("#produktif").addClass('show active');
            });
        </script>
        <?php $__env->stopPush(); ?>
    </div>
</section><?php /**PATH /Users/bgsprtm/Herd/walkot-farm/resources/views/front/home/tanaman.blade.php ENDPATH**/ ?>