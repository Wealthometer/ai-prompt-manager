<?php
// src/Models/Rating.php

namespace Models;

class Rating {
    private $conn;
    private $table = 'ratings';

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($prompt_id, $user_id, $rating, $review = null) {
        $query = "INSERT INTO " . $this->table . " (prompt_id, user_id, rating, review) 
                  VALUES (:prompt_id, :user_id, :rating, :review)
                  ON DUPLICATE KEY UPDATE rating = :rating, review = :review, updated_at = CURRENT_TIMESTAMP";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':prompt_id', $prompt_id);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':rating', $rating);
        $stmt->bindParam(':review', $review);
        
        return $stmt->execute();
    }

    public function getUserRating($prompt_id, $user_id) {
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE prompt_id = :prompt_id AND user_id = :user_id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':prompt_id', $prompt_id);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function getPromptRatings($prompt_id) {
        $query = "SELECT r.*, u.username FROM " . $this->table . " r
                  LEFT JOIN users u ON r.user_id = u.id
                  WHERE r.prompt_id = :prompt_id
                  ORDER BY r.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':prompt_id', $prompt_id);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getAverageRating($prompt_id) {
        $query = "SELECT AVG(rating) as avg_rating, COUNT(*) as count 
                  FROM " . $this->table . " 
                  WHERE prompt_id = :prompt_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':prompt_id', $prompt_id);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function delete($prompt_id, $user_id) {
        $query = "DELETE FROM " . $this->table . " 
                  WHERE prompt_id = :prompt_id AND user_id = :user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':prompt_id', $prompt_id);
        $stmt->bindParam(':user_id', $user_id);
        return $stmt->execute();
    }
}
