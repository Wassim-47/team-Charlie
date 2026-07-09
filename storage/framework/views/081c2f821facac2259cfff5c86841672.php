<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('header', null, []); ?> 
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Add Review
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Add a manual review from the admin dashboard.
                </p>
            </div>

            <a href="<?php echo e(route('admin.reviews.index')); ?>"
               class="text-sm text-blue-700 hover:underline">
                Back to Reviews
            </a>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-10 bg-gray-100 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <?php if($errors->any()): ?>
                <div class="mb-6 rounded-lg bg-red-100 text-red-800 p-4">
                    <strong>Please fix these errors:</strong>

                    <ul class="mt-2 list-disc list-inside text-sm">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="<?php echo e(route('admin.reviews.store')); ?>"
                  method="POST"
                  enctype="multipart/form-data"
                  class="bg-white rounded-xl shadow p-6 space-y-5">
                <?php echo csrf_field(); ?>

                <div>
                    <label class="block text-sm font-bold text-gray-700">
                        Client
                    </label>

                    <select name="user_id" required class="mt-1 w-full rounded-lg border-gray-300">
                        <option value="">Select client</option>

                        <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($user->id); ?>" <?php if(old('user_id') == $user->id): echo 'selected'; endif; ?>>
                                <?php echo e($user->name); ?> — <?php echo e($user->email); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700">
                        Package
                    </label>

                    <select name="tour_package_id" class="mt-1 w-full rounded-lg border-gray-300">
                        <option value="">No package</option>

                        <?php $__currentLoopData = $packages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $package): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($package->id); ?>" <?php if(old('tour_package_id') == $package->id): echo 'selected'; endif; ?>>
                                <?php echo e($package->title); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700">
                        Review Title
                    </label>

                    <input type="text"
                           name="title"
                           value="<?php echo e(old('title')); ?>"
                           placeholder="Amazing travel experience"
                           class="mt-1 w-full rounded-lg border-gray-300">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700">
                        Rating
                    </label>

                    <select name="rating" required class="mt-1 w-full rounded-lg border-gray-300">
                        <option value="5" <?php if(old('rating') == 5): echo 'selected'; endif; ?>>5 stars</option>
                        <option value="4" <?php if(old('rating') == 4): echo 'selected'; endif; ?>>4 stars</option>
                        <option value="3" <?php if(old('rating') == 3): echo 'selected'; endif; ?>>3 stars</option>
                        <option value="2" <?php if(old('rating') == 2): echo 'selected'; endif; ?>>2 stars</option>
                        <option value="1" <?php if(old('rating') == 1): echo 'selected'; endif; ?>>1 star</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700">
                        Comment
                    </label>

                    <textarea name="comment"
                              required
                              class="mt-1 w-full rounded-lg border-gray-300 min-h-[160px]"
                              placeholder="Write the review text..."><?php echo e(old('comment')); ?></textarea>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700">
                        Client Photo
                    </label>

                    <input
                        type="file"
                        name="client_photo"
                        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                        class="mt-1 w-full rounded-lg border-gray-300 shadow-sm focus:border-yellow-500 focus:ring-yellow-500"
                    >

                    <p class="mt-1 text-xs text-gray-500">
                        Optional. Accepted formats: JPG, JPEG, PNG, WEBP. Max size: 10MB.
                    </p>

                    <?php $__errorArgs = ['client_photo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="mt-1 text-sm font-semibold text-red-600"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <label class="flex items-center gap-3">
                    <input type="checkbox"
                           name="is_approved"
                           value="1"
                           class="rounded border-gray-300"
                           <?php if(old('is_approved', true)): echo 'checked'; endif; ?>>

                    <span class="text-sm font-bold text-gray-700">
                        Approved / visible on public website
                    </span>
                </label>

                <div class="flex items-center gap-3 pt-4">
                    <button type="submit"
                            class="rounded-lg bg-gray-900 px-5 py-3 text-white text-sm font-bold">
                        Save Review
                    </button>

                    <a href="<?php echo e(route('admin.reviews.index')); ?>"
                       class="text-sm text-gray-600 hover:underline">
                        Cancel
                    </a>
                </div>
            </form>

        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?><?php /**PATH C:\Users\Next Level Pc\Desktop\l\project\team-chalie\resources\views/admin/reviews/create.blade.php ENDPATH**/ ?>