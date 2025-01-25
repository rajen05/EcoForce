document.addEventListener('DOMContentLoaded', function() {
    // Get filter elements
    const areaFilter = document.getElementById('area-filter');
    const dateFilter = document.getElementById('date-filter');
    const typeFilter = document.getElementById('type-filter');
    const clearFiltersBtn = document.getElementById('clear-filters');
    const pickupsList = document.querySelector('.pickups-list');

    // Initialize filters
    function initializeFilters() {
        areaFilter.value = '';
        dateFilter.value = '';
        typeFilter.value = '';
    }

    // Fetch vans from API
    async function fetchVans(filters = {}) {
        try {
            const queryParams = new URLSearchParams(filters).toString();
            const response = await fetch(`http://localhost:3000/api/vans/filter?${queryParams}`);
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return await response.json();
        } catch (error) {
            console.error('Error fetching vans:', error);
            return [];
        }
    }

    // Create van card from template
    function createVanCard(van) {
        const template = document.getElementById('pickup-card-template');
        const card = template.content.cloneNode(true);

        // Set status
        const statusDiv = card.querySelector('.pickup-status');
        statusDiv.textContent = van.status === 'active' ? 'Available' : 'Full';
        statusDiv.classList.add(van.status);

        // Set area and date
        card.querySelector('.area-name').textContent = van.area_name;
        const date = new Date(van.date);
        card.querySelector('.pickup-date').textContent = date.toLocaleDateString('en-US', {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });

        // Set location and time slots
        card.querySelector('.exact-location').textContent = van.location;
        card.querySelector('.slots').textContent = van.time_slots;

        // Set accepted waste types
        const wasteTypes = van.accepted_waste.map(type => 
            type.charAt(0).toUpperCase() + type.slice(1)
        ).join(', ');
        card.querySelector('.waste-types').textContent = wasteTypes;

        // Set van info
        card.querySelector('.van-number').textContent = van.van_number;
        card.querySelector('.capacity').textContent = van.capacity;
        card.querySelector('.contact').textContent = van.contact;

        return card;
    }

    // Display vans with optional filters
    async function displayVans() {
        const filters = {
            area: areaFilter.value,
            date: dateFilter.value,
            waste_type: typeFilter.value
        };

        const vans = await fetchVans(filters);
        pickupsList.innerHTML = '';

        if (vans.length === 0) {
            const noResults = document.createElement('div');
            noResults.className = 'no-results';
            noResults.textContent = 'No pickup vans found matching your filters.';
            pickupsList.appendChild(noResults);
            return;
        }

        vans.forEach(van => {
            const card = createVanCard(van);
            pickupsList.appendChild(card);
        });
    }

    // Add event listeners
    areaFilter.addEventListener('change', displayVans);
    dateFilter.addEventListener('change', displayVans);
    typeFilter.addEventListener('change', displayVans);

    clearFiltersBtn.addEventListener('click', () => {
        initializeFilters();
        displayVans();
    });

    // Initialize the page
    initializeFilters();
    displayVans();
});
Update on 2024-12-04 23:07:29
Update on 2024-12-05 14:15:30
Update on 2024-12-08 05:45:07
Update on 2024-12-18 23:01:50
Update on 2025-01-12 00:53:40
Update on 2025-01-25 09:08:22
