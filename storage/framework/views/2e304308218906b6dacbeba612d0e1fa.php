<?php $__env->startSection('title', 'Profile'); ?>
<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between mb-4">
    <h4>My Profile</h4>
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update', $user)): ?>
    <a href="<?php echo e(route('profile.edit')); ?>" class="btn btn-outline-primary btn-sm">Edit Profile</a>
    <?php else: ?>
    <span class="text-muted small align-self-center">Contact an administrator to update your profile.</span>
    <?php endif; ?>
</div>
<div class="card stat-card">
    <div class="card-body">
        <p><strong>Username:</strong> <?php echo e($user->username); ?></p>
        <p><strong>Name:</strong> <?php echo e($user->name); ?></p>
        <p><strong>Email:</strong> <?php echo e($user->email); ?></p>
        <p><strong>Phone:</strong> <?php echo e($user->phone ?? '-'); ?></p>
        <p><strong>Role:</strong> <?php echo e($user->role->label()); ?></p>
        <p><strong>Region:</strong> <?php echo e($user->region?->name ?? '-'); ?></p>
        <p><strong>Zone:</strong> <?php echo e($user->zone?->name ?? '-'); ?></p>
        <p><strong>District:</strong> <?php echo e($user->district?->name ?? '-'); ?></p>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/mac/Desktop/jeje/minu/resources/views/profile/show.blade.php ENDPATH**/ ?>