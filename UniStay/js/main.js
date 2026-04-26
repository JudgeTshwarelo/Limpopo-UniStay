// Main JavaScript utilities for UniStay

// API helper
async function apiCall(endpoint, method = 'GET', data = null) {
    const options = {
        method,
        headers: {
            'Content-Type': 'application/json',
        }
    };
    
    if (data) {
        options.body = JSON.stringify(data);
    }
    
    const response = await fetch(endpoint, options);
    return response.json();
}

// Add to favorites
document.addEventListener('submit', function(e) {
    if (e.target.getAttribute('action') === '/api/favorites') {
        e.preventDefault();
        const listingId = e.target.querySelector('input[name="listing_id"]').value;
        
        apiCall('/api/favorites', 'POST', { listing_id: listingId })
            .then(response => {
                if (response.error) {
                    alert(response.error);
                } else {
                    window.location.reload();
                }
            });
    }
});

// Auto-submit message form with Enter key
document.addEventListener('keypress', function(e) {
    if (e.key === 'Enter' && e.ctrlKey) {
        e.target.form.submit();
    }
});

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    // Add any initialization code here
});
