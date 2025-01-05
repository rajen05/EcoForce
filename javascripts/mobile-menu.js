// Mobile menu functionality
function toggleMenu() {
    const navItems = document.querySelector('.nav-items');
    const hamburger = document.querySelector('.hamburger');
    
    navItems.classList.toggle('active');
    hamburger.textContent = navItems.classList.contains('active') ? '✕' : '☰';
    
    // Prevent body scrolling when menu is open
    document.body.style.overflow = navItems.classList.contains('active') ? 'hidden' : '';
}

// Close menu when clicking outside
document.addEventListener('click', (e) => {
    const navItems = document.querySelector('.nav-items');
    const hamburger = document.querySelector('.hamburger');
    
    if (!e.target.closest('.nav-links') && navItems.classList.contains('active')) {
        navItems.classList.remove('active');
        hamburger.textContent = '☰';
        document.body.style.overflow = '';
    }
});

// Close menu when clicking on a nav link
document.querySelectorAll('.nav-items a').forEach(link => {
    if (!link.closest('.dropdown-content') && !link.classList.contains('features-menu') && !link.classList.contains('user-profile')) {
        link.addEventListener('click', () => {
            const navItems = document.querySelector('.nav-items');
            const hamburger = document.querySelector('.hamburger');
            
            if (navItems.classList.contains('active')) {
                navItems.classList.remove('active');
                hamburger.textContent = '☰';
                document.body.style.overflow = '';
            }
        });
    }
});

// Add mobile dropdown toggle functionality
document.addEventListener('DOMContentLoaded', function() {
    // Get all dropdown toggle links
    const dropdownToggles = document.querySelectorAll('.features-menu, .user-profile');
    
    // Add click event listener to each dropdown toggle
    dropdownToggles.forEach(toggle => {
        toggle.addEventListener('click', function(e) {
            // Check if we're in mobile view
            if (window.innerWidth <= 768) {
                e.preventDefault(); // Prevent default link behavior
                
                // Find the parent dropdown element
                const dropdown = this.closest('.dropdown');
                
                // Find the dropdown content within this dropdown
                const dropdownContent = dropdown.querySelector('.dropdown-content');
                
                // Toggle display of dropdown content
                if (dropdownContent.style.display === 'block') {
                    dropdownContent.style.display = 'none';
                } else {
                    // Hide all other dropdowns first
                    document.querySelectorAll('.dropdown-content').forEach(content => {
                        content.style.display = 'none';
                    });
                    
                    // Show this dropdown
                    dropdownContent.style.display = 'block';
                    
                    // Ensure dropdown is visible on mobile
                    dropdownContent.style.position = 'absolute';
                    dropdownContent.style.zIndex = '1000';
                    
                    // Special handling for profile dropdown
                    if (dropdown.classList.contains('user-profile-dropdown')) {
                        if (window.innerWidth <= 768) {
                            // Position the profile dropdown correctly in mobile view
                            dropdownContent.style.right = '0';
                            dropdownContent.style.top = '100%';
                            dropdownContent.style.width = '150px';
                            dropdownContent.style.backgroundColor = '#333';
                            dropdownContent.style.boxShadow = '0 8px 16px rgba(0,0,0,0.2)';
                        }
                    }
                }
            }
        });
    });
    
    // Close dropdowns when clicking elsewhere
    document.addEventListener('click', function(e) {
        if (!e.target.matches('.features-menu') && !e.target.matches('.user-profile') && 
            !e.target.closest('.profile-img')) {
            const dropdowns = document.querySelectorAll('.dropdown-content');
            dropdowns.forEach(dropdown => {
                if (dropdown.style.display === 'block' && !dropdown.contains(e.target)) {
                    dropdown.style.display = 'none';
                }
            });
        }
    });
});
Update on 2024-11-20 12:51:15
Update on 2024-11-23 11:25:43
Update on 2024-12-19 18:21:54
Update on 2024-12-25 14:40:37
Update on 2025-01-06 03:34:26
