// Cart functionality
let cart = JSON.parse(localStorage.getItem('ecoCart')) || [];
const cartModal = document.getElementById('cartModal');
const cartLink = document.querySelector('nav a[href="cart.php"]');

// Mock user data (in a real app, this would come from a backend)
let userData = {
    points: 750,
    rank: 'Eco Explorer',
    nextRank: 'Eco Guardian',
    progress: 60
};

// Cart functions
function addToCart(program) {
    cart.push(program);
    localStorage.setItem('ecoCart', JSON.stringify(cart));
    updateCartCount();
}

function updateCartCount() {
    document.getElementById('totalPrograms').textContent = cart.length;
}

function displayCart() {
    const cartItems = document.getElementById('cartItems');
    cartItems.innerHTML = '';
    
    cart.forEach(program => {
        const item = document.createElement('div');
        item.className = 'cart-item';
        item.innerHTML = `
            <span>${program.name}</span>
            <span>${program.date}</span>
            <button onclick="removeFromCart('${program.name}')" class="remove-btn">Remove</button>
        `;
        cartItems.appendChild(item);
    });
}

function removeFromCart(programName) {
    cart = cart.filter(program => program.name !== programName);
    localStorage.setItem('ecoCart', JSON.stringify(cart));
    displayCart();
    updateCartCount();
}

// Function to open program details
function openProgramDetails(name, date, location, rewards, description) {
    const modal = document.getElementById('programModal');
    const modalContent = document.querySelector('#programModal .modal-content');
    
    modalContent.innerHTML = `
        <h2>${name}</h2>
        <p><strong>Date:</strong> ${date}</p>
        <p><strong>Location:</strong> ${location}</p>
        <p><strong>Rewards:</strong> ${rewards}</p>
        <p><strong>Description:</strong> ${description}</p>
        <button onclick="addToCart({name: '${name}', date: '${date}'})" class="join-btn">Join Program</button>
    `;
    
    modal.style.display = 'block';
}

// Initialize cart count
updateCartCount();
Update on 2024-12-23 22:34:33
Update on 2025-01-30 01:04:04
