<?php
// src/Models/Tag.php

namespace Models;

class Tag {
    private $conn;
    private $table = 'tags';

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($name) {
        $slug = $this->createSlug($name);
        
        $query = "INSERT INTO " . $this->table . " (name, slug) VALUES (:name, :slug)";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':slug', $slug);
        
        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        return false;
    }

    public function findOrCreate($name) {
        $tag = $this->findByName($name);
        if ($tag) {
            return $tag['id'];
        }
        return $this->create($name);
    }

    public function findByName($name) {
        $query = "SELECT * FROM " . $this->table . " WHERE name = :name LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':name', $name);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function findById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function getAll() {
        $query = "SELECT t.*, COUNT(pt.prompt_id) as prompt_count
                  FROM " . $this->table . " t
                  LEFT JOIN prompt_tags pt ON t.id = pt.tag_id
                  GROUP BY t.id
                  ORDER BY t.name ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getPopularTags($limit = 20) {
        $query = "SELECT t.*, COUNT(pt.prompt_id) as prompt_count
                  FROM " . $this->table . " t
                  INNER JOIN prompt_tags pt ON t.id = pt.tag_id
                  GROUP BY t.id
                  ORDER BY prompt_count DESC
                  LIMIT :limit";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':limit', $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function attachToPrompt($prompt_id, $tag_id) {
        $query = "INSERT IGNORE INTO prompt_tags (prompt_id, tag_id) VALUES (:prompt_id, :tag_id)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':prompt_id', $prompt_id);
        $stmt->bindParam(':tag_id', $tag_id);
        return $stmt->execute();
    }

    public function detachFromPrompt($prompt_id, $tag_id) {
        $query = "DELETE FROM prompt_tags WHERE prompt_id = :prompt_id AND tag_id = :tag_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':prompt_id', $prompt_id);
        $stmt->bindParam(':tag_id', $tag_id);
        return $stmt->execute();
    }

    public function getPromptTags($prompt_id) {
        $query = "SELECT t.* FROM " . $this->table . " t
                  INNER JOIN prompt_tags pt ON t.id = pt.tag_id
                  WHERE pt.prompt_id = :prompt_id
                  ORDER BY t.name ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':prompt_id', $prompt_id);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function syncPromptTags($prompt_id, $tag_names) {
        // First, remove all existing tags
        $query = "DELETE FROM prompt_tags WHERE prompt_id = :prompt_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':prompt_id', $prompt_id);
        $stmt->execute();

        // Then add new tags
        foreach ($tag_names as $tag_name) {
            $tag_name = trim($tag_name);
            if (!empty($tag_name)) {
                $tag_id = $this->findOrCreate($tag_name);
                $this->attachToPrompt($prompt_id, $tag_id);
            }
        }
    }

    private function createSlug($name) {
        $slug = strtolower(trim($name));
        $slug = preg_replace('/[^a-z0-9-]/', '-', $slug);
        $slug = preg_replace('/-+/', '-', $slug);
        return trim($slug, '-');
    }
}
