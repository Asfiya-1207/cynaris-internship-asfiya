<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Post Manager'); ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 900px;
            margin: 40px auto;
            padding: 0 20px;
            background: #f4f6f9;
            color: #222;
        }
        a, button {
            cursor: pointer;
        }
        .card {
            background: white;
            padding: 20px;
            margin: 15px 0;
            border-radius: 8px;
        }
        input, textarea {
            display: block;
            width: 100%;
            box-sizing: border-box;
            margin: 8px 0 16px;
            padding: 10px;
        }
        .success { color: green; }
        .error { color: red; }
        .actions { display: flex; gap: 12px; }
    </style>
</head>
<body>
    <header>
        <h1>Laravel Post Manager</h1>
        <a href="<?php echo e(route('posts.index')); ?>">All Posts</a>
        |
        <a href="<?php echo e(route('posts.create')); ?>">Create Post</a>
    </header>

    <?php if(session('success')): ?>
        <p class="success"><?php echo e(session('success')); ?></p>
    <?php endif; ?>

    <?php if($errors->any()): ?>
        <div class="error">
            <ul>
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <main>
        <?php echo $__env->yieldContent('content'); ?>
    </main>
</body>
</html>
<?php /**PATH C:\Users\Admin\Desktop\cynaris-internship-asfiya\week-4\testing-debugging(day-4)\resources\views/layouts/app.blade.php ENDPATH**/ ?>