<?php
// src/Controllers/SearchController.php

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';

use Models\Prompt;
use Models\Tag;

$db = new Database();
$conn = $db->getConnection();

$promptModel = new Prompt($conn);
$tagModel = new Tag($conn);

$search_term = $_GET['q'] ?? '';
$tag_filter = $_GET['tag'] ?? '';

$results = [];
$tag_ids = [];

if (!empty($tag_filter)) {
    $tag = $tagModel->findByName($tag_filter);
    if ($tag) {
        $tag_ids[] = $tag['id'];
    }
}

if (!empty($search_term) || !empty($tag_ids)) {
    $results = $promptModel->search($search_term, $tag_ids, 1); // 1 = public only
}

$popularTags = $tagModel->getPopularTags(20);

require __DIR__ . '/../../templates/search.php';
