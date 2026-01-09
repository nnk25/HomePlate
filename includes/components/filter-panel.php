<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meal Filter Sidebar</title>
    <style>
        /* Base styles matching the design system */
        :root {
            --primary-color: #3BB44A;
            --primary-hover: #2e8e3a;
            --text-color: #333;
            --light-gray: #f8f9fa;
            --border-color: #e9ecef;
            --shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        .filter-sidebar {
            width: 300px;
            background: white;
            height: 100vh;
            position: fixed;
            left: 0;
            padding: 10px 2rem;
            box-shadow: var(--shadow);
            overflow-y: auto;
            z-index: 1000;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            transition: transform 0.3s ease;
        }

        .filter-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: .4rem;
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 1rem;
        }

        .filter-header h2 {
            font-size: 1.25rem;
            margin: 0;
            color: var(--text-color);
        }

        .clear-filters {
            background: none;
            border: none;
            color: var(--primary-color);
            font-weight: 600;
            cursor: pointer;
            font-size: 0.9rem;
        }

        .clear-filters:hover {
            text-decoration: underline;
        }

        .filter-section {
            margin-bottom: 1.5rem;
        }

        .filter-section h3 {
            font-size: 1rem;
            margin-bottom: 1.25rem;
            color: #555;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* Price Range Styling */
        .price-inputs {
            display: flex;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .price-input-wrapper {
            flex: 1;
        }

        .price-input-wrapper label {
            display: block;
            font-size: 0.8rem;
            color: #888;
            margin-bottom: 0.25rem;
        }

        .price-input {
            width: 100%;
            padding: 0.5rem;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            font-size: 0.9rem;
        }

        .price-input:focus {
            outline: none;
            border-color: var(--primary-color);
        }

        /* Checkbox Styling */
        .checkbox-group {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .checkbox-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            cursor: pointer;
            font-size: 0.95rem;
            color: var(--text-color);
        }

        .checkbox-item input {
            width: 18px;
            height: 18px;
            accent-color: var(--primary-color);
            cursor: pointer;
        }

        .count {
            margin-left: auto;
            color: #999;
            font-size: 0.85rem;
        }

        /* Rating Stars */
        .rating-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 0.5rem;
            cursor: pointer;
        }

        .stars {
            color: #ffc107;
            font-size: 1.1rem;
        }

        /* Apply Button */
        .apply-filters {
            width: 100%;
            padding: 1rem;
            background: var(--primary-color);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            margin-top: 1rem;
            transition: background 0.3s ease;
        }

        .apply-filters:hover {
            background: var(--primary-hover);
        }

        /* Distance Slider */
        .distance-slider {
            width: 100%;
            height: 6px;
            background: var(--border-color);
            border-radius: 3px;
            appearance: none;
            outline: none;
            accent-color: var(--primary-color);
            margin: 1rem 0;
        }

        .distance-value {
            text-align: center;
            font-weight: 600;
            color: var(--primary-color);
        }

        /* Mobile responsive toggle (optional implementation) */
        @media (max-width: 768px) {
            .filter-sidebar {
                transform: translateX(-100%);
            }
            .filter-sidebar.active {
                transform: translateX(0);
            }
        }
    </style>
</head>
<body>
        
    <aside class="filter-sidebar" id="filterSidebar">
        <div class="filter-header">
            <h2>Filters</h2>
            <button class="clear-filters" onclick="resetFilters()">Clear All</button>
        </div>

        <!-- Price Filter -->
         <form action="" method="get">
         <div class="filter-section">
            <h3>Price Range</h3>
            <div class="price-inputs">
                <div class="price-input-wrapper">
                    <label>Min ($)</label>
                    <input type="number" name="minPrice" class="price-input" id="minPrice" placeholder="0">
                </div>
                <div class="price-input-wrapper">
                    <label>Max ($)</label>
                    <input type="number" name="maxPrice" class="price-input" id="maxPrice" placeholder="100">
                </div>
            </div>
        </div>
        <!-- Dietary Filter
        <div class="filter-section">
            <h3>Dietary Preferences</h3>
            <div class="checkbox-group">
                <label class="checkbox-item">
                    <input type="checkbox" name="diet" value="vegetarian">
                    Vegetarian
                    <span class="count">(124)</span>
                </label>
                <label class="checkbox-item">
                    <input type="checkbox" name="diet" value="vegan">
                    Vegan
                    <span class="count">(45)</span>
                </label>
                <label class="checkbox-item">
                    <input type="checkbox" name="diet" value="gluten-free">
                    Gluten-Free
                    <span class="count">(67)</span>
                </label>
                <label class="checkbox-item">
                    <input type="checkbox" name="diet" value="halal">
                    Halal
                    <span class="count">(32)</span>
                </label>
            </div>
        </div> -->

        <!-- Rating Filter -->
        <div class="filter-section">
            <h3>Customer Rating</h3>
            <div class="checkbox-group">
                <label class="checkbox-item">
                    <input type="radio" name="minRating" value="4.5">
                    <span class="stars">★★★★★</span> 4.5+
                </label>
                <label class="checkbox-item">
                    <input type="radio" name="minRating" value="4.0">
                    <span class="stars">★★★★☆</span> 4.0+
                </label>
                <label class="checkbox-item">
                    <input type="radio" name="minRating" value="3.5">
                    <span class="stars">★★★☆☆</span> 3.5+
                </label>
            </div>
        </div>

        <!-- Delivery Time -->
        <div class="filter-section">
            <h3>Delivery Time</h3>
            <div class="checkbox-group">
                <label class="checkbox-item">
                    <input type="radio" name="deliveryTime" value="15">
                    Under 15 mins
                </label>
                <label class="checkbox-item">
                    <input type="radio" name="deliveryTime" value="30">
                    Under 30 mins
                </label>
                <label class="checkbox-item">
                    <input type="radio" name="deliveryTime" value="45">
                    Under 45 mins
                </label>
            </div>
        </div>

        <!-- Distance Filter
        <div class="filter-section">
            <h3>Max Distance</h3>
            <input type="range" class="distance-slider" id="distanceRange" min="1" max="50" value="10" oninput="updateDistance(this.value)">
            <div class="distance-value"><span id="distanceVal">10</span> miles</div>
        </div> -->
        <input type="submit" class="apply-filters" onclick="applyFilters()" value="Apply Filters"></input>
        
         </form>
       
    </aside>

    <script>
        function updateDistance(val) {
            document.getElementById('distanceVal').textContent = val;
        }

        function resetFilters() {
            // Reset number inputs
            document.getElementById('minPrice').value = '';
            document.getElementById('maxPrice').value = '';
            
            // Uncheck all checkboxes
            const inputs = document.querySelectorAll('.filter-sidebar input[type="checkbox"], .filter-sidebar input[type="radio"]');
            inputs.forEach(input => input.checked = false);
            
            // Reset range slider
            const slider = document.getElementById('distanceRange');
            slider.value = 10;
            document.getElementById('distanceVal').textContent = 10;
            
            console.log("[v0] Filters reset to default");
        }

        function applyFilters() {
            const filters = {
                price: {
                    min: document.getElementById('minPrice').value,
                    max: document.getElementById('maxPrice').value
                },
                dietary: Array.from(document.querySelectorAll('input[name="diet"]:checked')).map(cb => cb.value),
                rating: Array.from(document.querySelectorAll('input[name="rating"]:checked')).map(cb => cb.value),
                deliveryTime: document.querySelector('input[name="deliveryTime"]:checked')?.value || 'any',
                distance: document.getElementById('distanceRange').value
            };

            console.log("[v0] Applying filters:", filters);
            
            // Here you would typically trigger a re-render of your meal cards
            // e.g., window.dispatchEvent(new CustomEvent('filter-applied', { detail: filters }));
            
            alert('Filters applied! (Check console for data)');
        }
    </script>
</body>
</html>
