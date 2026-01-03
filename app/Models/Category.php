<?php
namespace App\Models;

class Category extends Model {
    public static function allWithPostsCount() {
        $db = self::getDb();
        $stmt = $db->query("
            SELECT c.*, COUNT(pc.post_id) as post_count
            FROM categories c
            LEFT JOIN post_category pc ON c.id = pc.category_id
            GROUP BY c.id
            HAVING post_count > 0
        ");
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public static function find($id) {
        $db = self::getDb();
        $stmt = $db->prepare("SELECT * FROM categories WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public static function getPosts($categoryId, $sort = 'date') {
        $order = ($sort === 'views') ? 'p.views DESC' : 'p.created_at DESC';
        $db = self::getDb();
        $stmt = $db->prepare("
            SELECT p.*, GROUP_CONCAT(c.name) as categories
            FROM posts p
            JOIN post_category pc ON p.id = pc.post_id
            JOIN categories c ON pc.category_id = c.id
            WHERE pc.category_id = ?
            GROUP BY p.id
            ORDER BY $order
        ");
        $stmt->execute([$categoryId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}