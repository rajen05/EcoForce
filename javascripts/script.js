// Function to handle logout
function logoutUser() {
    if (confirm('Are you sure you want to logout?')) {
        window.location.href = 'logout.php';
    }
}

var nextBtn = document.querySelector('.next'),
    prevBtn = document.querySelector('.prev'),
    carousel = document.querySelector('.carousel'),
    list = document.querySelector('.list'), 
    item = document.querySelectorAll('.item'),
    runningTime = document.querySelector('.carousel .timeRunning') 

let timeRunning = 3000 
let timeAutoNext = 7000

nextBtn.onclick = function(){
    showSlider('next')
}

prevBtn.onclick = function(){
    showSlider('prev')
}

let runTimeOut 

let runNextAuto = setTimeout(() => {
    nextBtn.click()
}, timeAutoNext)


function resetTimeAnimation() {
    runningTime.style.animation = 'none'
    runningTime.offsetHeight /* trigger reflow */
    runningTime.style.animation = null 
    runningTime.style.animation = 'runningTime 7s linear 1 forwards'
}


function showSlider(type) {
    let sliderItemsDom = list.querySelectorAll('.carousel .list .item')
    if(type === 'next'){
        list.appendChild(sliderItemsDom[0])
        carousel.classList.add('next')
    } else{
        list.prepend(sliderItemsDom[sliderItemsDom.length - 1])
        carousel.classList.add('prev')
    }

    clearTimeout(runTimeOut)

    runTimeOut = setTimeout( () => {
        carousel.classList.remove('next')
        carousel.classList.remove('prev')
    }, timeRunning)


    clearTimeout(runNextAuto)
    runNextAuto = setTimeout(() => {
        nextBtn.click()
    }, timeAutoNext)

    resetTimeAnimation() // Reset the running time animation
}

// Start the initial animation 
resetTimeAnimation()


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

// Close menu when clicking on a nav link, but not on dropdown toggles
document.querySelectorAll('.nav-items a').forEach(link => {
    link.addEventListener('click', (e) => {
        // Don't close menu when clicking on dropdown toggles
        if (link.classList.contains('features-menu') || link.closest('.dropdown-content')) {
            return;
        }
        
        const navItems = document.querySelector('.nav-items');
        const hamburger = document.querySelector('.hamburger');
        
        if (navItems.classList.contains('active')) {
            navItems.classList.remove('active');
            hamburger.textContent = '☰';
            document.body.style.overflow = '';
        }
    });
});

// Handle dropdown menu behavior on mobile
document.querySelectorAll('.dropdown-content a').forEach(dropdownLink => {
    dropdownLink.addEventListener('click', () => {
        const navItems = document.querySelector('.nav-items');
        const hamburger = document.querySelector('.hamburger');
        
        if (navItems.classList.contains('active')) {
            navItems.classList.remove('active');
            hamburger.textContent = '☰';
            document.body.style.overflow = '';
        }
    });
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
                }
            }
        });
    });
    
    // Close dropdowns when clicking elsewhere
    document.addEventListener('click', function(e) {
        if (!e.target.matches('.features-menu') && !e.target.matches('.user-profile')) {
            const dropdowns = document.querySelectorAll('.dropdown-content');
            dropdowns.forEach(dropdown => {
                if (dropdown.style.display === 'block' && !dropdown.contains(e.target)) {
                    dropdown.style.display = 'none';
                }
            });
        }
    });
});
Update on 2024-11-20 16:35:33
Update on 2025-01-14 05:45:34
Update on 2025-02-05 17:44:30
