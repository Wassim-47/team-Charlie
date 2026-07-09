<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title><?php echo e(config('app.name', 'Randot Travel')); ?></title>

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-100">
        <?php echo $__env->make('layouts.navigation', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <?php if(isset($header)): ?>
            <header class="bg-white shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    <?php echo e($header); ?>

                </div>
            </header>
        <?php endif; ?>

        <main>
            <?php echo e($slot); ?>

        </main>
    </div>

    <div id="globalDeleteModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 px-4">
        <div class="w-full max-w-md overflow-hidden rounded-2xl bg-white shadow-2xl">
            <div class="bg-gray-900 px-6 py-5">
                <h3 class="text-lg font-black text-white" id="globalDeleteTitle">Confirm Delete</h3>
                <p class="mt-1 text-sm text-gray-300">Please confirm this action before continuing.</p>
            </div>

            <div class="px-6 py-5">
                <p class="text-gray-700">
                    Are you sure you want to delete
                    <strong id="globalDeleteName" class="text-gray-900">this item</strong>?
                </p>

                <p class="mt-3 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                    This action cannot be undone.
                </p>
            </div>

            <div class="flex justify-end gap-3 bg-gray-50 px-6 py-4">
                <button type="button" id="globalDeleteCancel" class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-bold text-gray-700 hover:bg-gray-100">
                    Cancel
                </button>

                <button type="button" id="globalDeleteConfirm" class="rounded-lg bg-red-700 px-4 py-2 text-sm font-bold text-white hover:bg-red-800">
                    Yes, Delete
                </button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modal = document.getElementById('globalDeleteModal');
            const itemName = document.getElementById('globalDeleteName');
            const title = document.getElementById('globalDeleteTitle');
            const cancelButton = document.getElementById('globalDeleteCancel');
            const confirmButton = document.getElementById('globalDeleteConfirm');
            let selectedForm = null;

            function openDeleteModal(button) {
                selectedForm = button.closest('form');
                title.textContent = button.dataset.deleteModalTitle || 'Confirm Delete';
                itemName.textContent = button.dataset.deleteTitle || button.dataset.requestTitle || 'this item';
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }

            function closeDeleteModal() {
                selectedForm = null;
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }

            document.querySelectorAll('.js-delete-trigger, .open-delete-modal').forEach(function (button) {
                button.addEventListener('click', function () {
                    openDeleteModal(button);
                });
            });

            cancelButton.addEventListener('click', closeDeleteModal);

            confirmButton.addEventListener('click', function () {
                if (selectedForm) {
                    selectedForm.submit();
                }
            });

            modal.addEventListener('click', function (event) {
                if (event.target === modal) {
                    closeDeleteModal();
                }
            });
        });
    </script>
</body>
</html>
<?php /**PATH C:\Users\Next Level Pc\Desktop\l\project\team-chalie\resources\views/layouts/app.blade.php ENDPATH**/ ?>