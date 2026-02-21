<?php
// src/Controllers/RatingController.php

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';

use Models\Rating;

function handleRate() {
    header('Content-Type: application/json');
    
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Please login to rate prompts']);
        exit;
    }
    
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        echo json_encode(['success' => false, 'message' => 'Invalid request method']);
        exit;
    }
    
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!verifyCsrfToken($input['csrf_token'] ?? '')) {
        echo json_encode(['success' => false, 'message' => 'Invalid CSRF token']);
        exit;
    }
    
    $prompt_id = $input['prompt_id'] ?? 0;
    $rating = $input['rating'] ?? 0;
    $review = $input['review'] ?? null;
    
    if ($rating < 1 || $rating > 5) {
        echo json_encode(['success' => false, 'message' => 'Rating must be between 1 and 5']);
        exit;
    }
    
    $db = new Database();
    $conn = $db->getConnection();
    $ratingModel = new Rating($conn);
    
    if ($ratingModel->create($prompt_id, getCurrentUserId(), $rating, $review)) {
        $avgRating = $ratingModel->getAverageRating($prompt_id);
        echo json_encode([
            'success' => true,
            'message' => 'Rating submitted successfully',
            'avg_rating' => round($avgRating['avg_rating'], 1),
            'count' => $avgRating['count']
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to submit rating']);
    }
    exit;
}
