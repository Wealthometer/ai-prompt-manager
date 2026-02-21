<?php 
$pageTitle = 'My Collections - AI Prompt Manager';
include __DIR__ . '/../header.php'; 
?>

<div class="container">
    <div class="dashboard-header">
        <h1>My Collections</h1>
        <a href="<?php echo BASE_URL; ?>/collections/create" class="btn btn-primary">Create Collection</a>
    </div>
    
    <?php if (empty($collections)): ?>
        <p class="no-results">You haven't created any collections yet.</p>
    <?php else: ?>
        <div class="collections-grid">
            <?php foreach ($collections as $collection): ?>
                <div class="collection-card">
                    <h3>
                        <a href="<?php echo BASE_URL; ?>/collections/view?id=<?php echo $collection['id']; ?>">
                            <?php echo htmlspecialchars($collection['name']); ?>
                        </a>
                    </h3>
                    <p><?php echo htmlspecialchars($collection['description']); ?></p>
                    <div class="collection-meta">
                        <span><?php echo $collection['prompt_count']; ?> prompts</span>
                        <span><?php echo $collection['is_public'] ? '🌐 Public' : '🔒 Private'; ?></span>
                        <a href="<?php echo BASE_URL; ?>/collections/export?id=<?php echo $collection['id']; ?>" class="export-link">📥 Export</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../footer.php'; ?>
