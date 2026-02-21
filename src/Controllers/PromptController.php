<?php
// src/Controllers/PromptController.php

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';

use Models\Prompt;
use Models\Tag;
use Models\Rating;

function handleCreate() {
    if (!isLoggedIn()) {
        flash('Please login to create prompts', 'error');
        redirect('/login');
    }
    
    $db = new Database();
    $conn = $db->getConnection();
    
    $promptModel = new Prompt($conn);
    $tagModel = new Tag($conn);
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            flash('Invalid request', 'error');
            redirect('/prompts/create');
        }
        
        $title = sanitizeInput($_POST['title'] ?? '');
        $content = $_POST['content'] ?? '';
        $description = sanitizeInput($_POST['description'] ?? '');
        $is_public = isset($_POST['is_public']) ? 1 : 0;
        $tags = $_POST['tags'] ?? '';
        
        if (empty($title) || empty($content)) {
            flash('Title and content are required', 'error');
        } else {
            $prompt_id = $promptModel->create(getCurrentUserId(), $title, $content, $description, $is_public);
            
            if ($prompt_id) {
                // Handle tags
                if (!empty($tags)) {
                    $tag_array = array_map('trim', explode(',', $tags));
                    $tagModel->syncPromptTags($prompt_id, $tag_array);
                }
                
                flash('Prompt created successfully!', 'success');
                redirect('/dashboard');
            } else {
                flash('Failed to create prompt', 'error');
            }
        }
    }
    
    require __DIR__ . '/../../templates/prompts/create.php';
}

function handleEdit() {
    if (!isLoggedIn()) {
        flash('Please login to edit prompts', 'error');
        redirect('/login');
    }
    
    $db = new Database();
    $conn = $db->getConnection();
    
    $promptModel = new Prompt($conn);
    $tagModel = new Tag($conn);
    
    $prompt_id = $_GET['id'] ?? 0;
    
    if (!$promptModel->canUserEdit($prompt_id, getCurrentUserId())) {
        flash('You do not have permission to edit this prompt', 'error');
        redirect('/dashboard');
    }
    
    $prompt = $promptModel->findById($prompt_id);
    $promptTags = $tagModel->getPromptTags($prompt_id);
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            flash('Invalid request', 'error');
            redirect('/prompts/edit?id=' . $prompt_id);
        }
        
        $title = sanitizeInput($_POST['title'] ?? '');
        $content = $_POST['content'] ?? '';
        $description = sanitizeInput($_POST['description'] ?? '');
        $is_public = isset($_POST['is_public']) ? 1 : 0;
        $tags = $_POST['tags'] ?? '';
        
        if (empty($title) || empty($content)) {
            flash('Title and content are required', 'error');
        } else {
            if ($promptModel->update($prompt_id, $title, $content, $description, $is_public)) {
                // Update tags
                if (!empty($tags)) {
                    $tag_array = array_map('trim', explode(',', $tags));
                    $tagModel->syncPromptTags($prompt_id, $tag_array);
                } else {
                    $tagModel->syncPromptTags($prompt_id, []);
                }
                
                flash('Prompt updated successfully!', 'success');
                redirect('/dashboard');
            } else {
                flash('Failed to update prompt', 'error');
            }
        }
    }
    
    require __DIR__ . '/../../templates/prompts/edit.php';
}

function handleDelete() {
    if (!isLoggedIn()) {
        flash('Please login', 'error');
        redirect('/login');
    }
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            flash('Invalid request', 'error');
            redirect('/dashboard');
        }
        
        $db = new Database();
        $conn = $db->getConnection();
        $promptModel = new Prompt($conn);
        
        $prompt_id = $_POST['id'] ?? 0;
        
        if ($promptModel->canUserEdit($prompt_id, getCurrentUserId())) {
            if ($promptModel->delete($prompt_id)) {
                flash('Prompt deleted successfully!', 'success');
            } else {
                flash('Failed to delete prompt', 'error');
            }
        } else {
            flash('You do not have permission to delete this prompt', 'error');
        }
    }
    
    redirect('/dashboard');
}

function handleView() {
    $db = new Database();
    $conn = $db->getConnection();
    
    $promptModel = new Prompt($conn);
    $tagModel = new Tag($conn);
    $ratingModel = new Rating($conn);
    
    $prompt_id = $_GET['id'] ?? 0;
    $prompt = $promptModel->findById($prompt_id);
    
    if (!$prompt) {
        flash('Prompt not found', 'error');
        redirect('/');
    }
    
    // Check if user has permission to view
    if (!$prompt['is_public'] && (!isLoggedIn() || $prompt['user_id'] != getCurrentUserId())) {
        flash('This prompt is private', 'error');
        redirect('/');
    }
    
    // Increment views
    $promptModel->incrementViews($prompt_id);
    
    // Get tags and ratings
    $promptTags = $tagModel->getPromptTags($prompt_id);
    $ratings = $ratingModel->getPromptRatings($prompt_id);
    $userRating = null;
    
    if (isLoggedIn()) {
        $userRating = $ratingModel->getUserRating($prompt_id, getCurrentUserId());
    }
    
    require __DIR__ . '/../../templates/prompts/view.php';
}
