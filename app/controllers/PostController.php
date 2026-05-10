<?php

require_once __DIR__ . "/../models/Post.php";

class PostController
{

    public function index()
    {
        require_once __DIR__ . "/../models/Post.php";

        $postModel = new Post();

        $limit = 10;
        $page = $_GET['page'] ?? 1;
        $offset = ($page - 1) * $limit;

        $search = $_GET['search'] ?? null;

        if ($search) {
            $posts = $postModel->search($search, $limit, $offset);
            $totalPosts = $postModel->countSearch($search);
        } else {
            $posts = $postModel->getAll($limit, $offset);
            $totalPosts = $postModel->countPosts();
        }

        $totalPages = ceil($totalPosts / $limit);

        require_once __DIR__ . "/../views/posts/index.php";
    }

    public function create()
    {
        if (!isset($_SESSION['user'])) {
            header("Location: /mvc-blog/public/index.php?url=login");
            exit;
        }

        require_once __DIR__ . "/../models/Category.php";
        $categoryModel = new Category();
        $categories = $categoryModel->getAll();

        require_once __DIR__ . "/../views/posts/create.php";
    }

    public function store()
    {
        if (!isset($_SESSION['user'])) {
            header("Location: /mvc-blog/public/index.php?url=login");
            exit;
        }

        $title = $_POST['title'];
        $content = $_POST['content'];
        $category_id = $_POST['category_id'];
        $user_id = $_SESSION['user']['id'];

        if (empty($title) || empty($content)) {
            $_SESSION['error'] = "All fields are required!";
            header("Location: /mvc-blog/public/index.php?url=posts/create");
            exit;
        }

        $postModel = new Post();
        $status = $_POST['status'] ?? 'published';

        $postModel->create($title, $content, $user_id, $category_id, $status);

        $_SESSION['success'] = "Post created successfully!";

        header("Location: /mvc-blog/public/index.php?url=posts");
        exit;
    }

    public function edit()
    {
        if (!isset($_SESSION['user'])) {
            header("Location: /mvc-blog/public/index.php?url=login");
            exit;
        }

        $id = $_GET['id'];

        $postModel = new Post();
        $post = $postModel->getById($id);

        // 🔥 ADMIN + AUTHOR CONTROL
        if (
            $post['user_id'] != $_SESSION['user']['id'] &&
            $_SESSION['user']['role'] != 'admin'
        ) {
            echo "Yetkin yok!";
            exit;
        }

        require_once __DIR__ . "/../models/Category.php";
        $categoryModel = new Category();
        $categories = $categoryModel->getAll();

        require_once __DIR__ . "/../views/posts/edit.php";
    }

    public function update()
    {
        if (!isset($_SESSION['user'])) {
            header("Location: /mvc-blog/public/index.php?url=login");
            exit;
        }

        if ($_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            die("CSRF token mismatch");
        }

        $id = $_POST['id'];
        $title = $_POST['title'];
        $content = $_POST['content'];
        $category_id = $_POST['category_id'];

        $postModel = new Post();
        $post = $postModel->getById($id);

        // 🔥 ADMIN + AUTHOR CONTROL
        if (
            $post['user_id'] != $_SESSION['user']['id'] &&
            $_SESSION['user']['role'] != 'admin'
        ) {
            echo "Yetkin yok!";
            exit;
        }

        $postModel->update($id, $title, $content, $category_id);

        $_SESSION['success'] = "Post updated!";
        header("Location: /mvc-blog/public/index.php?url=posts");
        exit;
    }

    public function delete()
    {
        if (!isset($_SESSION['user'])) {
            header("Location: /mvc-blog/public/index.php?url=login");
            exit;
        }

        $id = $_GET['id'];

        $postModel = new Post();
        $post = $postModel->getById($id);

        // 🔥 ADMIN + AUTHOR CONTROL
        if (
            $post['user_id'] != $_SESSION['user']['id'] &&
            $_SESSION['user']['role'] != 'admin'
        ) {
            echo "Yetkin yok!";
            exit;
        }

        $postModel->delete($id);

        $_SESSION['success'] = "Post deleted!";
        header("Location: /mvc-blog/public/index.php?url=posts");
        exit;
    }

    public function show()
    {
        $id = $_GET['id'];

        $postModel = new Post();
        $post = $postModel->getById($id);

        require_once __DIR__ . "/../models/Comment.php";
        $commentModel = new Comment();
        $comments = $commentModel->getByPost($id);

        require_once __DIR__ . "/../views/posts/show.php";
    }
}