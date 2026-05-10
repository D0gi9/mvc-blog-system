<?php

require_once __DIR__ . "/../models/Comment.php";

class CommentController
{
    public function store()
    {
        if (!isset($_SESSION['user'])) {
            header("Location: /mvc-blog/public/index.php?url=login");
            exit;
        }

        $post_id = $_POST['post_id'];
        $content = trim($_POST['content']);
        $user_id = $_SESSION['user']['id'];

        if ($content == "") {
            header("Location: /mvc-blog/public/index.php?url=posts/show&id=" . $post_id);
            exit;
        }

        $commentModel = new Comment();
        $commentModel->create($post_id, $user_id, $content);

        header("Location: /mvc-blog/public/index.php?url=posts/show&id=" . $post_id);
        exit;
    }
}