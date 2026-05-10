<?php

require_once __DIR__ . "/../../config/database.php";

class Post
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function create($title, $content, $user_id, $category_id, $status)
    {
        $slug = strtolower(str_replace(' ', '-', $title));

        $sql = "INSERT INTO posts (title, slug, content, user_id, category_id, status)
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([$title, $slug, $content, $user_id, $category_id, $status]);
    }

    public function getPostsPaginated($limit, $offset)
    {
        $sql = "SELECT posts.*, categories.name as category_name
                FROM posts
                LEFT JOIN categories ON posts.category_id = categories.id
                WHERE posts.status = 'published'
                ORDER BY posts.created_at DESC
                LIMIT ? OFFSET ?";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->bindValue(2, $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }



    public function getById($id)
    {
        $sql = "SELECT posts.*, categories.name as category_name
                FROM posts
                LEFT JOIN categories ON posts.category_id = categories.id
                WHERE posts.id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id, $title, $content, $category_id)
    {
        $sql = "UPDATE posts SET title = ?, content = ?, category_id = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([$title, $content, $category_id, $id]);
    }

    public function delete($id)
    {
        $sql = "DELETE FROM posts WHERE id = ?";
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([$id]);
    }



public function getAll($limit, $offset)
{
    $sql = "
        SELECT posts.*, categories.name AS category_name, users.username
        FROM posts
        JOIN categories ON posts.category_id = categories.id
        JOIN users ON posts.user_id = users.id
        WHERE posts.status = 'published'
        ORDER BY posts.created_at DESC
        LIMIT ? OFFSET ?
    ";

    $stmt = $this->db->prepare($sql);
    $stmt->bindValue(1, (int)$limit, PDO::PARAM_INT);
    $stmt->bindValue(2, (int)$offset, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

public function countPosts()
{
    $sql = "SELECT COUNT(*) as total FROM posts WHERE status = 'published'";
    $stmt = $this->db->query($sql);
    return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
}

public function search($keyword, $limit, $offset)
{
    $sql = "
        SELECT posts.*, categories.name AS category_name, users.username
        FROM posts
        JOIN categories ON posts.category_id = categories.id
        JOIN users ON posts.user_id = users.id
        WHERE posts.status = 'published'
        AND (
            posts.title LIKE ?
            OR posts.content LIKE ?
            OR users.username LIKE ?
            OR categories.name LIKE ?
        )
        ORDER BY posts.created_at DESC
        LIMIT ? OFFSET ?
    ";

    $stmt = $this->db->prepare($sql);

    $search = "%$keyword%";

    $stmt->bindValue(1, $search);
    $stmt->bindValue(2, $search);
    $stmt->bindValue(3, $search);
    $stmt->bindValue(4, $search);
    $stmt->bindValue(5, (int)$limit, PDO::PARAM_INT);
    $stmt->bindValue(6, (int)$offset, PDO::PARAM_INT);

    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

public function countSearch($keyword)
{
    $sql = "
        SELECT COUNT(*) as total
        FROM posts
        JOIN users ON posts.user_id = users.id
        JOIN categories ON posts.category_id = categories.id
        WHERE posts.status = 'published'
        AND (
            posts.title LIKE ?
            OR posts.content LIKE ?
            OR users.username LIKE ?
            OR categories.name LIKE ?
        )
    ";

    $stmt = $this->db->prepare($sql);

    $search = "%$keyword%";

    $stmt->execute([$search, $search, $search, $search]);

    return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
}

public function getByUser($user_id)
{
    $sql = "
        SELECT posts.*, categories.name AS category_name
        FROM posts
        JOIN categories ON posts.category_id = categories.id
        WHERE posts.user_id = ?
        ORDER BY posts.created_at DESC
    ";

    $stmt = $this->db->prepare($sql);
    $stmt->execute([$user_id]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

}