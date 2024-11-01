// Mock user data (in a real app, this would come from a backend)
const userData = {
    points: 750,
    rank: calculateRank(750)
};

// Function to calculate rank based on points
function calculateRank(points) {
    if (points >= 1000) return 'Eco Master';
    if (points >= 750) return 'Eco Guardian';
    if (points >= 500) return 'Eco Explorer';
    if (points >= 250) return 'Eco Enthusiast';
    return 'Eco Novice';
}

// Get DOM elements
const rankBtn = document.querySelector('.rank-btn');
const rankPopup = document.getElementById('rankPopup');
const closeBtn = document.querySelector('.close-btn');
const currentRank = document.getElementById('currentRank');
const currentPoints = document.getElementById('currentPoints');

// Update rank display
function updateRankDisplay() {
    currentRank.textContent = userData.rank;
    currentPoints.textContent = userData.points;
}

// Event listener for rank button
rankBtn.addEventListener('click', (e) => {
    e.preventDefault();
    rankPopup.style.display = 'block';
    updateRankDisplay();
});

// Event listener for close button
closeBtn.addEventListener('click', () => {
    rankPopup.style.display = 'none';
});

// Close popup when clicking outside
window.addEventListener('click', (e) => {
    if (e.target === rankPopup) {
        rankPopup.style.display = 'none';
    }
});
Update on 2024-11-02 00:09:08
