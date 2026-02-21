<?php
// src/Controllers/CollectionController.php

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';

use Models\Collection;

function handleList() {
    if (!isLoggedIn()) {
        flash('Please login to view collections', 'error');
        redirect('/login');
    }
    
    $db = new Database();
    $conn = $db->getConnection();
    $collectionModel = new Collection($conn);
    
    $collections = $collectionModel->getUserCollections(getCurrentUserId());
    
    require __DIR__ . '/../../templates/collections/list.php';
}

function handleCreateCollection() {
    if (!isLoggedIn()) {
        flash('Please login to create collections', 'error');
        redirect('/login');
    }
    
    $db = new Database();
    $conn = $db->getConnection();
    $collectionModel = new Collection($conn);
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            flash('Invalid request', 'error');
            redirect('/collections/create');
        }
        
        $name = sanitizeInput($_POST['name'] ?? '');
        $description = sanitizeInput($_POST['description'] ?? '');
        $is_public = isset($_POST['is_public']) ? 1 : 0;
        
        if (empty($name)) {
            flash('Collection name is required', 'error');
        } else {
            if ($collectionModel->create(getCurrentUserId(), $name, $description, $is_public)) {
                flash('Collection created successfully!', 'success');
                redirect('/collections');
            } else {
                flash('Failed to create collection', 'error');
            }
        }
    }
    
    require __DIR__ . '/../../templates/collections/create.php';
}

function handleViewCollection() {
    if (!isLoggedIn()) {
        flash('Please login to view collections', 'error');
        redirect('/login');
    }
    
    $db = new Database();
    $conn = $db->getConnection();
    $collectionModel = new Collection($conn);
    
    $collection_id = $_GET['id'] ?? 0;
    $collection = $collectionModel->findById($collection_id);
    
    if (!$collection) {
        flash('Collection not found', 'error');
        redirect('/collections');
    }
    
    if (!$collectionModel->canUserEdit($collection_id, getCurrentUserId())) {
        flash('You do not have permission to view this collection', 'error');
        redirect('/collections');
    }
    
    $prompts = $collectionModel->getCollectionPrompts($collection_id);
    
    require __DIR__ . '/../../templates/collections/view.php';
}

function handleExport() {
    if (!isLoggedIn()) {
        flash('Please login', 'error');
        redirect('/login');
    }
    
    $db = new Database();
    $conn = $db->getConnection();
    $collectionModel = new Collection($conn);
    
    $collection_id = $_GET['id'] ?? 0;
    
    if (!$collectionModel->canUserEdit($collection_id, getCurrentUserId())) {
        flash('You do not have permission to export this collection', 'error');
        redirect('/collections');
    }
    
    $json = $collectionModel->exportToJSON($collection_id);
    $collection = $collectionModel->findById($collection_id);
    
    header('Content-Type: application/json');
    header('Content-Disposition: attachment; filename="' . $collection['name'] . '.json"');
    echo $json;
    exit;
}
