<article class="package-card">
    <div
        class="package-image"
        style="--card-image: url('<?php echo e($package->image ? asset($package->image) : asset('images/packages/default-package.jpg')); ?>');"
    ></div>

    <div class="package-body">
        <span><?php echo e($package->service?->translated('name') ?? __('site.packages')); ?></span>

        <h3><?php echo e($package->translated('title')); ?></h3>

        <p><?php echo e($package->translated('description')); ?></p>

        <?php if($package->translated('long_description')): ?>
            <p><?php echo e($package->translated('long_description')); ?></p>
        <?php endif; ?>

        <div class="package-meta">
            <?php if($package->duration_days): ?>
                <span class="pill"><?php echo e($package->duration_days); ?> <?php echo e(__('site.days')); ?></span>
            <?php endif; ?>

            <?php if($package->translated('destination')): ?>
                <span class="pill"><?php echo e($package->translated('destination')); ?></span>
            <?php endif; ?>

            <?php if($package->price_range): ?>
                <span class="pill"><?php echo e($package->price_range); ?></span>
            <?php endif; ?>
        </div>

        <?php
            $publicHighlights = collect($package->translatedList('highlights'))->take(3);
            $publicItinerary = collect($package->translatedList('itinerary'))->take(3);
        ?>

        <?php if($publicHighlights->count() > 0): ?>
            <div class="detail-box">
                <strong><?php echo e(__('site.highlights')); ?></strong>
                <ul>
                    <?php $__currentLoopData = $publicHighlights; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $highlight): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($highlight); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if($publicItinerary->count() > 0): ?>
            <div class="detail-box">
                <strong><?php echo e(__('site.itinerary_sample')); ?></strong>
                <ul>
                    <?php $__currentLoopData = $publicItinerary; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($item); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="hero-actions">
            <a href="#package-request" class="btn btn-gold" onclick="selectPackageForRequest(event, '<?php echo e($package->id); ?>')">
                <?php echo e(__('site.request_package')); ?>

            </a>
        </div>
    </div>
</article>
<?php /**PATH C:\Users\Next Level Pc\Desktop\l\project\team-chalie\resources\views/partials/package-card.blade.php ENDPATH**/ ?>