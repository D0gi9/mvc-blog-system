<!DOCTYPE html>
<html>
<head>
    <title>Edit Post</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php require_once __DIR__ . "/../layouts/navbar.php"; ?>

<div class="container mt-5">

    <div class="card p-4 shadow">

        <h3>Edit Post</h3>

        <form method="POST" action="/mvc-blog/public/index.php?url=posts/update">

            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
            <input type="hidden" name="id" value="<?php echo $post['id']; ?>">

            <input
                type="text"
                name="title"
                value="<?php echo htmlspecialchars($post['title']); ?>"
                class="form-control mb-3"
            >

            <textarea
                name="content"
                class="form-control mb-3"
            ><?php echo htmlspecialchars($post['content']); ?></textarea>

            <select name="category_id" class="form-control mb-3">

                <?php foreach ($categories as $cat): ?>

                    <option
                        value="<?php echo $cat['id']; ?>"
                        <?php if ($post['category_id'] == $cat['id']) echo 'selected'; ?>
                    >
                        <?php echo $cat['name']; ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <button class="btn btn-primary w-100">Update</button>

        </form>

    </div>

</div>

</body>
</html>