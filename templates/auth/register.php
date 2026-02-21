<?php 
$pageTitle = 'Register - AI Prompt Manager';
include __DIR__ . '/../header.php'; 
?>

<div class="container">
    <div class="auth-form">
        <h1>Register</h1>
        <form method="POST" action="<?php echo BASE_URL; ?>/register">
            <input type="hidden" name="csrf_token" value="<?php echo csrfToken(); ?>">
            
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required minlength="3">
            </div>
            
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required minlength="6">
            </div>
            
            <div class="form-group">
                <label for="confirm_password">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password" required minlength="6">
            </div>
            
            <button type="submit" class="btn btn-primary btn-block">Register</button>
        </form>
        
        <p class="auth-link">
            Already have an account? <a href="<?php echo BASE_URL; ?>/login">Login here</a>
        </p>
    </div>
</div>

<?php include __DIR__ . '/../footer.php'; ?>
