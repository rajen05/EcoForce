// Wait for the DOM to load
document.addEventListener('DOMContentLoaded', () => {
    // Get modal elements
    const modal = document.getElementById('postModal');
    const btn = document.getElementById('newPostBtn');
    const span = document.getElementsByClassName('close')[0];
    const form = document.getElementById('postForm');

    // Open modal when button is clicked
    btn.onclick = function() {
        modal.style.display = "block";
    }

    // Close modal when X is clicked
    span.onclick = function() {
        modal.style.display = "none";
    }

    // Close modal when clicking outside
    window.onclick = function(event) {
        if (event.target == modal) {
            modal.style.display = "none";
        }
    }

    // Handle form submission
    form.onsubmit = function(e) {
        e.preventDefault();
        
        // Get form values
        const title = document.getElementById('postTitle').value;
        const content = document.getElementById('postContent').value;
        
        // Create new post element
        const post = document.createElement('div');
        post.className = 'post-card';
        post.innerHTML = `
            <h3>${title}</h3>
            <p>${content}</p>
        `;
        
        // Add post to container
        document.querySelector('.posts-container').prepend(post);
        
        // Reset form and close modal
        form.reset();
        modal.style.display = "none";
    }
});
Update on 2024-12-04 02:57:04
Update on 2024-12-15 17:41:14
Update on 2025-01-03 17:50:29
Update on 2025-01-03 17:46:24
Update on 2025-02-09 23:08:19
