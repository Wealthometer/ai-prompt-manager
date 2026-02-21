<?php
// public/index.php

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';

// Get the request URI and remove the base path
$request_uri = $_SERVER['REQUEST_URI'];
$base_path = '/ai-prompt-manager/public';
$request_uri = str_replace($base_path, '', $request_uri);
$request_uri = strtok($request_uri, '?');
$request_uri = rtrim($request_uri, '/');

if (empty($request_uri)) {
    $request_uri = '/';
}

// Simple routing
switch ($request_uri) {
    case '/':
        require __DIR__ . '/../src/Controllers/HomeController.php';
        break;
    
    case '/login':
        require __DIR__ . '/../src/Controllers/AuthController.php';
        handleLogin();
        break;
    
    case '/register':
        require __DIR__ . '/../src/Controllers/AuthController.php';
        handleRegister();
        break;
    
    case '/logout':
        require __DIR__ . '/../src/Controllers/AuthController.php';
        handleLogout();
        break;
    
    case '/dashboard':
        require __DIR__ . '/../src/Controllers/DashboardController.php';
        break;
    
    case '/prompts/create':
        require __DIR__ . '/../src/Controllers/PromptController.php';
        handleCreate();
        break;
    
    case '/prompts/edit':
        require __DIR__ . '/../src/Controllers/PromptController.php';
        handleEdit();
        break;
    
    case '/prompts/delete':
        require __DIR__ . '/../src/Controllers/PromptController.php';
        handleDelete();
        break;
    
    case '/prompts/view':
        require __DIR__ . '/../src/Controllers/PromptController.php';
        handleView();
        break;
    
    case '/search':
        require __DIR__ . '/../src/Controllers/SearchController.php';
        break;
    
    case '/collections':
        require __DIR__ . '/../src/Controllers/CollectionController.php';
        handleList();
        break;
    
    case '/collections/create':
        require __DIR__ . '/../src/Controllers/CollectionController.php';
        handleCreateCollection();
        break;
    
    case '/collections/view':
        require __DIR__ . '/../src/Controllers/CollectionController.php';
        handleViewCollection();
        break;
    
    case '/collections/export':
        require __DIR__ . '/../src/Controllers/CollectionController.php';
        handleExport();
        break;
    
    case '/api/rate':
        require __DIR__ . '/../src/Controllers/RatingController.php';
        handleRate();
        break;
    
    default:
        http_response_code(404);
        echo "404 - Page Not Found";
        break;
}
