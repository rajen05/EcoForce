// Navigation bar JavaScript functionality for EcoForce application
document.addEventListener('DOMContentLoaded', function() {
    // ACTIVE LINK HIGHLIGHTING
    // Get current page URL
    const currentLocation = window.location.href;
    
    // Highlight the current page in the navigation
    const navLinks = document.querySelectorAll('.nav-items a');
    navLinks.forEach(link => {
        if (link.href === currentLocation || currentLocation.includes(link.getAttribute('href'))) {
            link.classList.add('active');
        }
    });
    
    // MOBILE MENU FUNCTIONALITY
    // Toggle mobile menu when hamburger icon is clicked
    window.toggleMenu = function() {
        const navItems = document.querySelector('.nav-items');
        const hamburger = document.querySelector('.hamburger');
        
        if (!navItems || !hamburger) return;
        
        navItems.classList.toggle('active');
        hamburger.textContent = navItems.classList.contains('active') ? '✕' : '☰';
        
        // Prevent body scrolling when menu is open
        document.body.style.overflow = navItems.classList.contains('active') ? 'hidden' : '';
    };
    
    // Close menu when clicking outside
    document.addEventListener('click', function(event) {
        const navItems = document.querySelector('.nav-items');
        const hamburger = document.querySelector('.hamburger');
        
        if (navItems && hamburger && navItems.classList.contains('active') && 
            !event.target.closest('.nav-links') && 
            event.target !== hamburger) {
            navItems.classList.remove('active');
            hamburger.textContent = '☰';
            document.body.style.overflow = '';
        }
    });
    
    // DROPDOWN MENU FUNCTIONALITY FOR MOBILE
    // Get all dropdown toggle links
    const dropdownToggles = document.querySelectorAll('.features-menu, .user-profile');
    
    // Add click event listener to each dropdown toggle in mobile view
    dropdownToggles.forEach(toggle => {
        toggle.addEventListener('click', function(e) {
            // Only handle click in mobile view
            if (window.innerWidth <= 768) {
                e.preventDefault(); // Prevent default link behavior
                
                // Find the parent dropdown element
                const dropdown = this.closest('.dropdown');
                if (!dropdown) return;
                
                // Add/remove active class to toggle dropdown visibility in mobile
                dropdown.classList.toggle('active');
                
                // Hide all other dropdowns
                document.querySelectorAll('.dropdown').forEach(otherDropdown => {
                    if (otherDropdown !== dropdown && otherDropdown.classList.contains('active')) {
                        otherDropdown.classList.remove('active');
                    }
                });
            }
        });
    });
    
    // Close mobile dropdowns when clicking elsewhere
    document.addEventListener('click', function(e) {
        if (window.innerWidth <= 768 && 
            !e.target.matches('.features-menu') && 
            !e.target.matches('.user-profile') && 
            !e.target.closest('.dropdown')) {
            document.querySelectorAll('.dropdown.active').forEach(dropdown => {
                dropdown.classList.remove('active');
            });
        }
    });
    
    // Close mobile menu when clicking on a menu item (except dropdown toggles)
    document.querySelectorAll('.nav-items a:not(.features-menu):not(.user-profile)').forEach(link => {
        link.addEventListener('click', function() {
            if (window.innerWidth <= 768) {
                const navItems = document.querySelector('.nav-items');
                const hamburger = document.querySelector('.hamburger');
                
                if (navItems && navItems.classList.contains('active')) {
                    navItems.classList.remove('active');
                    if (hamburger) hamburger.textContent = '☰';
                    document.body.style.overflow = '';
                }
            }
        });
    });
    
    // MODAL HANDLING FOR VARIOUS MODALS
    document.querySelectorAll('.modal, .detail-modal').forEach(function(modal) {
        ['click', 'touchstart'].forEach(function(eventType) {
            modal.addEventListener(eventType, function(event) {
                // If the click/touch is directly on the modal (outside the content)
                if (event.target === modal) {
                    event.preventDefault(); // Prevent default behavior
                    if (modal.id == 'addItemModal') {
                        if (typeof closeAddListing === 'function') closeAddListing();
                    } else if (modal.id === 'editItemModal') {
                        if (typeof closeEditModal === 'function') closeEditModal();
                    } else if (modal.id === 'itemDetailModal') {
                        if (typeof closeItemDetails === 'function') closeItemDetails();
                    } else if (modal.classList.contains('modal')) {
                        modal.style.display = 'none';
                    }
                }
            });
        });
    });
});Update on 2024-11-12 06:02:30
Update on 2024-12-09 06:22:56
Update on 2024-12-14 16:02:06
Update on 2024-12-28 17:11:44
Update on 2025-01-19 08:02:24
Update on 2025-02-08 20:32:12
Update on 2025-02-15 14:13:14
