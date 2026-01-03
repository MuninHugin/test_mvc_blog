<?php
namespace App\Models;

class Post extends Model {
    public static function getLatestByCategory($categoryId, $limit = 3) {
        $db = self::getDb();
        $stmt = $db->prepare("
            SELECT p.*, GROUP_CONCAT(c.name) as categories
            FROM posts p
            JOIN post_category pc ON p.id = pc.post_id
            JOIN categories c ON pc.category_id = c.id
            WHERE pc.category_id = ?
            GROUP BY p.id
            ORDER BY p.created_at DESC
            LIMIT ?
        ");
        $stmt->bindValue(1, $categoryId, \PDO::PARAM_INT);
        $stmt->bindValue(2, $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public static function find($id) {
        $db = self::getDb();
        $stmt = $db->prepare("SELECT * FROM posts WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public static function incrementViews($id) {
        $db = self::getDb();
        $stmt = $db->prepare("UPDATE posts SET views = views + 1 WHERE id = ?");
        $stmt->execute([$id]);
    }

    public static function getSimilar($currentPostId, $limit = 3) {
        $db = self::getDb();
        // Простой вариант — по той же категории, исключая текущую статью
        $stmt = $db->prepare("
            SELECT DISTINCT p.*
            FROM posts p
            JOIN post_category pc ON p.id = pc.post_id
            WHERE pc.category_id IN (
                SELECT category_id FROM post_category WHERE post_id = ?
            )
            AND p.id != ?
            ORDER BY p.created_at DESC
            LIMIT ?
        ");
        $stmt->bindValue(1, $currentPostId, \PDO::PARAM_INT);
        $stmt->bindValue(2, $currentPostId, \PDO::PARAM_INT);
        $stmt->bindValue(3, $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}