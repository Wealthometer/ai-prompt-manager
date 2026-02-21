<?php 
$pageTitle = 'Dashboard - AI Prompt Manager';
include __DIR__ . '/header.php'; 
?>

<div class="container">
    <div class="dashboard-header">
        <h1>My Dashboard</h1>
        <a href="<?php echo BASE_URL; ?>/prompts/create" class="btn btn-primary">Create New Prompt</a>
    </div>
    
    <div class="dashboard-stats">
        <div class="stat-card">
            <h3><?php echo count($prompts); ?></h3>
            <p>Total Prompts</p>
        </div>
        <div class="stat-card">
            <h3><?php echo count($collections); ?></h3>
            <p>Collections</p>
        </div>
    </div>
    
    <div class="dashboard-section">
        <h2>My Prompts</h2>
        <?php if (empty($prompts)): ?>
            <p class="no-results">You haven't created any prompts yet.</p>
        <?php else: ?>
            <div class="prompts-list">
                <?php foreach ($prompts as $prompt): ?>
                    <div class="prompt-item">
                        <div class="prompt-item-content">
                            <h3>
                                <a href="<?php echo BASE_URL; ?>/prompts/view?id=<?php echo $prompt['id']; ?>">
                                    <?php echo htmlspecialchars($prompt['title']); ?>
                                </a>
                            </h3>
                            <p><?php echo htmlspecialchars(substr($prompt['description'] ?: $prompt['content'], 0, 100)); ?>...</p>
                            <div class="prompt-meta">
                                <span class="<?php echo $prompt['is_public'] ? 'public' : 'private'; ?>">
                                    <?php echo $prompt['is_public'] ? '🌐 Public' : '🔒 Private'; ?>
                                </span>
                                <span>⭐ <?php echo number_format($prompt['avg_rating'], 1); ?></span>
                                <span>👁 <?php echo $prompt['views']; ?> views</span>
                                <span><?php echo date('M d, Y', strtotime($prompt['created_at'])); ?></span>
                            </div>
                        </div>
                        <div class="prompt-item-actions">
                            <a href="<?php echo BASE_URL; ?>/prompts/edit?id=<?php echo $prompt['id']; ?>" class="btn btn-small">Edit</a>
                            <form method="POST" action="<?php echo BASE_URL; ?>/prompts/delete" style="display: inline;">
                                <input type="hidden" name="csrf_token" value="<?php echo csrfToken(); ?>">
                                <input type="hidden" name="id" value="<?php echo $prompt['id']; ?>">
                                <button type="submit" class="btn btn-small btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    
    <div class="dashboard-section">
        <h2>My Collections</h2>
        <a href="<?php echo BASE_URL; ?>/collections/create" class="btn btn-secondary">Create Collection</a>
        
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
                            <a href="<?php echo BASE_URL; ?>/collections/export?id=<?php echo $collection['id']; ?>" class="export-link">Export JSON</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/footer.php'; ?>
