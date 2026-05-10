<nav class="navbar navbar-dark bg-dark px-4">

    <a class="navbar-brand text-white" href="/mvc-blog/public/index.php">
        MVC Blog
    </a>

    <div class="d-flex align-items-center gap-2">

        <a href="/mvc-blog/public/index.php?url=posts" class="btn btn-light">
            Posts
        </a>

        <?php if (isset($_SESSION['user'])): ?>



            <a href="/mvc-blog/public/index.php?url=profile" class="btn btn-info text-white">
                Profile
            </a>

            <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                <a href="/mvc-blog/public/index.php?url=admin" class="btn btn-dark">
                    Admin Panel
                </a>
            <?php endif; ?>

            <span class="text-white">
                <?php echo htmlspecialchars($_SESSION['user']['username']); ?>
            </span>

            <a href="/mvc-blog/public/index.php?url=logout" class="btn btn-danger">
                Logout
            </a>

        <?php else: ?>

            <a href="/mvc-blog/public/index.php?url=login" class="btn btn-primary">
                Login
            </a>

            <a href="/mvc-blog/public/index.php?url=register" class="btn btn-warning">
                Register
            </a>

        <?php endif; ?>

    </div>

</nav>