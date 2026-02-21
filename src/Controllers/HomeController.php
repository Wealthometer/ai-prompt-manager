<?php
// src/Controllers/HomeController.php

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';

use Models\Prompt;
use Models\Tag;

$db = new Database();
$conn = $db->getConnection();

$promptModel = new Prompt($conn);
$tagModel = new Tag($conn);

// Get public prompts
$prompts = $promptModel->getPublicPrompts(20);

// Get popular tags
$popularTags = $tagModel->getPopularTags(15);

require __DIR__ . '/../../templates/home.php';
