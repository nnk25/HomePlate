<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meal Filter Tabs</title>
    <style>
        :root {
            --primary-color: #3BB44A;
            --bg-gray: #f3f4f6;
            --text-main: #1a1a1a;
            --text-secondary: #666;
            --border-color: #e5e7eb;
            --white: #ffffff;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background-color: #fff;
        }

        .filter-container {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 0;
            overflow-x: auto;
            white-space: nowrap;
            -ms-overflow-style: none; /* IE and Edge */
            scrollbar-width: none; /* Firefox */
        }

        .filter-container::-webkit-scrollbar {
            display: none; /* Chrome, Safari and Opera */
        }

        .filter-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            background-color: var(--bg-gray);
            border: 1px solid transparent;
            border-radius: 100px;
            color: var(--text-main);
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
            position: relative;
            user-select: none;
        }

        .filter-pill:hover {
            background-color: #e5e7eb;
        }

        .filter-pill.active {
            background-color: #000; /* Matching the black from the image for active state */
            color: #fff;
        }

        /* If we want to strictly follow the theme green, we could use this instead:
        .filter-pill.active { background-color: var(--primary-color); color: #fff; }
        */

        .filter-pill svg {
            width: 16px;
            height: 16px;
            stroke-width: 2.5;
        }

        .chevron {
            width: 12px !important;
            height: 12px !important;
            margin-left: 2px;
            opacity: 0.7;
        }

        /* Dropdown styling */
        .dropdown-menu {
            position: absolute;
            top: calc(100% + 8px);
            left: 0;
            background: var(--white);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            min-width: 180px;
            display: none;
            z-index: 100;
            padding: 8px 0;
        }

        .dropdown-menu.show {
            display: block;
            animation: fadeIn 0.15s ease-out;
        }

        /* Specific styling for price range dropdown */
        .price-dropdown {
            padding: 16px;
            min-width: 240px;
        }

        .price-inputs {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 12px;
        }

        .price-input-group {
            flex: 1;
        }

        .price-input-group label {
            display: block;
            font-size: 11px;
            color: var(--text-secondary);
            margin-bottom: 4px;
        }

        .price-input-group input {
            width: 100%;
            padding: 6px 8px;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            font-size: 13px;
            box-sizing: border-box;
        }

        .apply-btn {
            width: 100%;
            padding: 8px;
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            font-size: 13px;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-5px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .dropdown-item {
            padding: 10px 16px;
            font-size: 14px;
            color: var(--text-main);
            display: flex;
            align-items: center;
            justify-content: space-between;
            cursor: pointer;
        }

        .dropdown-item:hover {
            background-color: var(--bg-gray);
        }

        .dropdown-item.selected {
            color: var(--primary-color);
            font-weight: 600;
        }

        .dropdown-item.selected::after {
            content: "✓";
            margin-left: 8px;
        }
    </style>
</head>
<body>

    <div class="filter-container">
        <!-- Offers Pill -->
        <button class="filter-pill" id="btn-offers">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path><line x1="7" y1="7" x2="7.01" y2="7"></line></svg>
            Offers
        </button>

        <!-- Delivery Fee Dropdown Pill -->
        <div style="position: relative;">
            <button class="filter-pill" id="btn-delivery" onclick="toggleDropdown('dropdown-delivery')">
                Delivery fee
                <svg class="chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>
            </button>
            <div id="dropdown-delivery" class="dropdown-menu">
                <div class="dropdown-item" onclick="selectOption('btn-delivery', 'Free')">Free delivery</div>
                <div class="dropdown-item" onclick="selectOption('btn-delivery', '< $2')">Less than $2</div>
                <div class="dropdown-item" onclick="selectOption('btn-delivery', '< $5')">Less than $5</div>
            </div>
        </div>

        <!-- Under 30 min Pill (Active by default matching image) -->
        <button class="filter-pill active" id="btn-time">
            Under 30 min
        </button>

        <!-- Price Range Dropdown Pill -->
        <div style="position: relative;">
            <button class="filter-pill" id="btn-price" onclick="toggleDropdown('dropdown-price')">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
                Price
                <svg class="chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>
            </button>
            <div id="dropdown-price" class="dropdown-menu price-dropdown">
                <div class="price-inputs">
                    <div class="price-input-group">
                        <label>Min ($)</label>
                        <input type="number" id="min-price" placeholder="0" min="0">
                    </div>
                    <div class="price-input-group">
                        <label>Max ($)</label>
                        <input type="number" id="max-price" placeholder="100+" min="0">
                    </div>
                </div>
                <button class="apply-btn" onclick="applyPriceFilter()">Apply Range</button>
            </div>
        </div>

        <!-- Highest Rated Pill -->
        <button class="filter-pill" id="btn-highest">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"></path><path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"></path><path d="M4 22h16"></path><path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"></path><path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"></path><circle cx="12" cy="8" r="7"></circle></svg>
            Highest rated
        </button>

        <!-- Rating Dropdown Pill -->
        <div style="position: relative;">
            <button class="filter-pill" id="btn-rating" onclick="toggleDropdown('dropdown-rating')">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                Rating
                <svg class="chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>
            </button>
            <div id="dropdown-rating" class="dropdown-menu">
                <div class="dropdown-item" onclick="selectOption('btn-rating', '4.5+')">4.5+ ★</div>
                <div class="dropdown-item" onclick="selectOption('btn-rating', '4.0+')">4.0+ ★</div>
                <div class="dropdown-item" onclick="selectOption('btn-rating', '3.5+')">3.5+ ★</div>
            </div>
        </div>

        <!-- Sort Dropdown Pill -->
        <div style="position: relative;">
            <button class="filter-pill" id="btn-sort" onclick="toggleDropdown('dropdown-sort')">
                Sort
                <svg class="chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>
            </button>
            <div id="dropdown-sort" class="dropdown-menu">
                <div class="dropdown-item" onclick="selectOption('btn-sort', 'Relevance')">Relevance</div>
                <div class="dropdown-item" onclick="selectOption('btn-sort', 'Fastest')">Fastest delivery</div>
                <div class="dropdown-item" onclick="selectOption('btn-sort', 'Price: Low')">Price: Low to High</div>
                <div class="dropdown-item" onclick="selectOption('btn-sort', 'Price: High')">Price: High to Low</div>
            </div>
        </div>
    </div>

    <script>
        function toggleDropdown(id) {
            // Close all other dropdowns
            const dropdowns = document.querySelectorAll('.dropdown-menu');
            dropdowns.forEach(dd => {
                if (dd.id !== id) dd.classList.remove('show');
            });

            // Toggle target dropdown
            const dropdown = document.getElementById(id);
            dropdown.classList.toggle('show');
            
            console.log(`[v0] Toggling dropdown: ${id}`);
        }

        /* Added logic to handle price range application and display selection */
        function applyPriceFilter() {
            const min = document.getElementById('min-price').value || 0;
            const max = document.getElementById('max-price').value || 'Any';
            const btn = document.getElementById('btn-price');
            
            btn.classList.add('active');
            
            // Close dropdown
            document.getElementById('dropdown-price').classList.remove('show');
            
            console.log(`[v0] Applied price range: $${min} - $${max}`);
        }

        function selectOption(btnId, value) {
            const btn = document.getElementById(btnId);
            
            // Extract the original text if it has an icon
            let originalText = "";
            if (btnId === 'btn-rating') originalText = "Rating";
            else if (btnId === 'btn-delivery') originalText = "Delivery fee";
            else if (btnId === 'btn-sort') originalText = "Sort";

            // Update button text to reflect selection (simplistic approach)
            // In a real app, you'd probably just highlight the button or change the label
            btn.classList.add('active');
            
            // Close the dropdown
            const dropdowns = document.querySelectorAll('.dropdown-menu');
            dropdowns.forEach(dd => dd.classList.remove('show'));
            
            console.log(`[v0] Selected ${value} for ${btnId}`);
        }

        // Toggle non-dropdown buttons
        const staticButtons = ['btn-offers', 'btn-time', 'btn-highest'];
        staticButtons.forEach(id => {
            const btn = document.getElementById(id);
            if (btn) {
                btn.addEventListener('click', () => {
                    btn.classList.toggle('active');
                    console.log(`[v0] Toggled state for: ${id}`);
                });
            }
        });

        // Close dropdowns on click outside
        window.addEventListener('click', (e) => {
            if (!e.target.closest('.filter-pill') && !e.target.closest('.dropdown-menu')) {
                const dropdowns = document.querySelectorAll('.dropdown-menu');
                dropdowns.forEach(dd => dd.classList.remove('show'));
            }
        });
    </script>
</body>
</html>
