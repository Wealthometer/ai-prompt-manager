<?php 
$pageTitle = 'Login - AI Prompt Manager';
include __DIR__ . '/../header.php'; 
?>

<div class="container">
    <div class="auth-form">
        <h1>Login</h1>
        <form method="POST" action="<?php echo BASE_URL; ?>/login">
            <input type="hidden" name="csrf_token" value="<?php echo csrfToken(); ?>">
            
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <button type="submit" class="btn btn-primary btn-block">Login</button>
        </form>
        
        <p class="auth-link">
            Don't have an account? <a href="<?php echo BASE_URL; ?>/register">Register here</a>
        </p>
    </div>
</div>

<?php include __DIR__ . '/../footer.php'; ?>
