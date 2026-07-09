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
                    Manage Reviews
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Approve, hide, add, search, or delete client reviews.
                </p>
            </div>

            <div class="flex items-center gap-3">
                <a href="<?php echo e(route('admin.dashboard')); ?>"
                   class="text-sm text-blue-700 hover:underline">
                    Back to Dashboard
                </a>

                <a href="<?php echo e(route('admin.reviews.create')); ?>"
                   class="rounded-lg bg-gray-900 px-4 py-2 text-white text-sm font-bold hover:bg-gray-800">
                    Add Review
                </a>
            </div>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-10 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <?php if(session('success')): ?>
                <div class="mb-6 rounded-xl bg-green-100 text-green-800 p-4 font-semibold">
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>

            <?php if(session('error')): ?>
                <div class="mb-6 rounded-xl bg-red-100 text-red-800 p-4 font-semibold">
                    <?php echo e(session('error')); ?>

                </div>
            <?php endif; ?>

            <div class="bg-white rounded-2xl shadow p-6 mb-8">
                <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-5">
                    <div>
                        <h3 class="text-lg font-black text-gray-900">
                            Search Reviews
                        </h3>

                        <p class="text-sm text-gray-500 mt-1">
                            Search by client name, email, package, title, or review comment.
                        </p>
                    </div>

                    <form method="GET"
                          action="<?php echo e(route('admin.reviews.index')); ?>"
                          class="w-full lg:w-auto flex flex-col md:flex-row gap-3">
                        <input
                            type="text"
                            name="search"
                            value="<?php echo e($search ?? ''); ?>"
                            placeholder="Search reviews..."
                            class="w-full md:w-80 rounded-lg border-gray-300 focus:border-gray-900 focus:ring-gray-900"
                        >

                        <select
                            name="status"
                            class="rounded-lg border-gray-300 focus:border-gray-900 focus:ring-gray-900"
                        >
                            <option value="">All Reviews</option>
                            <option value="pending" <?php if(($status ?? '') === 'pending'): echo 'selected'; endif; ?>>
                                Pending Approval
                            </option>
                            <option value="approved" <?php if(($status ?? '') === 'approved'): echo 'selected'; endif; ?>>
                                Approved
                            </option>
                        </select>

                        <button type="submit"
                                class="rounded-lg bg-gray-900 px-5 py-2 text-white font-bold hover:bg-gray-800">
                            Filter
                        </button>

                        <a href="<?php echo e(route('admin.reviews.index')); ?>"
                           class="rounded-lg bg-gray-200 px-5 py-2 text-gray-900 font-bold text-center hover:bg-gray-300">
                            Reset
                        </a>
                    </form>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow overflow-hidden">
                <div class="p-6 border-b">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <div>
                            <h3 class="text-lg font-black text-gray-900">
                                Reviews
                            </h3>

                            <p class="text-sm text-gray-500">
                                Approved reviews appear on the public homepage.
                            </p>
                        </div>

                        <div class="text-sm text-gray-500">
                            Showing <?php echo e($reviews->count()); ?> of <?php echo e($reviews->total()); ?> reviews
                        </div>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-900 text-white">
                            <tr>
                                <th class="px-4 py-3 text-left">Client</th>
                                <th class="px-4 py-3 text-left">Package</th>
                                <th class="px-4 py-3 text-left">Rating</th>
                                <th class="px-4 py-3 text-left">Review</th>
                                <th class="px-4 py-3 text-left">Photo</th>
                                <th class="px-4 py-3 text-left">Status</th>
                                <th class="px-4 py-3 text-left">Date</th>
                                <th class="px-4 py-3 text-left">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200">
                            <?php $__empty_1 = true; $__currentLoopData = $reviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-4 align-top">
                                        <strong class="block text-gray-900">
                                            <?php echo e($review->user?->name ?? 'Unknown client'); ?>

                                        </strong>

                                        <span class="text-gray-500 break-all">
                                            <?php echo e($review->user?->email ?? 'No email'); ?>

                                        </span>
                                    </td>

                                    <td class="px-4 py-4 align-top">
                                        <?php echo e($review->package?->title ?? 'No package'); ?>

                                    </td>

                                    <td class="px-4 py-4 align-top">
                                        <span class="text-yellow-500 text-lg whitespace-nowrap">
                                            <?php for($i = 1; $i <= 5; $i++): ?>
                                                <?php if($i <= $review->rating): ?>
                                                    ★
                                                <?php else: ?>
                                                    ☆
                                                <?php endif; ?>
                                            <?php endfor; ?>
                                        </span>
                                    </td>

                                    <td class="px-4 py-4 align-top max-w-md">
                                        <?php if($review->title): ?>
                                            <strong class="block text-gray-900">
                                                <?php echo e($review->title); ?>

                                            </strong>
                                        <?php endif; ?>

                                        <span class="text-gray-600 break-words">
                                            <?php echo e(\Illuminate\Support\Str::limit($review->comment, 140)); ?>

                                        </span>
                                    </td>
                                    <td class="px-4 py-4 align-top">
                                      <?php if($review->client_photo): ?>
                                     <a href="<?php echo e(asset($review->client_photo)); ?>"
                                        target="_blank"
                                        rel="noopener"
                                        class="group inline-block">
                                        <img src="<?php echo e(asset($review->client_photo)); ?>"
                                         alt="Review photo"
                                         class="h-20 w-28 rounded-xl border border-gray-200 object-cover shadow-sm transition group-hover:scale-105">

                                         <span class="mt-1 block text-xs font-bold text-blue-700 group-hover:underline">
                                           View full photo
                                        </span>
                                     </a>
                                       <?php else: ?>
                                         <span class="inline-flex rounded-full bg-gray-100 px-3 py-1 text-xs font-bold text-gray-500">
                                           No photo
                                         </span>
                                       <?php endif; ?>
                                    </td>

                                    <td class="px-4 py-4 align-top">
                                        <?php if($review->is_approved): ?>
                                            <span class="inline-flex items-center rounded-full border border-green-200 bg-green-100 px-3 py-1 text-xs font-bold text-green-800 whitespace-nowrap">
                                                Approved
                                            </span>
                                        <?php else: ?>
                                            <span class="inline-flex items-center rounded-full border border-yellow-200 bg-yellow-100 px-3 py-1 text-xs font-bold text-yellow-800 whitespace-nowrap">
                                                Pending Approval
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    <td class="px-4 py-4 align-top text-gray-500 whitespace-nowrap">
                                        <?php echo e($review->created_at->format('d M Y')); ?>

                                    </td>

                                    <td class="px-4 py-4 align-top">
                                        <div class="flex flex-wrap gap-2">
                                            <?php if($review->is_approved): ?>
                                                <form action="<?php echo e(route('admin.reviews.hide', $review)); ?>" method="POST">
                                                    <?php echo csrf_field(); ?>
                                                    <?php echo method_field('PATCH'); ?>

                                                    <button type="submit"
                                                            class="rounded-lg bg-yellow-600 px-4 py-2 text-white text-xs font-bold hover:bg-yellow-700">
                                                        Hide
                                                    </button>
                                                </form>
                                            <?php else: ?>
                                                <form action="<?php echo e(route('admin.reviews.approve', $review)); ?>" method="POST">
                                                    <?php echo csrf_field(); ?>
                                                    <?php echo method_field('PATCH'); ?>

                                                    <button type="submit"
                                                            class="rounded-lg bg-green-700 px-4 py-2 text-white text-xs font-bold hover:bg-green-800">
                                                        Approve
                                                    </button>
                                                </form>
                                            <?php endif; ?>

                                            <form action="<?php echo e(route('admin.reviews.destroy', $review)); ?>"
                                                  method="POST">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>

                                                <button type="button"
                                                        class="js-delete-trigger rounded-lg bg-red-700 px-4 py-2 text-white text-xs font-bold hover:bg-red-800"
                                                        data-delete-modal-title="Delete Review"
                                                        data-delete-title="<?php echo e($review->title ?? $review->user?->name ?? 'this review'); ?>">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="8" class="px-4 py-10 text-center text-gray-500">
                                        No reviews found.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="p-6 border-t">
                    <?php echo e($reviews->links()); ?>

                </div>
            </div>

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
<?php endif; ?><?php /**PATH C:\Users\Next Level Pc\Desktop\l\project\team-chalie\resources\views/admin/reviews/index.blade.php ENDPATH**/ ?>