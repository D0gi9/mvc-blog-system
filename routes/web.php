<?php

$url = $_GET['url'] ?? '';

require_once __DIR__ . "/../app/controllers/HomeController.php";
require_once __DIR__ . "/../app/controllers/AuthController.php";
require_once __DIR__ . "/../app/controllers/PostController.php";
require_once __DIR__ . "/../app/controllers/CommentController.php";
require_once __DIR__ . "/../app/controllers/AdminController.php";

if ($url == '') {
    (new HomeController())->index();
}

/* AUTH */
elseif ($url == 'register') {
    (new AuthController())->showRegister();
}
elseif ($url == 'register/store') {
    (new AuthController())->register();
}
elseif ($url == 'login') {
    (new AuthController())->showLogin();
}
elseif ($url == 'login/store') {
    (new AuthController())->login();
}
elseif ($url == 'logout') {
    (new AuthController())->logout();
}
elseif ($url == 'profile') {
    (new AuthController())->profile();
}

/* POSTS */
elseif ($url == 'posts') {
    (new PostController())->index();
}
elseif ($url == 'posts/create') {
    (new PostController())->create();
}
elseif ($url == 'posts/store') {
    (new PostController())->store();
}
elseif ($url == 'posts/edit') {
    (new PostController())->edit();
}
elseif ($url == 'posts/update') {
    (new PostController())->update();
}
elseif ($url == 'posts/delete') {
    (new PostController())->delete();
}
elseif ($url == 'posts/show') {
    (new PostController())->show();
}

/* COMMENTS */
elseif ($url == 'comments/store') {
    (new CommentController())->store();
}

/* ADMIN */
elseif ($url == 'admin') {
    (new AdminController())->index();
}
elseif ($url == 'toggleStatus') {
    (new AdminController())->toggleStatus();
}

else {
    echo "404 Not Found";
}