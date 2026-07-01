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
            <?php echo e(__('Hospital Admin Panel')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <div class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <a href="/admin/doctors" class="block rounded-lg bg-indigo-600 p-8 text-white shadow-sm transition hover:bg-indigo-700 hover:shadow-lg">
                    <div class="text-5xl font-bold">D</div>
                    <h3 class="mt-6 text-2xl font-semibold">Manage Doctors</h3>
                    <p class="mt-3 text-indigo-100">Create doctor accounts and view existing doctors.</p>
                </a>

                <a href="/admin/patients" class="block rounded-lg bg-purple-600 p-8 text-white shadow-sm transition hover:bg-purple-700 hover:shadow-lg">
                    <div class="text-5xl font-bold">P</div>
                    <h3 class="mt-6 text-2xl font-semibold">Manage Patients</h3>
                    <p class="mt-3 text-purple-100">View registered patient accounts.</p>
                </a>

                <a href="/admin/appointments" class="block rounded-lg bg-orange-500 p-8 text-white shadow-sm transition hover:bg-orange-600 hover:shadow-lg">
                    <div class="text-5xl font-bold">A</div>
                    <h3 class="mt-6 text-2xl font-semibold">Manage Appointments</h3>
                    <p class="mt-3 text-orange-50">Approve or reject pending appointment requests.</p>
                </a>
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
<?php /**PATH C:\Users\wwwan\hospital-management-system\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>