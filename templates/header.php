<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? 'AI Prompt Manager'; ?></title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <a href="<?php echo BASE_URL; ?>/" class="logo">🤖 AI Prompt Manager</a>
            <ul class="nav-menu">
                <li><a href="<?php echo BASE_URL; ?>/">Home</a></li>
                <li><a href="<?php echo BASE_URL; ?>/search">Search</a></li>
                <?php if (isLoggedIn()): ?>
                    <li><a href="<?php echo BASE_URL; ?>/dashboard">Dashboard</a></li>
                    <li><a href="<?php echo BASE_URL; ?>/prompts/create">Create Prompt</a></li>
                    <li><a href="<?php echo BASE_URL; ?>/collections">Collections</a></li>
                    <li><a href="<?php echo BASE_URL; ?>/logout" class="btn-logout">Logout</a></li>
                <?php else: ?>
                    <li><a href="<?php echo BASE_URL; ?>/login">Login</a></li>
                    <li><a href="<?php echo BASE_URL; ?>/register" class="btn-primary">Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>
    
    <?php 
    $flash = getFlash();
    if ($flash): 
    ?>
        <div class="flash-message flash-<?php echo $flash['type']; ?>">
            <div class="container">
                <?php echo htmlspecialchars($flash['message']); ?>
            </div>
        </div>
    <?php endif; ?>
    
    <main class="main-content">
