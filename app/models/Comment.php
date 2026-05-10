<?php

require_once __DIR__ . "/../../config/database.php";

class Comment
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function create($post_id, $user_id, $content)
    {
        $sql = "INSERT INTO comments (post_id, user_id, content) VALUES (?, ?, ?)";
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([$post_id, $user_id, $content]);
    }

    public function getByPost($post_id)
    {
        $sql = "SELECT * FROM comments WHERE post_id = ? ORDER BY created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$post_id]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}