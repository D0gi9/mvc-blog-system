<?php

require_once __DIR__ . "/../models/User.php";

class AuthController
{
    public function showRegister()
    {
        require_once __DIR__ . "/../views/auth/register.php";
    }

    public function register()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $username = $_POST['username'];
            $email = $_POST['email'];
            $password = $_POST['password'];

            $userModel = new User();

            if ($userModel->register($username, $email, $password)) {
                header("Location: /mvc-blog/public/index.php?url=login");
                exit;
            }
        }
    }

public function login()
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $email = $_POST['email'];
        $password = $_POST['password'];

        $userModel = new User();
        $user = $userModel->login($email, $password);

        if ($user) {
            $_SESSION['user'] = $user;

            // 🔥 BURASI DEĞİŞTİ
            header("Location: /mvc-blog/public/index.php?url=posts");
            exit;

        } else {
            echo "Login failed";
        }
    }
}

    public function logout()
    {
        session_destroy();
        header("Location: /mvc-blog/public");
        exit;
    }

public function profile()
{
    if (!isset($_SESSION['user'])) {
        header("Location: /mvc-blog/public/index.php?url=login");
        exit;
    }

    require_once __DIR__ . "/../models/Post.php";

    $postModel = new Post();
    $posts = $postModel->getByUser($_SESSION['user']['id']); // ✔ FIX

    require_once __DIR__ . "/../views/profile.php";
}

    // CHANGE PASSWORD
    public function changePassword()
    {
        if ($_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            die("CSRF error");
        }

        $newPassword = password_hash($_POST['password'], PASSWORD_DEFAULT);

        require_once __DIR__ . "/../../config/database.php";

        $db = Database::connect();
        $stmt = $db->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->execute([$newPassword, $_SESSION['user']['id']]);

        echo "Password updated!";
    }

public function showLogin()
{
    require_once __DIR__ . "/../views/auth/login.php";
}

}