

<?php $__env->startSection('title', 'All Posts'); ?>

<?php $__env->startSection('content'); ?>
    <h2>All Posts</h2>

    <?php if(session('success')): ?>
        <div class="success-message">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <a href="<?php echo e(route('posts.create')); ?>">+ Create New Post</a>

    <?php $__empty_1 = true; $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="card">
            <h3><?php echo e($post->title); ?></h3>

            <p><?php echo e(Str::limit($post->content, 150)); ?></p>

            <p>
                Author: <?php echo e($post->user->name ?? 'Unknown'); ?>

            </p>

            <div class="actions">
                <a href="<?php echo e(route('posts.show', $post)); ?>">View</a>

                <a href="<?php echo e(route('posts.edit', $post)); ?>">Edit</a>

                <form
                    action="<?php echo e(route('posts.destroy', $post)); ?>"
                    method="POST"
                    onsubmit="return confirm('Delete this post?')"
                >
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>

                    <button type="submit">Delete</button>
                </form>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p>No posts found. Create your first post!</p>
    <?php endif; ?>

    <div class="pagination">
        <?php echo e($posts->links()); ?>

    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Admin\Desktop\cynaris-internship-asfiya\week-4\testing-debugging(day-4)\resources\views/posts/index.blade.php ENDPATH**/ ?>