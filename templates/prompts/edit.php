<?php 
$pageTitle = 'Edit Prompt - AI Prompt Manager';
include __DIR__ . '/../header.php'; 

$tagNames = array_map(function($tag) { return $tag['name']; }, $promptTags);
$tagsString = implode(', ', $tagNames);
?>

<div class="container">
    <div class="form-container">
        <h1>Edit Prompt</h1>
        <form method="POST" action="<?php echo BASE_URL; ?>/prompts/edit?id=<?php echo $prompt['id']; ?>">
            <input type="hidden" name="csrf_token" value="<?php echo csrfToken(); ?>">
            
            <div class="form-group">
                <label for="title">Title *</label>
                <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($prompt['title']); ?>" required maxlength="255">
            </div>
            
            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="3" maxlength="500"><?php echo htmlspecialchars($prompt['description']); ?></textarea>
            </div>
            
            <div class="form-group">
                <label for="content">Prompt Content *</label>
                <textarea id="content" name="content" rows="10" required><?php echo htmlspecialchars($prompt['content']); ?></textarea>
            </div>
            
            <div class="form-group">
                <label for="tags">Tags</label>
                <input type="text" id="tags" name="tags" value="<?php echo htmlspecialchars($tagsString); ?>" placeholder="chatgpt, writing, coding">
                <small>Separate tags with commas</small>
            </div>
            
            <div class="form-group checkbox-group">
                <label>
                    <input type="checkbox" name="is_public" value="1" <?php echo $prompt['is_public'] ? 'checked' : ''; ?>>
                    Make this prompt public
                </label>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update Prompt</button>
                <a href="<?php echo BASE_URL; ?>/dashboard" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../footer.php'; ?>
