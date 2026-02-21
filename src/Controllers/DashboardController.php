<?php
// src/Controllers/DashboardController.php

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';

use Models\Prompt;
use Models\Collection;

if (!isLoggedIn()) {
    flash('Please login to access dashboard', 'error');
    redirect('/login');
}

$db = new Database();
$conn = $db->getConnection();

$promptModel = new Prompt($conn);
$collectionModel = new Collection($conn);

$user_id = getCurrentUserId();

// Get user's prompts
$prompts = $promptModel->findByUserId($user_id);

// Get user's collections
$collections = $collectionModel->getUserCollections($user_id);

require __DIR__ . '/../../templates/dashboard.php';
