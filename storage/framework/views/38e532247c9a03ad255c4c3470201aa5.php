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
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight"><?php echo e(__('Manage Patients')); ?></h2>
            <a href="<?php echo e(route('admin.patients.create')); ?>" class="rounded-md bg-purple-600 px-4 py-2 text-sm font-semibold text-white hover:bg-purple-700">Add Patient</a>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <?php if(session('success')): ?>
                <div class="mb-4 rounded-md bg-green-100 p-4 text-green-800"><?php echo e(session('success')); ?></div>
            <?php endif; ?>

            <div class="space-y-4">
                <?php $__empty_1 = true; $__currentLoopData = $patients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $patient): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="rounded-lg bg-white p-6 shadow-sm">
                        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900"><?php echo e($patient->name); ?></h3>
                                <p class="text-sm text-gray-500"><?php echo e($patient->email); ?></p>
                                <p class="mt-1 text-sm text-gray-600">Phone: <?php echo e($patient->patient?->phone ?? '-'); ?></p>
                            </div>
                            <div class="flex gap-2">
                                <a href="<?php echo e(route('admin.patients.edit', $patient)); ?>" class="rounded-md bg-blue-600 px-3 py-1 text-sm text-white hover:bg-blue-700">Edit</a>
                                <form method="POST" action="<?php echo e(route('admin.patients.destroy', $patient)); ?>">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button class="rounded-md bg-red-600 px-3 py-1 text-sm text-white hover:bg-red-700">Delete</button>
                                </form>
                            </div>
                        </div>

                        <form method="POST" action="<?php echo e(route('admin.patients.bills.store', $patient)); ?>" class="mt-5 grid grid-cols-1 gap-3 md:grid-cols-4">
                            <?php echo csrf_field(); ?>
                            <input name="amount" type="number" min="0" step="0.01" required placeholder="Bill amount" class="rounded-md border-gray-300 shadow-sm">
                            <input name="description" placeholder="Bill description" class="rounded-md border-gray-300 shadow-sm md:col-span-2">
                            <button class="rounded-md bg-amber-500 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-600">Generate Bill</button>
                        </form>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="rounded-lg bg-white p-6 text-center text-gray-500 shadow-sm">No patients found.</div>
                <?php endif; ?>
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
<?php endif; ?>
<?php /**PATH C:\Users\wwwan\hospital-management-system\resources\views/admin/patients/index.blade.php ENDPATH**/ ?>