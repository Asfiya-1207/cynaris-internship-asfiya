<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Portfolio CMS'); ?></title>
    <style>
        :root {
            --primary: #635bff;
            --primary-dark: #4b43d6;
            --background: #f5f6fb;
            --surface: #ffffff;
            --text: #20243a;
            --muted: #737990;
            --border: #e5e7f0;
            --success: #16794a;
            --danger: #c0394b;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Inter, "Segoe UI", Arial, sans-serif;
            background: var(--background);
            color: var(--text);
            line-height: 1.6;
        }

        a { color: var(--primary); text-decoration: none; }
        a:hover { color: var(--primary-dark); }

        .navbar {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 16px 6%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .brand {
            font-size: 1.25rem;
            font-weight: 800;
            color: var(--text);
        }

        .brand span { color: var(--primary); }

        .nav-actions, .form-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .container {
            width: min(1100px, 92%);
            margin: 36px auto;
        }

        h1, h2, h3 { line-height: 1.25; }
        h1 { font-size: clamp(1.8rem, 4vw, 2.5rem); margin: 0 0 8px; }
        .subtitle { color: var(--muted); margin-top: 0; }

        .btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            padding: 10px 16px;
            border: 1px solid transparent;
            border-radius: 10px;
            font: inherit;
            font-weight: 650;
            cursor: pointer;
            transition: .2s ease;
        }

        .btn-primary { background: var(--primary); color: white; }
        .btn-primary:hover { background: var(--primary-dark); color: white; }
        .btn-secondary { background: white; color: var(--text); border-color: var(--border); }
        .btn-danger { background: #fff0f1; color: var(--danger); border-color: #ffd7dc; }

        .card, .form-container {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 24px;
            box-shadow: 0 8px 28px rgba(31, 36, 64, .045);
        }

        .form-container { max-width: 760px; margin: 0 auto; }
        form label { display: block; margin: 18px 0 7px; font-weight: 650; }

        input, textarea, select {
            display: block;
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #dfe2ed;
            border-radius: 10px;
            background: white;
            color: var(--text);
            font: inherit;
        }

        input:focus, textarea:focus, select:focus {
            outline: 2px solid #d8d5ff;
            border-color: var(--primary);
        }

        textarea { resize: vertical; }
        .form-actions { margin-top: 24px; }

        .alert {
            padding: 14px 16px;
            border-radius: 10px;
            margin: 20px 0;
        }

        .alert-success { background: #eaf8f0; color: var(--success); }
        .alert-error { background: #fff0f1; color: var(--danger); }
        .alert ul { margin-bottom: 0; }

        .muted { color: var(--muted); }
        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 30px;
            background: #eeedff;
            color: var(--primary-dark);
            font-size: .8rem;
            font-weight: 700;
        }

        .badge-draft { background: #fff4dc; color: #875900; }
        .badge-published { background: #e4f8ec; color: #16794a; }

        .project-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(min(100%, 280px), 1fr));
            gap: 20px;
            margin-top: 24px;
        }

        .project-card { display: flex; flex-direction: column; gap: 12px; }
        .project-card h2 { margin: 0; font-size: 1.25rem; }
        .project-card p { margin: 0; overflow-wrap: anywhere; }
        .project-links { display: flex; gap: 14px; flex-wrap: wrap; }
        .project-actions { display: flex; gap: 8px; flex-wrap: wrap; margin-top: auto; padding-top: 8px; }

        .empty-state { text-align: center; padding: 48px 20px; }
        .empty-state p { color: var(--muted); }
        .pagination { margin-top: 24px; }

        footer {
            text-align: center;
            color: var(--muted);
            padding: 28px 12px;
            font-size: .9rem;
        }

        @media (max-width: 560px) {
            .navbar { padding: 14px 4%; }
            .container { margin: 24px auto; }
            .card, .form-container { padding: 18px; }
            .nav-actions { width: 100%; }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <a class="brand" href="<?php echo e(route('posts.index')); ?>">Portfolio<span>CMS.</span></a>

        <div class="nav-actions">
            <?php if(auth()->guard()->check()): ?>
                <span class="muted">Hi, <?php echo e(Auth::user()->name); ?></span>
                <a class="btn btn-secondary" href="<?php echo e(route('posts.index')); ?>">My Projects</a>
                <form action="<?php echo e(route('logout')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <button class="btn btn-primary" type="submit">Log Out</button>
                </form>
            <?php else: ?>
                <a class="btn btn-secondary" href="<?php echo e(route('login')); ?>">Log In</a>
                <a class="btn btn-primary" href="<?php echo e(route('register')); ?>">Get Started</a>
            <?php endif; ?>
        </div>
    </nav>

    <main class="container">
        <?php if(session('success')): ?>
            <div class="alert alert-success"><?php echo e(session('success')); ?></div>
        <?php endif; ?>

        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <footer>Portfolio CMS · A full-stack Laravel project portfolio manager</footer>
</body>
</html><?php /**PATH C:\Users\Admin\Desktop\cynaris-internship-asfiya\week-4\Portfolio CMS(day-5)\resources\views/layouts/app.blade.php ENDPATH**/ ?>