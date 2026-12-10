<?php if($paginator->hasPages()): ?>
    
    <ul class="pagination">
    <?php if($paginator->onFirstPage()): ?>
    <li class="page-item disabled">
        <a class="page-link" aria-label="Next">
            <i class="fas fa-angle-left"></i> 
        </a> 
    </li>
    <?php else: ?>
        <li class="page-item">
            <a class="page-link" href="<?php echo e($paginator->previousPageUrl()); ?>" aria-label="Next">
                <i class="fas fa-angle-left"></i> 
            </a> 
        </li>
    <?php endif; ?>

    
    <?php $__currentLoopData = $elements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $element): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        
        <?php if(is_string($element)): ?>
            <li class="page-item disabled">
                <span aria-current="page">
                    <a class="page-link" href="#"><?php echo e($element); ?></a>
                </span>
            </li>
        <?php endif; ?>

        
        <?php if(is_array($element)): ?>
            <?php $__currentLoopData = $element; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if($page == $paginator->currentPage()): ?>
                <li class="page-item active disabled">
                    <span aria-current="page">
                        <a class="page-link" href="#"><?php echo e($page); ?></a>
                    </span>
                </li>
                <?php else: ?>
                <li class="page-item">
                    <a href="<?php echo e($url); ?>" class="page-link" aria-label="<?php echo e(__('Go to page :page', ['page' => $page])); ?>">
                        <?php echo e($page); ?>

                    </a>
                </li>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endif; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    
    
    <?php if($paginator->hasMorePages()): ?>
        <li class="page-item">
            <a class="page-link" href="<?php echo e($paginator->nextPageUrl()); ?>" aria-label="Next">
                <i class="fas fa-angle-right"></i> 
            </a> 
        </li>
    <?php else: ?>
        <li class="page-item disabled">
            <a class="page-link" aria-label="Next">
                <i class="fas fa-angle-right"></i> 
            </a> 
        </li>
    <?php endif; ?>
    </ul>
<?php endif; ?>
<?php /**PATH /Users/bgsprtm/Herd/walkot-farm/resources/views/vendor/pagination/tailwind.blade.php ENDPATH**/ ?>