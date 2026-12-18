<section class="h2-news wf100 p80">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="section-title-2">
                    <h5 class="wow slideInDown" data-wow-delay="0.5s">Baca Berita Terbaru</h5>
                    <h2 class="wow slideInDown" data-wow-delay="0.5s">Walkot Farm</h2>
                </div>
            </div>
            <div class="col-md-6"> 
                <a href="<?php echo e(asset('/berita')); ?>" class="view-more wow zoomIn" data-wow-delay="0.5s">Lihat Selengkapnya</a> 
            </div>
        </div>
        <div class="row">
            <?php $__empty_1 = true; $__currentLoopData = ($footer['berita'] ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $kt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

    <?php if($index == 4): ?>
        <?php break; ?>
    <?php endif; ?>
            <div class="col-md-6">
                <div class="blog-small-post wow zoomIn" data-wow-delay="1.5s">
                    <div class="post-thumb"> 
                        <a href="<?php echo e(asset('/berita/'.$kt['id'])); ?>"><i class="fas fa-link"></i></a> 
                        <?php if($kt['thumbnail']): ?>
                        <img src="https://barat.jakarta.go.id/storage/images/berita/thumbnail/<?php echo e($kt['thumbnail']); ?>">
                        <?php else: ?>
                        <img src="https://barat.jakarta.go.id/storage/images/berita/<?php echo e($kt['img']); ?>">
                        <?php endif; ?>
                    </div>
                    <div class="post-txt">
                        <span class="pdate">
                            <div class="row">
                                <div class="col-8"><i class="fas fa-calendar-alt"></i> <?php echo e(\Carbon\Carbon::parse($kt['published_at'])->isoFormat('D MMMM Y')); ?></div>
                                <div class="col-4"><i class="fas fa-eye"></i> <?php echo e($kt['viewed']); ?></div>
                            </div>
                        </span>
                        <h5><a href="<?php echo e(asset('/berita/'.$kt['id'])); ?>"> <?php echo Str::limit($kt['title'], 50); ?></a></h5>
                        <p><?php echo Str::limit($kt['content'], 90); ?></p>
                        <a href="<?php echo e(asset('/berita/'.$kt['id'])); ?>" class="rm">Baca Selengkapnya</a>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

    <div class="col-12 text-center">
        <p>Berita terbaru belum tersedia.</p>
    </div>

<?php endif; ?>
        </div>
    </div>
</section><?php /**PATH C:\laragon\www\Walkot-farm\resources\views/front/home/news.blade.php ENDPATH**/ ?>