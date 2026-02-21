<?php 
$pageTitle = htmlspecialchars($collection['name']) . ' - AI Prompt Manager';
include __DIR__ . '/../header.php'; 
?>

<div class="container">
    <div class="collection-view">
        <div class="collection-header">
            <h1><?php echo htmlspecialchars($collection['name']); ?></h1>
            <div class="collection-actions">
                <a href="<?php echo BASE_URL; ?>/collections/export?id=<?php echo $collection['id']; ?>" class="btn btn-secondary">
                    📥 Export JSON
                </a>
            </div>
        </div>
        
        <?php if (!empty($collection['description'])): ?>
        <p class="collection-description"><?php echo nl2br(htmlspecialchars($collection['description'])); ?></p>
        <?php endif; ?>
        
        <div class="collection-prompts">
            <h2>Prompts in this Collection (<?php echo count($prompts); ?>)</h2>
            
            <?php if (empty($prompts)): ?>
                <p class="no-results">No prompts in this collection yet.</p>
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
                                <p><?php echo htmlspecialchars(substr($prompt['description'] ?: $prompt['content'], 0, 150)); ?>...</p>
                                <div class="prompt-meta">
                                    <span>⭐ <?php echo number_format($prompt['avg_rating'], 1); ?></span>
                                    <span>👁 <?php echo $prompt['views']; ?> views</span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../footer.php'; ?>
