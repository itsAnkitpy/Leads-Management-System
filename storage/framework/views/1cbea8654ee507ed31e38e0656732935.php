<div class="space-y-6">
    <div>
        <label for="status_id" class="block text-sm font-medium text-secondary-700 mb-2">
            Status <span class="text-danger-500">*</span>
        </label>
        <select name="status_id" id="status_id" required class="form-input w-full">
            <option value="" selected disabled>Select a status</option>
            <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($status->id); ?>" <?php echo e((isset($notificationTrigger) && $notificationTrigger->status_id == $status->id) || (isset($trigger) && $trigger->status_id == $status->id) || old('status_id') == $status->id ? 'selected' : ''); ?>>
                    <?php echo e($status->name); ?>

                </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <?php $__errorArgs = ['status_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div>
        <label for="template_id" class="block text-sm font-medium text-secondary-700 mb-2">
            Notification Template <span class="text-danger-500">*</span>
        </label>
        <select name="template_id" id="template_id" required class="form-input w-full">
            <option value="" selected disabled>Select a template</option>
            <?php $__currentLoopData = $templates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $template): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($template->id); ?>" <?php echo e((isset($notificationTrigger) && $notificationTrigger->template_id == $template->id) || (isset($trigger) && $trigger->template_id == $template->id) || old('template_id') == $template->id ? 'selected' : ''); ?>>
                    <?php echo e($template->name); ?> (<?php echo e(ucfirst($template->type)); ?>)
                </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <?php $__errorArgs = ['template_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
</div>
<?php /**PATH /Users/apple/projects/leadcheck-modern/resources/views/masters/notification-triggers/form.blade.php ENDPATH**/ ?>