<?php
include("../Assets/Connection/Connection.php");
session_start();

// Get the maximum price from the database to set the slider's range
$maxPriceQry = "SELECT MAX(product_price) as max_price FROM tbl_product";
$maxPriceRes = $Con->query($maxPriceQry);
$maxPriceData = $maxPriceRes->fetch_assoc();
$maxPrice = $maxPriceData['max_price'] ?: 100000; // Default if no products
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Search</title>
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <style>
        /* Universal Settings & Body */
body {
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
    background-color: #f4f7f6;
    margin: 0;
    padding: 20px;
    color: #333;
}

* {
    box-sizing: border-box;
}

/* Main Page Layout */
.search-page-container {
    display: flex;
    flex-wrap: wrap;
    gap: 30px;
    max-width: 1400px;
    margin: 0 auto;
}

/* ===== Filter Panel (Left Side) ===== */
.product-filters {
    flex: 1;
    min-width: 250px;
    max-width: 300px;
    background-color: #ffffff;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    align-self: flex-start;
    border: 1px solid #e7e7e7;
}

.filter-header {
    font-size: 1.5em;
    margin-top: 0;
    margin-bottom: 25px;
    border-bottom: 2px solid #eee;
    padding-bottom: 15px;
    color: #1a5e9a;
}
.filter-header .fa-filter {
    margin-right: 10px;
}

.filter-group {
    margin-bottom: 25px;
}

.filter-title {
    font-size: 1.1em;
    margin-bottom: 12px;
    color: #555;
}

.filter-search-input, .filter-sort-select {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-size: 1em;
    transition: border-color 0.2s, box-shadow 0.2s;
}
.filter-search-input:focus, .filter-sort-select:focus {
    outline: none;
    border-color: #1a5e9a;
    box-shadow: 0 0 0 3px rgba(26, 94, 154, 0.15);
}

.filter-options-list {
    max-height: 200px;
    overflow-y: auto;
    border: 1px solid #e0e0e0;
    padding: 10px;
    border-radius: 8px;
}

.filter-checkbox-item {
    display: flex;
    align-items: center;
    margin-bottom: 8px;
}
.filter-checkbox-item label {
    cursor: pointer;
    flex-grow: 1;
    margin-left: 8px;
}

.filter-placeholder {
    color: #888;
    font-style: italic;
    font-size: 0.9em;
}

.filter-price-slider {
    width: 100%;
    cursor: pointer;
}

.price-slider-label {
    text-align: center;
    margin-top: 8px;
    font-weight: 500;
}
#price_range_value {
    font-weight: bold;
    color: #1a5e9a;
}

/* ===== Product Grid (Right Side) ===== */
.product-grid-container {
    flex: 3;
    min-width: 300px;
}

.product-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
    gap: 25px;
}

/* Product Card Template */
.product-card {
    background-color: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.07);
    overflow: hidden;
    display: flex;
    flex-direction: column;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    border: 1px solid #e7e7e7;
}
.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}

.product-card-link {
    text-decoration: none;
    color: inherit;
    display: flex;
    flex-direction: column;
    flex-grow: 1;
}

.product-card-image {
    width: 100%;
    height: 200px;
    overflow: hidden;
}
.product-card-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}
.product-card:hover .product-card-image img {
    transform: scale(1.05);
}

.product-card-body {
    padding: 15px;
    display: flex;
    flex-direction: column;
    flex-grow: 1;
}

.product-card-title {
    font-size: 1.1em;
    font-weight: 600;
    margin: 0 0 10px 0;
    line-height: 1.3;
}

.product-card-rating {
    color: #f90;
    font-size: 0.9em;
    margin-bottom: 10px;
}
.product-card-rating .review-count {
    color: #666;
    margin-left: 5px;
}

.product-card-price {
    font-size: 1.25em;
    font-weight: bold;
    color: #1a5e9a;
    margin-top: auto; /* Pushes price down */
    padding-top: 10px;
}

.product-card-footer {
    padding: 0 15px 15px 15px;
}

.product-card-button, .product-card-button-disabled {
    background-color: #28a745;
    color: #fff;
    border: none;
    padding: 12px 15px;
    border-radius: 8px;
    cursor: pointer;
    font-size: 1em;
    font-weight: 500;
    text-align: center;
    width: 100%;
    transition: background-color 0.2s ease;
}
.product-card-button:hover {
    background-color: #218838;
}
.product-card-button-disabled {
    background-color: #6c757d;
    cursor: not-allowed;
}
.product-card-button .fa-shopping-cart, .product-card-button-disabled .fa-ban {
    margin-right: 8px;
}

