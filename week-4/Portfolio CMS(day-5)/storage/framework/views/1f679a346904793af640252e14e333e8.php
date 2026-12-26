

<?php $__env->startSection('title', 'Edit Project | Portfolio CMS'); ?>

<?php $__env->startSection('content'); ?>
<div class="form-container">
    <h1>Edit Project</h1>
    <p class="subtitle">Update your project details and portfolio links.</p>

    <?php if($errors->any()): ?>
        <div class="alert alert-error">
            <strong>Please fix the following errors:</strong>
            <ul>
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?php echo e(route('posts.update', $post)); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <label for="title">Project Title</label>
        <input id="title" type="text" name="title"
               value="<?php echo e(old('title', $post->title)); ?>" required maxlength="255">

        <label for="category">Category</label>
        <select id="category" name="category" required>
            <?php $__currentLoopData = ['Web Development', 'Mobile App', 'AI & Machine Learning', 'Data Analytics', 'UI/UX Design', 'Other']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($category); ?>"
                    <?php if(old('category', $post->category) === $category): echo 'selected'; endif; ?>>
                    <?php echo e($category); ?>

                </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>

        <label for="content">Project Description</label>
        <textarea id="content" name="content" rows="6" required><?php echo e(old('content', $post->content)); ?></textarea>

        <label for="live_url">Live Demo URL (optional)</label>
        <input id="live_url" type="url" name="live_url"
               value="<?php echo e(old('live_url', $post->live_url)); ?>"
               placeholder="https://example.com">

        <label for="github_url">GitHub Repository URL (optional)</label>
        <input id="github_url" type="url" name="github_url"
               value="<?php echo e(old('github_url', $post->github_url)); ?>"
               placeholder="https://github.com/username/project">

        <label for="status">Project Status</label>
        <select id="status" name="status" required>
            <option value="draft" <?php if(old('status', $post->status) === 'draft'): echo 'selected'; endif; ?>>Draft</option>
            <option value="published" <?php if(old('status', $post->status) === 'published'): echo 'selected'; endif; ?>>Published</option>
        </select>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Save Changes</button>
            <a href="<?php echo e(route('posts.index')); ?>" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Admin\Desktop\cynaris-internship-asfiya\week-4\Portfolio CMS(day-5)\resources\views/posts/edit.blade.php ENDPATH**/ ?>