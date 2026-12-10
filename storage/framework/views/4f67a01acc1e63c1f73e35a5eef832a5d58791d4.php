<div class="sidebar">
    <div class="side-widget">
        <h5>Berita Terbaru</h5>
        <ul class="lastest-products">
            <?php $__currentLoopData = $footer['berita']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $wk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if($index == 5): ?>
                    <?php break; ?>
                <?php endif; ?>
                <li>
                    <?php if($wk['thumbnail']): ?>
                    <img style="width: 100px;" src="https://barat.jakarta.go.id/storage/images/berita/thumbnail/<?php echo e($wk['thumbnail']); ?>">
                    <?php else: ?>
                    <img style="width: 100px;" src="https://barat.jakarta.go.id/storage/images/berita/<?php echo e($wk['img']); ?>">
                    <?php endif; ?>
                    <strong><a href="<?php echo e(asset('/berita/'.$wk['id'])); ?>"><?php echo Str::limit($wk['title'], 20); ?></a></strong>
                    <span class="pdate"><i class="fas fa-calendar-alt"></i> <?php echo e(\Carbon\Carbon::parse($wk['published_at'])->isoFormat('D MMMM Y')); ?></span>
                </li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>
</div><?php /**PATH /Users/bgsprtm/Herd/walkot-farm/resources/views/front/berita/sidebar.blade.php ENDPATH**/ ?>