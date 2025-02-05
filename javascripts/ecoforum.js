document.addEventListener('DOMContentLoaded', function() {
    // Elements
    const tipsGrid = document.querySelector('.tips-grid');
    const categoryBtns = document.querySelectorAll('.category-btn');

    // Official Tips Data
    const tips = {
        energy: [
            {
                icon: 'fa-bolt',
                title: 'Switch to LED Bulbs',
                content: 'Replace traditional bulbs with LED lights to save up to 75% on lighting energy costs.'
            },
            {
                icon: 'fa-temperature-low',
                title: 'Optimal Thermostat Settings',
                content: 'Set your thermostat to 68°F in winter and 78°F in summer for optimal energy efficiency.'
            },
            {
                icon: 'fa-plug',
                title: 'Unplug Electronics',
                content: 'Unplug devices when not in use to prevent phantom energy consumption.'
            }
        ],
        waste: [
            {
                icon: 'fa-recycle',
                title: 'Proper Recycling',
                content: 'Learn which items can be recycled in your area and sort them properly.'
            },
            {
                icon: 'fa-box',
                title: 'Reduce Packaging',
                content: 'Choose products with minimal packaging or bring your own containers.'
            },
            {
                icon: 'fa-trash',
                title: 'Composting',
                content: 'Start composting food scraps and yard waste to reduce landfill waste.'
            }
        ],
        water: [
            {
                icon: 'fa-shower',
                title: 'Fix Leaks',
                content: 'Regular maintenance of faucets and pipes can save thousands of gallons annually.'
            },
            {
                icon: 'fa-faucet',
                title: 'Water-Efficient Fixtures',
                content: 'Install low-flow showerheads and faucet aerators to reduce water usage.'
            },
            {
                icon: 'fa-cloud-rain',
                title: 'Rain Collection',
                content: 'Use rain barrels to collect rainwater for garden irrigation.'
            }
        ],
        transport: [
            {
                icon: 'fa-bicycle',
                title: 'Bike More',
                content: 'Use bicycles for short trips to reduce carbon emissions and stay healthy.'
            },
            {
                icon: 'fa-car',
                title: 'Car Maintenance',
                content: 'Regular car maintenance ensures optimal fuel efficiency.'
            },
            {
                icon: 'fa-users',
                title: 'Carpooling',
                content: 'Share rides with colleagues to reduce traffic and emissions.'
            }
        ]
    };

    // Event listeners for category buttons
    categoryBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            // Remove active class from all buttons
            categoryBtns.forEach(b => b.classList.remove('active'));
            // Add active class to clicked button
            btn.classList.add('active');
            // Display tips for selected category
            displayTips(btn.dataset.category);
        });
    });

    // Display tips for a category
    function displayTips(category) {
        tipsGrid.innerHTML = '';
        tips[category].forEach(tip => {
            const tipCard = document.createElement('div');
            tipCard.className = 'tip-card';
            tipCard.innerHTML = `
                <div class="tip-icon">
                    <i class="fas ${tip.icon}"></i>
                </div>
                <h3 class="tip-title" style="color: #fff; background-color: transparent;">${tip.title}</h3>
                <p class="tip-description" style="color: #fff;">${tip.content}</p>
            `;
            tipsGrid.appendChild(tipCard);
        });
    }

    // Display initial tips (energy category)
    displayTips('energy');

    // go to dashboard on click
    document.querySelector(".user-profile").addEventListener("click", function(event) {
        event.preventDefault(); // Prevent default link behavior
        window.location.href = "dashboard.php";
    });

    
});
Update on 2024-11-10 19:30:46
Update on 2025-01-02 15:38:20
Update on 2025-01-08 22:16:54
Update on 2025-01-30 20:28:22
Update on 2025-02-06 00:42:19
