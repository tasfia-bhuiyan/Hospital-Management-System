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
        <h2 class="font-semibold text-xl text-gray-800 leading-tight"><?php echo e(__('Patient Dashboard')); ?></h2>
     <?php $__env->endSlot(); ?>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <?php if(session('success')): ?>
                <div class="rounded-md bg-green-100 p-4 text-green-800"><?php echo e(session('success')); ?></div>
            <?php endif; ?>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                <div class="rounded-lg bg-white p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-gray-900">Book Appointment</h3>

                    <form method="POST" action="<?php echo e(route('patient.appointments.store')); ?>" class="mt-4 space-y-4">
                        <?php echo csrf_field(); ?>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Department</label>
                            <select id="department-select" name="department_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                <option value="">Select Department</option>
                                <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $department): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($department->id); ?>"><?php echo e($department->name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <?php $__errorArgs = ['department_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Doctor</label>
                            <select id="doctor-select" name="doctor_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                <option value="">Select a department first</option>
                                <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $department): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php $__currentLoopData = $department->doctors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doctor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($doctor->id); ?>" data-department="<?php echo e($department->id); ?>" class="hidden">
                                            <?php echo e($doctor->user?->name); ?> - <?php echo e($doctor->specialization); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <?php $__errorArgs = ['doctor_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Appointment Date</label>
                            <input type="datetime-local" name="appointment_date" value="<?php echo e(old('appointment_date')); ?>" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            <?php $__errorArgs = ['appointment_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Reason</label>
                            <textarea name="reason" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"><?php echo e(old('reason')); ?></textarea>
                        </div>

                        <button class="w-full rounded-md bg-purple-600 px-4 py-2 font-semibold text-white hover:bg-purple-700">Book Appointment</button>
                    </form>
                </div>

                <div class="rounded-lg bg-white p-6 shadow-sm lg:col-span-2">
                    <h3 class="mb-4 text-lg font-semibold text-gray-900">Appointment Status</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead>
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Doctor</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Department</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Date</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Status</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Prescription</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <?php $__empty_1 = true; $__currentLoopData = $appointments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $appointment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td class="px-4 py-3"><?php echo e($appointment->doctor?->user?->name ?? '-'); ?></td>
                                        <td class="px-4 py-3"><?php echo e($appointment->doctor?->department?->name ?? '-'); ?></td>
                                        <td class="px-4 py-3"><?php echo e($appointment->appointment_date?->format('M d, Y h:i A')); ?></td>
                                        <td class="px-4 py-3 capitalize"><?php echo e($appointment->status); ?></td>
                                        <td class="px-4 py-3">
                                            <?php if($appointment->status === 'approved' && $appointment->prescription): ?>
                                                <a href="<?php echo e(route('patient.prescriptions.show', $appointment->prescription)); ?>" class="rounded-md bg-purple-600 px-3 py-1 text-sm text-white hover:bg-purple-700">Download/View Prescription</a>
                                            <?php else: ?>
                                                <span class="text-sm text-gray-500">Not available</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">No appointments booked yet.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="rounded-lg bg-white p-6 shadow-sm">
                <div class="mb-4 flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900">Bills Generated by Admin</h3>
                    <a href="<?php echo e(route('patient.bills')); ?>" class="text-sm font-semibold text-purple-700 hover:text-purple-900">View All Bills</a>
                </div>
                <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                    <?php $__empty_1 = true; $__currentLoopData = $bills->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bill): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="rounded-lg border border-gray-200 p-4">
                            <p class="text-2xl font-bold text-gray-900"><?php echo e(number_format($bill->amount, 2)); ?></p>
                            <p class="mt-1 text-sm text-gray-600"><?php echo e($bill->description ?? 'Hospital bill'); ?></p>
                            <p class="mt-3 text-xs font-semibold uppercase text-gray-500"><?php echo e($bill->status); ?></p>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="text-gray-500">No bills found.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const departmentSelect = document.getElementById('department-select');
            const doctorSelect = document.getElementById('doctor-select');
            const doctorOptions = Array.from(doctorSelect.querySelectorAll('option[data-department]'));

            departmentSelect.addEventListener('change', function () {
                const departmentId = departmentSelect.value;
                doctorSelect.value = '';

                doctorOptions.forEach(function (option) {
                    const visible = option.dataset.department === departmentId;
                    option.hidden = !visible;
                    option.disabled = !visible;
                });

                doctorSelect.querySelector('option[value=""]').textContent = departmentId ? 'Select Doctor' : 'Select a department first';
            });
        });
    </script>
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
<?php /**PATH C:\Users\wwwan\hospital-management-system\resources\views/dashboard.blade.php ENDPATH**/ ?>