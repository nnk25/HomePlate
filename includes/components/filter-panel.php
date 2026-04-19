<?php require_once __DIR__ . '/../../config.php'; ?>
<div class="collapse-filter-panel-btn" onclick="showFilterPanel(this)">
    &lt;
</div>

<aside class="filter-sidebar" id="filterSidebar">

    <div class="filter-header">
        <h2>Filters</h2>
        <button class="clear-filters" onclick="resetFilters()">Clear All</button>
    </div>

    <!-- Price Filter -->
    <form action="" method="get" id="filterForm" onsubmit="applyFilters(event)">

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
                    <input type="number" name="maxPrice" class="price-input" id="maxPrice" placeholder="100"
                        value="<?= isset($_GET["maxPrice"]) ? htmlspecialchars($_GET["maxPrice"]) : "" ?>">
                </div>
            </div>
        </div>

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

        
        <input type="submit" class="apply-filters" value="Apply Filters"></input>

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

function applyFilters(e) {
    if (e && e.preventDefault) e.preventDefault();

    const form = document.getElementById('filterForm');
    const params = new URLSearchParams(window.location.search);

    // Iterate form elements and update query params, preserving unrelated params
    const elements = Array.from(form.elements).filter(el => el.name);
    elements.forEach(el => {
        const name = el.name;
        if (!name) return;

        if (el.type === 'checkbox') {
            const checked = Array.from(form.querySelectorAll(`input[name="${name}"]:checked`)).map(i => i.value);
            params.delete(name);
            checked.forEach(v => params.append(name, v));
            if (checked.length === 0) params.delete(name);
        } else if (el.type === 'radio') {
            const checked = form.querySelector(`input[name="${name}"]:checked`);
            if (checked) params.set(name, checked.value);
            else params.delete(name);
        } else {
            // inputs like number, text, select
            if (el.value !== null && el.value !== '') params.set(name, el.value);
            else params.delete(name);
        }
    });

    const newQuery = params.toString();
    const newUrl = window.location.pathname + (newQuery ? ('?' + newQuery) : '');
    window.location.href = newUrl;
}

// Populate form fields from existing URL search params on load
function populateFiltersFromURL() {
    const params = new URLSearchParams(window.location.search);
    for (const key of params.keys()) {
        const values = params.getAll(key);
        const els = Array.from(document.querySelectorAll(`[name="${key}"]`));
        if (!els || els.length === 0) continue;

        els.forEach(el => {
            if (el.type === 'checkbox' || el.type === 'radio') {
                el.checked = values.includes(el.value);
            } else {
                el.value = values[0] || '';
            }
        });
    }
}

document.addEventListener('DOMContentLoaded', populateFiltersFromURL);
</script>