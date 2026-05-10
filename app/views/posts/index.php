<!DOCTYPE html>
<html>
<head>
    <title>Posts</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php require_once __DIR__ . "/../layouts/navbar.php"; ?>

<div class="container mt-5">

    <h2>Posts</h2>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success">
            <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger">
            <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>

    <div class="mb-3">
        <a href="/mvc-blog/public/index.php?url=posts/create" class="btn btn-success">
            Create Post
        </a>
    </div>

    <!-- SEARCH -->
    <form method="GET" action="/mvc-blog/public/index.php" class="mb-3 d-flex gap-2">
        <input type="hidden" name="url" value="posts">

        <input type="text"
               name="search"
               class="form-control"
               placeholder="Search by title, content or author..."
               value="<?php echo $_GET['search'] ?? ''; ?>">

        <button class="btn btn-primary">Search</button>
    </form>

    <!-- POSTS -->
    <?php foreach ($posts as $post): ?>

        <div class="card p-3 mb-3 shadow">

            <h4><?php echo htmlspecialchars($post['title']); ?></h4>

            <p><?php echo htmlspecialchars($post['content']); ?></p>

            <p>
                <strong>Category:</strong>
                <?php echo htmlspecialchars($post['category_name']); ?>
            </p>

            <div class="d-flex gap-2">
                <a href="/mvc-blog/public/index.php?url=posts/edit&id=<?php echo $post['id']; ?>"
                   class="btn btn-warning btn-sm">Edit</a>

                <a href="/mvc-blog/public/index.php?url=posts/delete&id=<?php echo $post['id']; ?>"
                   class="btn btn-danger btn-sm">Delete</a>

                <a href="/mvc-blog/public/index.php?url=posts/show&id=<?php echo $post['id']; ?>"
                   class="btn btn-info btn-sm text-white">View</a>
            </div>

        </div>

    <?php endforeach; ?>

    <!-- PAGINATION -->
    <nav class="mt-4 d-flex justify-content-center">
        <ul class="pagination">

            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <li class="page-item <?php echo ($i == ($_GET['page'] ?? 1)) ? 'active' : ''; ?>">
                    <a class="page-link"
                       href="/mvc-blog/public/index.php?url=posts&page=<?php echo $i; ?>">
                        <?php echo $i; ?>
                    </a>
                </li>
            <?php endfor; ?>

        </ul>
    </nav>

</div>

</body>
</html>