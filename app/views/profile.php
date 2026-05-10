<!DOCTYPE html>
<html>
<head>
    <title>Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php require_once __DIR__ . "/layouts/navbar.php"; ?>

<div class="container mt-5">

    <div class="card p-4 shadow">

        <h2>Profile</h2>

        <p><strong>Username:</strong> <?php echo $_SESSION['user']['username']; ?></p>
        <p><strong>Email:</strong> <?php echo $_SESSION['user']['email']; ?></p>

        <hr>

        <h4>Your Posts</h4>

        <?php foreach ($posts as $post): ?>

            <div class="card p-3 mb-2">

                <h5><?php echo htmlspecialchars($post['title']); ?></h5>

                <p>
                    Status:
                    <strong>
                        <?php echo $post['status']; ?>
                    </strong>
                </p>

            </div>

        <?php endforeach; ?>

        <hr>

        <h4>Change Password</h4>

        <form method="POST" action="/mvc-blog/public/index.php?url=change-password">

            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

            <input type="password" name="password" class="form-control mb-2" placeholder="New Password">

            <button class="btn btn-primary">Update Password</button>

        </form>

    </div>

</div>

</body>
</html>