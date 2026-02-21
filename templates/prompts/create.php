<?php 
$pageTitle = 'Create Prompt - AI Prompt Manager';
include __DIR__ . '/../header.php'; 
?>

<div class="container">
    <div class="form-container">
        <h1>Create New Prompt</h1>
        <form method="POST" action="<?php echo BASE_URL; ?>/prompts/create">
            <input type="hidden" name="csrf_token" value="<?php echo csrfToken(); ?>">
            
            <div class="form-group">
                <label for="title">Title *</label>
                <input type="text" id="title" name="title" required maxlength="255">
            </div>
            
            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="3" maxlength="500"></textarea>
                <small>Optional brief description of what this prompt does</small>
            </div>
            
            <div class="form-group">
                <label for="content">Prompt Content *</label>
                <textarea id="content" name="content" rows="10" required></textarea>
            </div>
            
            <div class="form-group">
                <label for="tags">Tags</label>
                <input type="text" id="tags" name="tags" placeholder="chatgpt, writing, coding">
                <small>Separate tags with commas</small>
            </div>
            
            <div class="form-group checkbox-group">
                <label>
                    <input type="checkbox" name="is_public" value="1">
                    Make this prompt public
                </label>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Create Prompt</button>
                <a href="<?php echo BASE_URL; ?>/dashboard" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../footer.php'; ?>
