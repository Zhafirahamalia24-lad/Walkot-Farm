<footer class="footer">
    <div class="footer-top wf100">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="footer-widget">
                        <h4 class="wow fadeIn" data-wow-delay="0.2s">Sejarah Singkat</h4>
                        <p class="wow fadeIn" data-wow-delay="0.3s">Walkot Farm dicanangkan oleh Wali Kota Administrasi Jakarta Barat H. Rustam Effendi, Jumat 13 Desember 2019 di halaman Kantor Walikota, Walkot Farm merupakan metode pertanian berbasis teknologi.</p>
                        <a href="<?php echo e(asset('/tentang')); ?>" class="lm wow fadeIn" data-wow-delay="0.4s">Baca Selengkapnya</a>
                    <div class="d-flex mt-4 wow fadeIn" data-wow-delay="0.5s">
                        <a class="btn success btn-square me-2" target="_blank" href="https://www.facebook.com/kotaadmjakartabarat"><i class="fab fa-facebook-f fw-normal"></i></a>
                        <a class="btn success btn-square me-2" target="_blank" href="https://twitter.com/kotajakbar"><i class="fab fa-x-twitter fw-normal"></i></a>
                        <a class="btn success btn-square me-2" target="_blank" href="https://www.youtube.com/channel/UChXtiMFK84Q1od1R_SvEbuQ"><i class="fab fa-youtube fw-normal"></i></a>
                        <a class="btn success btn-square me-2" target="_blank" href="https://instagram.com/kotajakartabarat"><i class="fab fa-instagram fw-normal"></i></a>
                        <a class="btn success btn-square me-2" target="_blank" href="https://www.tiktok.com/@kotajakbar"><i class="fab fa-tiktok fw-normal"></i></a>
                    </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="footer-widget">
                        <h4 class="wow fadeIn" data-wow-delay="0.5s">Berita Terbaru</h4>
                        <ul class="lastest-products">
                            <?php $__currentLoopData = $footer['berita']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $fk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php if($index == 3): ?>
                                <?php break; ?>
                            <?php endif; ?>
                            <li class="wow fadeIn" data-wow-delay="0.6s">
                                <?php if($fk['thumbnail']): ?>
                                <img style="width: 80px;" src="https://barat.jakarta.go.id/storage/images/berita/thumbnail/<?php echo e($fk['thumbnail']); ?>">
                                <?php else: ?>
                                <img src="https://barat.jakarta.go.id/storage/images/berita/<?php echo e($fk['img']); ?>">
                                <?php endif; ?>
                                <strong><a href="<?php echo e(asset('/berita/'.$fk['id'])); ?>"><?php echo Str::limit($fk['title'], 30); ?></a></strong>
                                <span class="pdate"><i>Published:</i> <?php echo e(\Carbon\Carbon::parse($fk['published_at'])->isoFormat('D MMMM Y')); ?></span>
                            </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="footer-widget">
                        <div id="fpro-slider" class="owl-carousel owl-theme wow fadeIn" data-wow-delay="0.7s">
                            <?php $__currentLoopData = $footer['tanaman']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ft): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="item">
                                <div class="f-product">
                                    <img style="height: 350px; object-fit: cover;" src="<?php echo e(asset('storage/images/tanaman/'.$ft->gambar)); ?>" alt="">
                                    <div class="fp-text">
                                        <h6><a href="<?php echo e(asset('tanaman/detail/'.$ft->id_tanaman)); ?>"><?php echo e($ft->nama_tanaman_indonesia); ?></a></h6>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-copyr wf100">
        <div class="container">
            <div class="row">
                <div class="col">
                    <p style="text-align: center;">© 2025 SUDIS KOMINFOTIK JAKARTA BARAT, ALL RIGHTS RESERVED</p>
                </div>
            </div>
        </div>
    </div>
</footer>
<?php /**PATH /Users/bgsprtm/Herd/walkot-farm/resources/views/front/footer.blade.php ENDPATH**/ ?>