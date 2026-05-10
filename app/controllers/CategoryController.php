<?php

require_once __DIR__ . "/../models/Category.php";

class CategoryController
{
    public function index()
    {
        $model = new Category();
        $categories = $model->getAll();

        require_once __DIR__ . "/../views/categories/index.php";
    }

    public function store()
    {
        $name = $_POST['name'];

        $model = new Category();
        $model->create($name);

        header("Location: /mvc-blog/public/index.php?url=categories");
        exit;
    }
}