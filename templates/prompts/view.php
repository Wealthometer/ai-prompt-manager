<?php 
$pageTitle = htmlspecialchars($prompt['title']) . ' - AI Prompt Manager';
include __DIR__ . '/../header.php'; 
?>

<div class="container">
    <div class="prompt-view">
        <div class="prompt-header">
            <h1><?php echo htmlspecialchars($prompt['title']); ?></h1>
            <div class="prompt-meta">
                <span class="author">By <?php echo htmlspecialchars($prompt['username']); ?></span>
                <span class="date"><?php echo date('M d, Y', strtotime($prompt['created_at'])); ?></span>
                <span class="views">👁 <?php echo $prompt['views']; ?> views</span>
                <span class="rating">⭐ <?php echo number_format($prompt['avg_rating'], 1); ?> (<?php echo $prompt['rating_count']; ?> ratings)</span>
            </div>
        </div>
        
        <?php if (!empty($prompt['description'])): ?>
        <div class="prompt-description">
            <p><?php echo nl2br(htmlspecialchars($prompt['description'])); ?></p>
        </div>
        <?php endif; ?>
        
        <div class="prompt-content">
            <h3>Prompt Content</h3>
            <div class="content-box">
                <pre><?php echo htmlspecialchars($prompt['content']); ?></pre>
                <button class="btn btn-secondary btn-copy" onclick="copyPrompt()">📋 Copy</button>
            </div>
        </div>
        
        <?php if (!empty($promptTags)): ?>
        <div class="prompt-tags">
            <h3>Tags</h3>
            <div class="tag-list">
                <?php foreach ($promptTags as $tag): ?>
                    <a href="<?php echo BASE_URL; ?>/search?tag=<?php echo urlencode($tag['name']); ?>" class="tag">
                        <?php echo htmlspecialchars($tag['name']); ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
        
        <?php if (isLoggedIn()): ?>
        <div class="rating-section">
            <h3>Rate this Prompt</h3>
            <div class="rating-input">
                <div class="stars" id="ratingStars">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <span class="star <?php echo ($userRating && $userRating['rating'] >= $i) ? 'active' : ''; ?>" 
                              data-rating="<?php echo $i; ?>"
                              onclick="submitRating(<?php echo $i; ?>)">★</span>
                    <?php endfor; ?>
                </div>
                <p id="ratingMessage"></p>
            </div>
        </div>
        <?php endif; ?>
        
        <?php if (!empty($ratings)): ?>
        <div class="ratings-list">
            <h3>User Reviews</h3>
            <?php foreach ($ratings as $rating): ?>
                <?php if (!empty($rating['review'])): ?>
                <div class="rating-item">
                    <div class="rating-header">
                        <strong><?php echo htmlspecialchars($rating['username']); ?></strong>
                        <span class="rating-stars">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <span class="<?php echo $i <= $rating['rating'] ? 'active' : ''; ?>">★</span>
                            <?php endfor; ?>
                        </span>
                    </div>
                    <p><?php echo nl2br(htmlspecialchars($rating['review'])); ?></p>
                    <small><?php echo date('M d, Y', strtotime($rating['created_at'])); ?></small>
                </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
function copyPrompt() {
    const content = document.querySelector('.content-box pre').textContent;
    navigator.clipboard.writeText(content).then(() => {
        alert('Prompt copied to clipboard!');
    });
}

function submitRating(rating) {
    fetch('<?php echo BASE_URL; ?>/api/rate', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            prompt_id: <?php echo $prompt['id']; ?>,
            rating: rating,
            csrf_token: '<?php echo csrfToken(); ?>'
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.querySelectorAll('.star').forEach((star, index) => {
                star.classList.toggle('active', index < rating);
            });
            document.getElementById('ratingMessage').textContent = 'Thank you for rating!';
            setTimeout(() => location.reload(), 1000);
        } else {
            document.getElementById('ratingMessage').textContent = data.message;
        }
    });
}
</script>

<?php include __DIR__ . '/../footer.php'; ?>
