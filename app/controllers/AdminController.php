<?php

require_once __DIR__ . "/../models/Post.php";
require_once __DIR__ . "/../models/User.php";

class AdminController
{
    public function index()
    {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            echo "Access denied!";
            exit;
        }

        $postModel = new Post();
        $posts = $postModel->getAll(100, 0);

        require_once __DIR__ . "/../views/admin/index.php";
    }

public function toggleStatus()
{
    if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
        echo "Access denied";
        exit;
    }

    $id = $_GET['id'];

    $postModel = new Post();
    $post = $postModel->getById($id);

    $newStatus = ($post['status'] === 'published') ? 'draft' : 'published';

    $sql = "UPDATE posts SET status = ? WHERE id = ?";
    $stmt = Database::connect()->prepare($sql);
    $stmt->execute([$newStatus, $id]);

    header("Location: /mvc-blog/public/index.php?url=admin");
}

}