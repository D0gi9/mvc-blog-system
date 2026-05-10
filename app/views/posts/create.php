<!DOCTYPE html>
<html>
<head>
    <title>Create Post</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php require_once __DIR__ . "/../layouts/navbar.php"; ?>

<div class="container mt-5">

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger">
            <?php
                echo $_SESSION['error'];
                unset($_SESSION['error']);
            ?>
        </div>
    <?php endif; ?>

    <div class="card p-4 shadow">

        <h3>Create Post</h3>

        <form method="POST" action="/mvc-blog/public/index.php?url=posts/store">

            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

            <input type="text" name="title" placeholder="Title" class="form-control mb-3">

            <textarea name="content" placeholder="Content" class="form-control mb-3"></textarea>

            <select name="category_id" class="form-control mb-3">
                <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo $cat['id']; ?>">
                        <?php echo $cat['name']; ?>
                    </option>
                <?php endforeach; ?>
            </select>

<select name="status" class="form-control mb-3">
    <option value="draft" selected>Draft</option>
    <option value="published">Published</option>
</select>

            <button class="btn btn-success w-100">Create</button>

        </form>

    </div>

</div>

</body>
</html>