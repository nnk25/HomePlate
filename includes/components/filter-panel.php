<!DOCTYPE html>
<html lang="en">
<?php require_once __DIR__ . '/../../config.php'; ?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meal Filter Sidebar</title>
    <link rel="stylesheet" href="<?= asset_url('css/customer/filter-panel.css') ?>" />

</head>

<body>

    <div class="collapse-filter-panel-btn" onclick="showFilterPanel(this)">
        &lt;
    </div>

    <aside class="filter-sidebar" id="filterSidebar">

        <div class="filter-header">
            <h2>Filters</h2>
            <button class="clear-filters" onclick="resetFilters()">Clear All</button>
        </div>

        <!-- Price Filter -->
        <form action="" method="get" id="filterForm">

            <div class="filter-section">
                <h3>Sort By</h3>
                <div class="checkbox-group">
                    <label class="checkbox-item">
                        <input type="radio" name="sortBy" value="price_asc">
                        Price: Low to High
                    </label>
                    <label class="checkbox-item">
                        <input type="radio" name="sortBy" value="price_desc">
                        Price: High to Low
                    </label>
                    <label class="checkbox-item">
                        <input type="radio" name="sortBy" value="popularity">
                        By Popularity
                    </label>
                    <label class="checkbox-item">
                        <input type="radio" name="sortBy" value="newest">
                        By Newest
                    </label>
                </div>
            </div>

            <div class="filter-section">
                <h3>Price Range</h3>
                <div class="price-inputs">
                    <div class="price-input-wrapper">
                        <label>Min (Rs)</label>
                        <input type="number" name="minPrice" class="price-input" id="minPrice" placeholder="0"
                            value="<?= isset($_GET["minPrice"]) ? htmlspecialchars($_GET["minPrice"]) : "" ?>">
                    </div>
                    <div class="price-input-wrapper">
                        <label>Max (Rs)</label>
                        <input type="number" name="maxPrice" class="price-input" id="maxPrice" placeholder="100" value="<?= isset($_GET["maxPrice"]) ? htmlspecialchars($_GET["maxPrice"]) : "" ?>">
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
                        <input type="radio" name="" value="30">
                        Under 30 mins
                    </label>
                    <label class="checkbox-item">
                        <input type="radio" name="" value="45">
                        Under 45 mins
                    </label>
                    <label class="checkbox-item">
                        <input type="radio" name="" value="60">
                        Under 1 hr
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
    function showFilterPanel(node) {
        const sidebar = document.querySelector('.filter-sidebar');
        const collapseBtn = document.querySelector('.collapse-filter-panel-btn');
        if (sidebar.style.left !== "0px") {
            sidebar.style.left = "0px";
            // collapseBtn.style.display = "block";
            collapseBtn.style.left = "310px";
        } else {
            document.querySelector('.filter-sidebar').style.left = "-400px";
            // collapseBtn.style.display = "none";
            collapseBtn.style.left = "-100px";
        }
    }

    function updateDistance(val) {
        document.getElementById('distanceVal').textContent = val;
    }

    function resetFilters() {
        document.getElementById("filterForm").reset();
        document.getElementById('minPrice').value = '';
        document.getElementById('maxPrice').value = '';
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