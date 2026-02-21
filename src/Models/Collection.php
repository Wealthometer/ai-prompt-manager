<?php
// src/Models/Collection.php

namespace Models;

class Collection {
    private $conn;
    private $table = 'collections';

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($user_id, $name, $description = null, $is_public = false) {
        $query = "INSERT INTO " . $this->table . " (user_id, name, description, is_public) 
                  VALUES (:user_id, :name, :description, :is_public)";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':is_public', $is_public, \PDO::PARAM_BOOL);
        
        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        return false;
    }

    public function findById($id) {
        $query = "SELECT c.*, u.username FROM " . $this->table . " c
                  LEFT JOIN users u ON c.user_id = u.id
                  WHERE c.id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function getUserCollections($user_id) {
        $query = "SELECT c.*, COUNT(cp.prompt_id) as prompt_count
                  FROM " . $this->table . " c
                  LEFT JOIN collection_prompts cp ON c.id = cp.collection_id
                  WHERE c.user_id = :user_id
                  GROUP BY c.id
                  ORDER BY c.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getCollectionPrompts($collection_id) {
        $query = "SELECT p.*, cp.position, u.username,
                  COALESCE(AVG(r.rating), 0) as avg_rating,
                  COUNT(DISTINCT r.id) as rating_count
                  FROM prompts p
                  INNER JOIN collection_prompts cp ON p.id = cp.prompt_id
                  LEFT JOIN users u ON p.user_id = u.id
                  LEFT JOIN ratings r ON p.id = r.prompt_id
                  WHERE cp.collection_id = :collection_id
                  GROUP BY p.id
                  ORDER BY cp.position ASC, cp.added_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':collection_id', $collection_id);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function addPrompt($collection_id, $prompt_id, $position = 0) {
        $query = "INSERT INTO collection_prompts (collection_id, prompt_id, position) 
                  VALUES (:collection_id, :prompt_id, :position)
                  ON DUPLICATE KEY UPDATE position = :position";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':collection_id', $collection_id);
        $stmt->bindParam(':prompt_id', $prompt_id);
        $stmt->bindParam(':position', $position);
        return $stmt->execute();
    }

    public function removePrompt($collection_id, $prompt_id) {
        $query = "DELETE FROM collection_prompts 
                  WHERE collection_id = :collection_id AND prompt_id = :prompt_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':collection_id', $collection_id);
        $stmt->bindParam(':prompt_id', $prompt_id);
        return $stmt->execute();
    }

    public function update($id, $name, $description, $is_public) {
        $query = "UPDATE " . $this->table . " 
                  SET name = :name, description = :description, is_public = :is_public
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':name', $name);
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

    public function canUserEdit($collection_id, $user_id) {
        $query = "SELECT user_id FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $collection_id);
        $stmt->execute();
        $collection = $stmt->fetch();
        return $collection && $collection['user_id'] == $user_id;
    }

    public function exportToJSON($collection_id) {
        $collection = $this->findById($collection_id);
        $prompts = $this->getCollectionPrompts($collection_id);
        
        return json_encode([
            'collection' => [
                'name' => $collection['name'],
                'description' => $collection['description'],
                'exported_at' => date('Y-m-d H:i:s')
            ],
            'prompts' => array_map(function($prompt) {
                return [
                    'title' => $prompt['title'],
                    'content' => $prompt['content'],
                    'description' => $prompt['description']
                ];
            }, $prompts)
        ], JSON_PRETTY_PRINT);
    }
}
