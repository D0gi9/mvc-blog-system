<!DOCTYPE html>
<html>
<head>
    <title>Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php require_once __DIR__ . "/layouts/navbar.php"; ?>

<div class="container mt-5">

    <div class="card p-5 shadow">

        <h1 class="text-primary">Welcome to MVC Blog</h1>

        <p class="mt-3">
            Your blog system is working perfectly 🚀
        </p>

        <?php if (isset($_SESSION['user'])): ?>

            <p class="mt-3">
                Welcome, <strong><?php echo htmlspecialchars($_SESSION['user']['username']); ?></strong>
            </p>

        <?php else: ?>

            <p class="mt-3 text-muted">
                Please login or register to start using the system.
            </p>

        <?php endif; ?>

        <a href="/mvc-blog/public/index.php?url=posts" class="btn btn-success mt-3">
            Go to Posts
        </a>

    </div>

</div>

</body>
</html>