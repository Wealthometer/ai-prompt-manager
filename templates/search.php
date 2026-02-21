<?php 
$pageTitle = 'Search - AI Prompt Manager';
include __DIR__ . '/header.php'; 
?>

<div class="container">
    <h1>Search Prompts</h1>
    
    <form method="GET" action="<?php echo BASE_URL; ?>/search" class="search-form">
        <div class="search-input-group">
            <input type="text" name="q" placeholder="Search prompts..." value="<?php echo htmlspecialchars($search_term); ?>">
            <button type="submit" class="btn btn-primary">Search</button>
        </div>
    </form>
    
    <?php if (!empty($popularTags)): ?>
    <div class="filter-tags">
        <h3>Filter by Tag:</h3>
        <div class="tag-cloud">
            <?php foreach ($popularTags as $tag): ?>
                <a href="<?php echo BASE_URL; ?>/search?tag=<?php echo urlencode($tag['name']); ?>" 
                   class="tag <?php echo $tag_filter === $tag['name'] ? 'active' : ''; ?>">
                    <?php echo htmlspecialchars($tag['name']); ?>
                    <span class="tag-count">(<?php echo $tag['prompt_count']; ?>)</span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
    
    <div class="search-results">
        <?php if (!empty($search_term) || !empty($tag_filter)): ?>
            <h2>Search Results</h2>
            <?php if (empty($results)): ?>
                <p class="no-results">No prompts found matching your search.</p>
            <?php else: ?>
                <div class="prompts-grid">
                    <?php foreach ($results as $prompt): ?>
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
        <?php else: ?>
            <p class="no-results">Enter a search term or select a tag to find prompts.</p>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/footer.php'; ?>
