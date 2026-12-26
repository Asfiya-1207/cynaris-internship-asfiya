

<?php $__env->startSection('title', $post->title . ' | Portfolio CMS'); ?>

<?php $__env->startSection('content'); ?>
<div style="margin-bottom:20px;">
    <a href="<?php echo e(route('posts.index')); ?>">← Back to My Portfolio</a>
</div>

<div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;">
        <span class="badge"><?php echo e($post->category); ?></span>

        <span class="badge <?php echo e($post->status === 'published' ? 'badge-published' : 'badge-draft'); ?>">
            <?php echo e(ucfirst($post->status)); ?>

        </span>
    </div>

    <h1 style="margin-top:22px;"><?php echo e($post->title); ?></h1>

    <p class="muted">
        Created <?php echo e($post->created_at->format('d M Y')); ?>

        <?php if($post->updated_at->ne($post->created_at)): ?>
            · Updated <?php echo e($post->updated_at->format('d M Y')); ?>

        <?php endif; ?>
    </p>

    <div style="margin:28px 0;overflow-wrap:anywhere;">
        <h2>About this project</h2>
        <p style="white-space:pre-line;"><?php echo e($post->content); ?></p>
    </div>

    <?php if($post->live_url || $post->github_url): ?>
        <div style="margin:28px 0;">
            <h2>Project Links</h2>

            <div class="project-links">
                <?php if($post->live_url): ?>
                    <a href="<?php echo e($post->live_url); ?>" target="_blank" rel="noopener noreferrer"
                       class="btn btn-primary">View Live Demo ↗</a>
                <?php endif; ?>

                <?php if($post->github_url): ?>
                    <a href="<?php echo e($post->github_url); ?>" target="_blank" rel="noopener noreferrer"
                       class="btn btn-secondary">View GitHub Repository ↗</a>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>

    <div class="form-actions">
        <a href="<?php echo e(route('posts.edit', $post)); ?>" class="btn btn-primary">Edit Project</a>

        <form action="<?php echo e(route('posts.destroy', $post)); ?>" method="POST"
              onsubmit="return confirm('Are you sure you want to delete this project?');">
            <?php echo csrf_field(); ?>
            <?php echo method_field('DELETE'); ?>
            <button type="submit" class="btn btn-danger">Delete Project</button>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Admin\Desktop\cynaris-internship-asfiya\week-4\Portfolio CMS(day-5)\resources\views/posts/show.blade.php ENDPATH**/ ?>