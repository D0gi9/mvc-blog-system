<!DOCTYPE html>
<html>
<head>
    <title>Post</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php require_once __DIR__ . "/../layouts/navbar.php"; ?>

<div class="container mt-5">

    <div class="card p-4 shadow mb-4">

        <h3><?php echo htmlspecialchars($post['title']); ?></h3>

        <p><?php echo htmlspecialchars($post['content']); ?></p>

        <p>
            <strong>Category:</strong>
            <?php echo htmlspecialchars($post['category_name']); ?>
        </p>

    </div>

    <!-- 🔥 COMMENTS LIST -->
    <div class="card p-4 shadow mb-4">

        <h4>Comments</h4>

        <?php if (!empty($comments)): ?>

            <?php foreach ($comments as $comment): ?>

                <div class="border p-2 mb-2">
                    <?php echo htmlspecialchars($comment['content']); ?>
                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <p>No comments yet.</p>

        <?php endif; ?>

    </div>

    <!-- 🔥 COMMENT FORM -->
    <?php if (isset($_SESSION['user'])): ?>

        <div class="card p-4 shadow">

            <h5>Add Comment</h5>

            <form method="POST" action="/mvc-blog/public/index.php?url=comments/store">

                <input type="hidden" name="post_id" value="<?php echo $post['id']; ?>">

                <textarea
                    name="content"
                    class="form-control mb-3"
                    placeholder="Write a comment..."
                ></textarea>

                <button class="btn btn-primary">Submit</button>

            </form>

        </div>

    <?php endif; ?>

</div>

</body>
</html>