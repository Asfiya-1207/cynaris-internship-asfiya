

<?php $__env->startSection('title', 'My Portfolio | Portfolio CMS'); ?>

<?php $__env->startSection('content'); ?>
<div class="dashboard-header" style="display:flex;justify-content:space-between;align-items:center;gap:18px;flex-wrap:wrap;">
    <div>
        <h1>My Portfolio</h1>
        <p class="subtitle">Manage your projects and showcase what you've built.</p>
    </div>

    <a href="<?php echo e(route('posts.create')); ?>" class="btn btn-primary">+ Add Project</a>
</div>

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:16px;margin:26px 0;">
    <div class="card">
        <p class="muted">Total Projects</p>
        <h2><?php echo e($posts->total()); ?></h2>
    </div>
    <div class="card">
        <p class="muted">Current Page</p>
        <h2><?php echo e($posts->currentPage()); ?></h2>
    </div>
    <div class="card">
        <p class="muted">Projects Per Page</p>
        <h2><?php echo e($posts->count()); ?></h2>
    </div>
</div>

<?php if($posts->isEmpty()): ?>
    <div class="card empty-state">
        <h2>Your portfolio starts here</h2>
        <p>You haven't added any projects yet. Add your first project to showcase your work.</p>
        <a href="<?php echo e(route('posts.create')); ?>" class="btn btn-primary">Create Your First Project</a>
    </div>
<?php else: ?>
    <div class="project-grid">
        <?php $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <article class="card project-card">
                <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;flex-wrap:wrap;">
                    <span class="badge"><?php echo e($post->category); ?></span>
                    <span class="badge <?php echo e($post->status === 'published' ? 'badge-published' : 'badge-draft'); ?>">
                        <?php echo e(ucfirst($post->status)); ?>

                    </span>
                </div>

                <h2><?php echo e($post->title); ?></h2>

                <p class="muted">
                    <?php echo e(\Illuminate\Support\Str::limit($post->content, 150)); ?>

                </p>

                <div class="project-links">
                    <?php if($post->live_url): ?>
                        <a href="<?php echo e($post->live_url); ?>" target="_blank" rel="noopener noreferrer">Live Demo ↗</a>
                    <?php endif; ?>

                    <?php if($post->github_url): ?>
                        <a href="<?php echo e($post->github_url); ?>" target="_blank" rel="noopener noreferrer">GitHub ↗</a>
                    <?php endif; ?>
                </div>

                <div class="project-actions">
                    <a href="<?php echo e(route('posts.show', $post)); ?>" class="btn btn-secondary">View</a>
                    <a href="<?php echo e(route('posts.edit', $post)); ?>" class="btn btn-primary">Edit</a>

                    <form action="<?php echo e(route('posts.destroy', $post)); ?>" method="POST"
                          onsubmit="return confirm('Are you sure you want to delete this project?');">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </form>
                </div>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div class="pagination">
        <?php echo e($posts->links()); ?>

    </div>
<?php endif; ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Admin\Desktop\cynaris-internship-asfiya\week-4\Portfolio CMS(day-5)\resources\views/posts/index.blade.php ENDPATH**/ ?>