<div>
    <label class="block text-sm font-medium text-gray-700">Name</label>
    <input name="name" value="<?php echo e(old('name', $patient?->name)); ?>" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
    <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div>
<div>
    <label class="block text-sm font-medium text-gray-700">Email</label>
    <input name="email" type="email" value="<?php echo e(old('email', $patient?->email)); ?>" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
    <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div>
<div class="grid grid-cols-1 gap-4 md:grid-cols-2">
    <div>
        <label class="block text-sm font-medium text-gray-700">Phone</label>
        <input name="phone" value="<?php echo e(old('phone', $patient?->patient?->phone)); ?>" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Date of Birth</label>
        <input name="date_of_birth" type="date" value="<?php echo e(old('date_of_birth', $patient?->patient?->date_of_birth)); ?>" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
    </div>
</div>
<div class="grid grid-cols-1 gap-4 md:grid-cols-2">
    <div>
        <label class="block text-sm font-medium text-gray-700">Gender</label>
        <select name="gender" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            <option value="">Select Gender</option>
            <option value="male" <?php if(old('gender', $patient?->patient?->gender) === 'male'): echo 'selected'; endif; ?>>Male</option>
            <option value="female" <?php if(old('gender', $patient?->patient?->gender) === 'female'): echo 'selected'; endif; ?>>Female</option>
            <option value="other" <?php if(old('gender', $patient?->patient?->gender) === 'other'): echo 'selected'; endif; ?>>Other</option>
        </select>
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Blood Group</label>
        <input name="blood_group" value="<?php echo e(old('blood_group', $patient?->patient?->blood_group)); ?>" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
    </div>
</div>
<div>
    <label class="block text-sm font-medium text-gray-700">Address</label>
    <textarea name="address" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"><?php echo e(old('address', $patient?->patient?->address)); ?></textarea>
</div>
<div class="grid grid-cols-1 gap-4 md:grid-cols-2">
    <div>
        <label class="block text-sm font-medium text-gray-700">Password <?php echo e($patient ? '(leave blank to keep current)' : ''); ?></label>
        <input name="password" type="password" <?php if(! $patient): ?> required <?php endif; ?> class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
        <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Confirm Password</label>
        <input name="password_confirmation" type="password" <?php if(! $patient): ?> required <?php endif; ?> class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
    </div>
</div>
<div class="flex gap-3">
    <button class="rounded-md bg-purple-600 px-4 py-2 text-sm font-semibold text-white hover:bg-purple-700"><?php echo e($button); ?></button>
    <a href="<?php echo e(route('admin.patients')); ?>" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">Cancel</a>
</div>
<?php /**PATH C:\Users\wwwan\hospital-management-system\resources\views/admin/patients/partials/form.blade.php ENDPATH**/ ?>