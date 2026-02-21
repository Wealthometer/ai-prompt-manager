<?php
// src/Controllers/AuthController.php

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';

use Models\User;

function handleLogin() {
    $db = new Database();
    $conn = $db->getConnection();
    $userModel = new User($conn);
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            flash('Invalid request', 'error');
            redirect('/login');
        }
        
        $email = sanitizeInput($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        
        $user = $userModel->verifyPassword($email, $password);
        
        if ($user) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            flash('Login successful!', 'success');
            redirect('/dashboard');
        } else {
            flash('Invalid email or password', 'error');
        }
    }
    
    require __DIR__ . '/../../templates/auth/login.php';
}

function handleRegister() {
    $db = new Database();
    $conn = $db->getConnection();
    $userModel = new User($conn);
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            flash('Invalid request', 'error');
            redirect('/register');
        }
        
        $username = sanitizeInput($_POST['username'] ?? '');
        $email = sanitizeInput($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        
        $errors = [];
        
        if (empty($username) || strlen($username) < 3) {
            $errors[] = 'Username must be at least 3 characters';
        }
        
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Invalid email address';
        }
        
        if (strlen($password) < 6) {
            $errors[] = 'Password must be at least 6 characters';
        }
        
        if ($password !== $confirm_password) {
            $errors[] = 'Passwords do not match';
        }
        
        if ($userModel->emailExists($email)) {
            $errors[] = 'Email already registered';
        }
        
        if ($userModel->usernameExists($username)) {
            $errors[] = 'Username already taken';
        }
        
        if (empty($errors)) {
            if ($userModel->create($username, $email, $password)) {
                flash('Registration successful! Please login.', 'success');
                redirect('/login');
            } else {
                flash('Registration failed. Please try again.', 'error');
            }
        } else {
            foreach ($errors as $error) {
                flash($error, 'error');
            }
        }
    }
    
    require __DIR__ . '/../../templates/auth/register.php';
}

function handleLogout() {
    session_destroy();
    redirect('/');
}
