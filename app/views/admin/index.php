<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php require_once __DIR__ . "/../layouts/navbar.php"; ?>

<div class="container mt-5">

    <h2>Admin Panel</h2>

    <div class="card p-4 shadow mt-3">

        <h4>All Posts</h4>

        <?php foreach ($posts as $post): ?>

            <div class="card p-3 mb-3">

                <h5><?php echo htmlspecialchars($post['title']); ?></h5>

                <p><?php echo htmlspecialchars($post['content']); ?></p>

                <p>
                    <strong>Category:</strong>
                    <?php echo htmlspecialchars($post['category_name']); ?>
                </p>

                <p>
                    <strong>Status:</strong>
                    <?php echo htmlspecialchars($post['status']); ?>
                </p>

                <!-- 🔥 BUTTONS -->
                <div class="d-flex gap-2">

                    <a href="/mvc-blog/public/index.php?url=toggleStatus&id=<?php echo $post['id']; ?>"
                       class="btn btn-secondary btn-sm">
                        Toggle Status
                    </a>

                    <a href="/mvc-blog/public/index.php?url=posts/delete&id=<?php echo $post['id']; ?>"
                       class="btn btn-danger btn-sm">
                        Delete
                    </a>

                </div>

            </div>

        <?php endforeach; ?>

    </div>

</div>

</body>
</html>