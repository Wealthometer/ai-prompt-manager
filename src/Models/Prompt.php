<?php
// src/Models/Prompt.php

namespace Models;

class Prompt {
    private $conn;
    private $table = 'prompts';

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($user_id, $title, $content, $description, $is_public = false) {
        $query = "INSERT INTO " . $this->table . " (user_id, title, content, description, is_public) 
                  VALUES (:user_id, :title, :content, :description, :is_public)";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':content', $content);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':is_public', $is_public, \PDO::PARAM_BOOL);
        
        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        return false;
    }

    public function findById($id) {
        $query = "SELECT p.*, u.username, 
                  COALESCE(AVG(r.rating), 0) as avg_rating,
                  COUNT(DISTINCT r.id) as rating_count
                  FROM " . $this->table . " p
                  LEFT JOIN users u ON p.user_id = u.id
                  LEFT JOIN ratings r ON p.id = r.prompt_id
                  WHERE p.id = :id
                  GROUP BY p.id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function findByUserId($user_id, $limit = 50, $offset = 0) {
        $query = "SELECT p.*, 
                  COALESCE(AVG(r.rating), 0) as avg_rating,
                  COUNT(DISTINCT r.id) as rating_count
                  FROM " . $this->table . " p
                  LEFT JOIN ratings r ON p.id = r.prompt_id
                  WHERE p.user_id = :user_id
                  GROUP BY p.id
                  ORDER BY p.created_at DESC
                  LIMIT :limit OFFSET :offset";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id, \PDO::PARAM_INT);
        $stmt->bindParam(':limit', $limit, \PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getPublicPrompts($limit = 50, $offset = 0) {
        $query = "SELECT p.*, u.username,
                  COALESCE(AVG(r.rating), 0) as avg_rating,
                  COUNT(DISTINCT r.id) as rating_count
                  FROM " . $this->table . " p
                  LEFT JOIN users u ON p.user_id = u.id
                  LEFT JOIN ratings r ON p.id = r.prompt_id
                  WHERE p.is_public = 1
                  GROUP BY p.id
                  ORDER BY p.created_at DESC
                  LIMIT :limit OFFSET :offset";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':limit', $limit, \PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function search($search_term, $tag_ids = [], $is_public = null) {
        $query = "SELECT DISTINCT p.*, u.username,
                  COALESCE(AVG(r.rating), 0) as avg_rating,
                  COUNT(DISTINCT r.id) as rating_count
                  FROM " . $this->table . " p
                  LEFT JOIN users u ON p.user_id = u.id
                  LEFT JOIN ratings r ON p.id = r.prompt_id
                  LEFT JOIN prompt_tags pt ON p.id = pt.prompt_id
                  WHERE (p.title LIKE :search OR p.content LIKE :search OR p.description LIKE :search)";
        
        if ($is_public !== null) {
            $query .= " AND p.is_public = :is_public";
        }
        
        if (!empty($tag_ids)) {
            $placeholders = implode(',', array_fill(0, count($tag_ids), '?'));
            $query .= " AND pt.tag_id IN ($placeholders)";
        }
        
        $query .= " GROUP BY p.id ORDER BY p.created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        
        $search_param = "%$search_term%";
        $stmt->bindParam(':search', $search_param);
        
        if ($is_public !== null) {
            $stmt->bindParam(':is_public', $is_public, \PDO::PARAM_BOOL);
        }
        
        if (!empty($tag_ids)) {
            foreach ($tag_ids as $index => $tag_id) {
                $stmt->bindValue($index + 1, $tag_id, \PDO::PARAM_INT);
            }
        }
        
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function update($id, $title, $content, $description, $is_public) {
        $query = "UPDATE " . $this->table . " 
                  SET title = :title, content = :content, description = :description, is_public = :is_public
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':content', $content);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':is_public', $is_public, \PDO::PARAM_BOOL);
        
        return $stmt->execute();
    }

    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function incrementViews($id) {
        $query = "UPDATE " . $this->table . " SET views = views + 1 WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function canUserEdit($prompt_id, $user_id) {
        $query = "SELECT user_id FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $prompt_id);
        $stmt->execute();
        $prompt = $stmt->fetch();
        return $prompt && $prompt['user_id'] == $user_id;
    }
}
