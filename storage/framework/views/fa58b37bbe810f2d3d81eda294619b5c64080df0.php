<ul class="pagination">
    <?php if($berita_paginate['pagination']['current_page'] >= 2): ?>
        <li class="page-item"><a class="page-link" href="<?php echo e(asset('/berita')); ?>?page=1"><i class="fa fa-angle-left"></i><i class="fa fa-angle-left"></i></a></li>
        <li class="page-item"><a class="page-link" href="<?php echo e(asset('/berita')); ?>?page=<?php echo e($berita_paginate['pagination']['current_page']-1); ?>"><i class="fa fa-angle-left"></i></a></li>
    <?php else: ?>
        <li class="page-item disabled"><a class="page-link" href="#"><i class="fa fa-angle-left"></i><i class="fa fa-angle-left"></i></a></li>
        <li class="page-item disabled"><a class="page-link" href="#"><i class="fa fa-angle-left"></i></a></li>
    <?php endif; ?>
    
    <?php if($berita_paginate['pagination']['current_page'] != 1 && $berita_paginate['pagination']['current_page'] != 2): ?>
        <li class="page-item "><a class="page-link" href="<?php echo e(asset('/berita')); ?>?page=<?php echo e($berita_paginate['pagination']['current_page']-2); ?>"><?php echo e($berita_paginate['pagination']['current_page']-2); ?></a></li>
    <?php endif; ?>
    <?php if($berita_paginate['pagination']['current_page'] >= 2): ?>
        <li class="page-item "><a class="page-link" href="<?php echo e(asset('/berita')); ?>?page=<?php echo e($berita_paginate['pagination']['current_page']-1); ?>"><?php echo e($berita_paginate['pagination']['current_page']-1); ?></a></li>
    <?php endif; ?>

    <li class="page-item active"><a class="page-link" href="#"><?php echo e($berita_paginate['pagination']['current_page']); ?></a></li>

    <?php if($berita_paginate['pagination']['current_page'] != $berita_paginate['pagination']['total_pages']): ?>
        <li class="page-item "><a class="page-link" href="<?php echo e(asset('/berita')); ?>?page=<?php echo e($berita_paginate['pagination']['current_page']+1); ?>"><?php echo e($berita_paginate['pagination']['current_page']+1); ?></a></li>
        <?php if($berita_paginate['pagination']['current_page']+1 != $berita_paginate['pagination']['total_pages']): ?>
            <li class="page-item "><a class="page-link" href="<?php echo e(asset('/berita')); ?>?page=<?php echo e($berita_paginate['pagination']['current_page']+2); ?>"><?php echo e($berita_paginate['pagination']['current_page']+2); ?></a></li>
        <?php endif; ?>
        <li class="page-item"><a class="page-link" href="<?php echo e(asset('/berita')); ?>?page=<?php echo e($berita_paginate['pagination']['current_page']+1); ?>"><i class="fa fa-angle-right"></i></a></li>
        <li class="page-item"><a class="page-link" href="<?php echo e(asset('/berita')); ?>?page=<?php echo e($berita_paginate['pagination']['total_pages']); ?>"><i class="fa fa-angle-right"></i><i class="fa fa-angle-right"></i></a></li>
    <?php else: ?>
        <li class="page-item disabled"><a class="page-link" href="#"><i class="fa fa-angle-right"></i></a></li>
        <li class="page-item disabled"><a class="page-link" href="#"><i class="fa fa-angle-right"></i><i class="fa fa-angle-right"></i></a></li>
    <?php endif; ?>
</ul><?php /**PATH /Users/bgsprtm/Herd/walkot-farm/resources/views/front/berita/pagination.blade.php ENDPATH**/ ?>