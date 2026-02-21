// Main JavaScript for AI Prompt Manager

document.addEventListener('DOMContentLoaded', function() {
    // Auto-hide flash messages after 5 seconds
    const flashMessages = document.querySelectorAll('.flash-message');
    flashMessages.forEach(function(msg) {
        setTimeout(function() {
            msg.style.opacity = '0';
            setTimeout(function() {
                msg.style.display = 'none';
            }, 300);
        }, 5000);
    });
    
    // Confirm delete actions
    const deleteForms = document.querySelectorAll('form[action*="delete"]');
    deleteForms.forEach(function(form) {
        form.addEventListener('submit', function(e) {
            if (!confirm('Are you sure you want to delete this?')) {
                e.preventDefault();
            }
        });
    });
});

// Copy to clipboard function
function copyToClipboard(text) {
    const textarea = document.createElement('textarea');
    textarea.value = text;
    document.body.appendChild(textarea);
    textarea.select();
    document.execCommand('copy');
    document.body.removeChild(textarea);
}

// Star rating hover effect
document.addEventListener('DOMContentLoaded', function() {
    const stars = document.querySelectorAll('.rating-input .star');
    
    stars.forEach(function(star, index) {
        star.addEventListener('mouseenter', function() {
            highlightStars(index);
        });
    });
    
    const ratingInput = document.querySelector('.rating-input');
    if (ratingInput) {
        ratingInput.addEventListener('mouseleave', function() {
            resetStars();
        });
    }
});

function highlightStars(index) {
    const stars = document.querySelectorAll('.rating-input .star');
    stars.forEach(function(star, i) {
        if (i <= index) {
            star.classList.add('active');
        } else {
            star.classList.remove('active');
        }
    });
}

function resetStars() {
    const stars = document.querySelectorAll('.rating-input .star');
    const currentRating = document.querySelector('.rating-input .star.active');
    
    if (!currentRating) {
        stars.forEach(function(star) {
            star.classList.remove('active');
        });
    }
}
