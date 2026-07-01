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
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            <?php echo e(__('Doctor Dashboard')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <?php if(session('success')): ?>
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-md"><?php echo e(session('success')); ?></div>
            <?php endif; ?>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 space-y-6">
                    <h3 class="text-lg font-semibold text-gray-900">Approved Appointments</h3>

                    <?php $__empty_1 = true; $__currentLoopData = $appointments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $appointment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-2">
                                <div>
                                    <p class="font-semibold text-gray-900"><?php echo e($appointment->patient?->user?->name ?? 'Unknown patient'); ?></p>
                                    <p class="text-sm text-gray-500"><?php echo e($appointment->appointment_date?->format('M d, Y h:i A')); ?></p>
                                    <p class="mt-1 text-sm text-gray-700"><?php echo e($appointment->reason ?? 'No reason provided.'); ?></p>
                                </div>
                                <span class="text-sm font-medium text-green-700 bg-green-100 px-3 py-1 rounded-full">Approved</span>
                            </div>

                            <form method="POST" action="<?php echo e(route('doctor.prescriptions.store', $appointment)); ?>" class="mt-4 grid grid-cols-1 gap-4">
                                <?php echo csrf_field(); ?>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Diagnosis</label>
                                    <input name="diagnosis" value="<?php echo e(old('diagnosis', $appointment->prescription?->diagnosis)); ?>" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Medicine Details</label>
                                    <textarea name="medicines" rows="3" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"><?php echo e(old('medicines', $appointment->prescription?->medicines)); ?></textarea>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Notes</label>
                                    <textarea name="notes" rows="2" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"><?php echo e(old('notes', $appointment->prescription?->notes)); ?></textarea>
                                </div>
                                <div>
                                    <button class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                                        Save Prescription
                                    </button>
                                </div>
                            </form>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="text-gray-500">No approved appointments assigned to you.</p>
                    <?php endif; ?>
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
<?php endif; ?>
<?php /**PATH C:\Users\wwwan\hospital-management-system\resources\views/doctor/dashboard.blade.php ENDPATH**/ ?>