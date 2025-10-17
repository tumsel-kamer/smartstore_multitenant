

<?php
    $sizes = [
        'xs' => '24px',
        'sm' => '32px',
        'md' => '48px',
        'lg' => '64px',
        'xl' => '96px',
    ];
    
    $size = $size ?? 'md';
    $dimension = $sizes[$size] ?? $sizes['md'];
    $user = $user ?? auth()->user();
    $showName = $showName ?? false;
    $classes = $classes ?? '';
    
    // Générer les initiales à partir du nom
    $nameParts = explode(' ', $user->name);
    $initials = strtoupper(
        (isset($nameParts[0]) ? substr($nameParts[0], 0, 1) : '') . 
        (isset($nameParts[1]) ? substr($nameParts[1], 0, 1) : '')
    );
    if (strlen($initials) === 0) {
        $initials = strtoupper(substr($user->name, 0, 2));
    }
?>

<div class="d-inline-flex align-items-center <?php echo e($classes); ?>">
    <?php if($user->profile_photo_path && file_exists(public_path($user->profile_photo_path))): ?>
        
        <img src="<?php echo e(asset($user->profile_photo_path)); ?>" 
             alt="<?php echo e($user->name); ?>" 
             class="rounded-circle user-avatar"
             style="width: <?php echo e($dimension); ?>; height: <?php echo e($dimension); ?>; object-fit: cover;"
             onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
        
        <div class="rounded-circle bg-primary text-white align-items-center justify-content-center user-avatar-initials"
             style="width: <?php echo e($dimension); ?>; height: <?php echo e($dimension); ?>; font-size: calc(<?php echo e($dimension); ?> / 2.5); display: none;">
            <span><?php echo e($initials); ?></span>
        </div>
    <?php else: ?>
        
        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center user-avatar-initials"
             style="width: <?php echo e($dimension); ?>; height: <?php echo e($dimension); ?>; font-size: calc(<?php echo e($dimension); ?> / 2.5);">
            <span><?php echo e($initials); ?></span>
        </div>
    <?php endif; ?>
    
    <?php if($showName): ?>
        <span class="ms-2 fw-semibold"><?php echo e($user->name); ?></span>
    <?php endif; ?>
</div>

<style>
    .user-avatar {
        border: 2px solid #fff;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }
    
    .user-avatar-initials {
        font-weight: 600;
        border: 2px solid #fff;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }
</style><?php /**PATH C:\xampp\htdocs\smartstore\resources\views/components/avatar.blade.php ENDPATH**/ ?>