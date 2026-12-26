<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Portfolio CMS</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0; min-height: 100vh; display: grid;
            place-items: center; padding: 24px;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #101827, #243b55);
            color: #172033;
        }
        .panel {
            width: 100%; max-width: 440px; background: white;
            padding: 36px; border-radius: 18px;
            box-shadow: 0 20px 60px #0003;
        }
        h1 { margin-bottom: 8px; }
        .muted { color: #64748b; margin-bottom: 28px; }
        label { display: block; margin: 16px 0 7px; }
        input {
            width: 100%; padding: 12px; border: 1px solid #cbd5e1;
            border-radius: 8px; font-size: 15px;
        }
        button {
            width: 100%; margin-top: 22px; padding: 13px;
            border: 0; border-radius: 8px; background: #4f46e5;
            color: white; font-weight: bold; cursor: pointer;
        }
        a { color: #4f46e5; }
        .error { color: #b91c1c; }
    </style>
</head>
<body>
    <main class="panel">
        <h1>Create your account</h1>
        <p class="muted">Start building your portfolio.</p>

        <?php if($errors->any()): ?>
            <div class="error">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <p><?php echo e($error); ?></p>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('register.submit')); ?>">
            <?php echo csrf_field(); ?>

            <label for="name">Full name</label>
            <input id="name" name="name" type="text"
                   value="<?php echo e(old('name')); ?>" required autocomplete="name">

            <label for="email">Email address</label>
            <input id="email" name="email" type="email"
                   value="<?php echo e(old('email')); ?>" required autocomplete="email">

            <label for="password">Password</label>
            <input id="password" name="password" type="password"
                   required minlength="8" autocomplete="new-password">

            <label for="password_confirmation">Confirm password</label>
            <input id="password_confirmation" name="password_confirmation"
                   type="password" required minlength="8"
                   autocomplete="new-password">

            <button type="submit">Create account</button>
        </form>

        <p>Already registered? <a href="<?php echo e(route('login')); ?>">Sign in</a></p>
    </main>
</body>
</html><?php /**PATH C:\Users\Admin\Desktop\cynaris-internship-asfiya\week-4\Portfolio CMS(day-5)\resources\views/auth/register.blade.php ENDPATH**/ ?>