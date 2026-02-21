<?php 
$pageTitle = 'Home - AI Prompt Manager';
include __DIR__ . '/header.php'; 
?>

<div class="container">
    <div class="hero">
        <h1>Welcome to AI Prompt Manager</h1>
        <p>Store, organize, and share your AI prompts with the community</p>
        <div class="hero-actions">
            <?php if (isLoggedIn()): ?>
                <a href="<?php echo BASE_URL; ?>/prompts/create" class="btn btn-primary">Create Prompt</a>
                <a href="<?php echo BASE_URL; ?>/dashboard" class="btn btn-secondary">My Dashboard</a>
            <?php else: ?>
                <a href="<?php echo BASE_URL; ?>/register" class="btn btn-primary">Get Started</a>
                <a href="<?php echo BASE_URL; ?>/search" class="btn btn-secondary">Browse Prompts</a>
            <?php endif; ?>
        </div>
    </div>
    
    <?php if (!empty($popularTags)): ?>
    <div class="popular-tags">
        <h2>Popular Tags</h2>
        <div class="tag-cloud">
            <?php foreach ($popularTags as $tag): ?>
                <a href="<?php echo BASE_URL; ?>/search?tag=<?php echo urlencode($tag['name']); ?>" class="tag">
                    <?php echo htmlspecialchars($tag['name']); ?> 
                    <span class="tag-count">(<?php echo $tag['prompt_count']; ?>)</span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
    
    <div class="recent-prompts">
        <h2>Recent Public Prompts</h2>
        <?php if (empty($prompts)): ?>
            <p class="no-results">No public prompts yet. Be the first to share!</p>
        <?php else: ?>
            <div class="prompts-grid">
                <?php foreach ($prompts as $prompt): ?>
                    <div class="prompt-card">
                        <h3>
                            <a href="<?php echo BASE_URL; ?>/prompts/view?id=<?php echo $prompt['id']; ?>">
                                <?php echo htmlspecialchars($prompt['title']); ?>
                            </a>
                        </h3>
                        <p class="prompt-description">
                            <?php echo htmlspecialchars(substr($prompt['description'] ?: $prompt['content'], 0, 150)); ?>...
                        </p>
                        <div class="prompt-meta">
                            <span class="author">By <?php echo htmlspecialchars($prompt['username']); ?></span>
                            <span class="rating">⭐ <?php echo number_format($prompt['avg_rating'], 1); ?></span>
                            <span class="views">👁 <?php echo $prompt['views']; ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/footer.php'; ?>