/* Utility Classes */
.loading-spinner {
    grid-column: 1 / -1;
    border: 5px solid #f3f3f3;
    border-top: 5px solid #1a5e9a;
    border-radius: 50%;
    width: 50px;
    height: 50px;
    animation: spin 1s linear infinite;
    margin: 50px auto;
}
@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
.error-message {
    grid-column: 1 / -1;
    text-align: center;
    padding: 50px;
    font-size: 1.2em;
}

    </style>
</head>
<body onload="ajaxSearch()"> <!-- Initial load of all products -->

<div class="search-page-container">
    
    <!-- ======================= FILTER PANEL (LEFT) ======================= -->
    <aside class="product-filters">
        <h2 class="filter-header"><i class="fas fa-filter"></i> Filters</h2>
        
        <div class="filter-group">
            <input type="text" name="txt_search" id="txt_search" class="filter-search-input" 
                   placeholder="Search by Product Name..." onkeyup="ajaxSearch()">
        </div>

        <div class="filter-group">
            <h3 class="filter-title">Category</h3>
            <div class="filter-options-list" id="category-filter-list">
                <?php
                $catQry = "SELECT * FROM tbl_category ORDER BY category_name";
                $catRes = $Con->query($catQry);
                while ($catData = $catRes->fetch_assoc()) {
                    echo "<div class='filter-checkbox-item'>";
                    echo "<input type='checkbox' class='filter-checkbox' onchange='getSubcategories(); ajaxSearch();' name='category[]' id='cat_" . $catData['category_id'] . "' value='" . $catData['category_id'] . "'>";
                    echo "<label for='cat_" . $catData['category_id'] . "'>" . htmlspecialchars($catData['category_name']) . "</label>";
                    echo "</div>";
                }
                ?>
            </div>
        </div>

        <div class="filter-group">
            <h3 class="filter-title">Subcategory</h3>
            <div class="filter-options-list" id="subcategory-filter-list">
                <p class="filter-placeholder">Select a category first</p>
            </div>
        </div>

        <div class="filter-group">
            <h3 class="filter-title">Price Range</h3>
            <input type="range" name="price_range" id="price_range" class="filter-price-slider" 
                   min="0" max="<?php echo $maxPrice; ?>" step="500" value="<?php echo $maxPrice; ?>"
                   oninput="updatePriceValue(this.value)" onchange="ajaxSearch()">
            <div class="price-slider-label">
                Up to: <span id="price_range_value"><?php echo number_format($maxPrice); ?></span> ₹
            </div>
        </div>

        <div class="filter-group">
            <h3 class="filter-title">Sort By</h3>
            <select name="sel_sort" id="sel_sort" class="filter-sort-select" onchange="ajaxSearch()">
                <option value="az">Name (A-Z)</option>
                <option value="za">Name (Z-A)</option>
                <option value="price_asc">Price (Low to High)</option>
                <option value="price_desc">Price (High to Low)</option>
                <option value="most_sold">Most Popular</option>
            </select>
        </div>
    </aside>

    <!-- ======================= PRODUCT GRID (RIGHT) ======================= -->
    <main class="product-grid-container">
        <div id="product-list" class="product-grid">
            <!-- Product cards are loaded here by AJAX -->
        </div>
    </main>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    function addToCart(pid) {
        $.ajax({
            url: "../Assets/AjaxPages/AjaxAddCart.php?pid=" + pid,
            success: function(response) {
                alert(response); // Or use a more modern notification
            }
        });
    }

    function updatePriceValue(value) {
        document.getElementById('price_range_value').innerText = Number(value).toLocaleString();
    }

    function getSubcategories() {
        var selectedCategories = [];
        $('.filter-checkbox:checked').each(function() {
            selectedCategories.push($(this).val());
        });

        $.ajax({
            url: "../Assets/AjaxPages/AjaxSubcategoryN.php",
            method: "GET",
            data: { category_ids: selectedCategories },
            success: function(html) {
                $("#subcategory-filter-list").html(html || '<p class="filter-placeholder">No subcategories found.</p>');
            }
        });
    }

    function ajaxSearch() {
        var search = $("#txt_search").val();
        var price = $("#price_range").val();
        var sort = $("#sel_sort").val();

        var categories = [];
        $('#category-filter-list .filter-checkbox:checked').each(function() {
            categories.push($(this).val());
        });

        var subcategories = [];
        $('#subcategory-filter-list .filter-checkbox:checked').each(function() {
            subcategories.push($(this).val());
        });

        // Show a loading spinner while fetching data
        $("#product-list").html('<div class="loading-spinner"></div>');

        $.ajax({
            url: "../Assets/AjaxPages/AjaxSearchProductN.php",
            method: "GET",
            data: {
                search: search,
                categories: categories,
                subcategories: subcategories,
                price: price,
                sort: sort
            },
            success: function(response) {
                $("#product-list").html(response);
            }
        });
    }
</script>

</body>
</html>
