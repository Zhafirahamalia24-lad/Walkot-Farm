<section class="wf100 p80 events">
    <div class="event-list">
        <div class="container">
            <div class="row">
                <div class="col-lg-9 col-md-8 wow fadeIn" data-wow-delay="0.5s">
                    <?php $__currentLoopData = $berita_paginate['data']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="pro-list-box">
                        <div class="pro-thumb">
                            <a href="<?php echo e(asset('/berita/'.$k['id'])); ?>">
                                <i class="fas fa-link"></i>
                            </a>
                            <?php if($k['thumbnail']): ?>
                            <img src="https://barat.jakarta.go.id/storage/images/berita/thumbnail/<?php echo e($k['thumbnail']); ?>">
                            <?php else: ?>
                            <img src="https://barat.jakarta.go.id/storage/images/berita/<?php echo e($k['img']); ?>">
                            <?php endif; ?>
                        </div>
                        <div class="pro-txt">
                            <ul class="event-meta">
                                <li><i class="fas fa-calendar-alt text-primary"></i> <?php echo e(\Carbon\Carbon::parse($k['published_at'])->isoFormat('D MMMM Y')); ?></li>
                                <li><i class="fas fa-user text-success"></i> Reporter : <?php echo e($k['writer']); ?></li>
                                <li><i class="fas fa-eye text-warning"></i> <?php echo e($k['viewed']); ?></li>
                            </ul>
                            <h4> <a href="<?php echo e(asset('/berita/'.$k['id'])); ?>"><?php echo e($k['title']); ?></a> </h4>
                            <p><?php echo Str::limit(strip_tags($k['content']), 200); ?></p>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <div class="col-lg-3 col-md-4 wow fadeIn" data-wow-delay="0.9s">
                    <?php echo $__env->make('front.berita.sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="gt-pagination mt20">
                        <nav>
                            <?php echo $__env->make('front.berita.pagination', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section><?php /**PATH /Users/bgsprtm/Herd/walkot-farm/resources/views/front/berita/berita_list.blade.php ENDPATH**/ ?>