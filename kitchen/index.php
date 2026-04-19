<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chefs - HomePlate</title>
    <link rel="stylesheet" href="../assets/css/browse-meals.css">
    <link rel="stylesheet" href="../assets/css/customer/chef-list.css">
</head>

<body>
    <?php include '../includes/components/searchnav.php'; ?>
        <div class="meal-card-body">
        <div class="meals-feed">
            <div class="feed">
                <div class="profiles-title">
                    <?php
                        require_once '../includes/Auth.php';
                        require_once '../includes/Users/Chef.php';
                        $chefObj = new Chef();
                        // gather filters from GET
                        $searchQuery = isset($_GET['search']) ? trim((string)$_GET['search']) : '';
                        $sortBy = $_GET['sortBy'] ?? '';
                        $minRating = isset($_GET['minRating']) ? floatval($_GET['minRating']) : 0.0;
                        $minOrders = isset($_GET['minOrders']) ? intval($_GET['minOrders']) : 0;
                        $filters = [];
                        if ($searchQuery !== '') $filters['q'] = $searchQuery;
                        if ($sortBy !== '') $filters['sort_by'] = $sortBy;
                        $chefRes = $chefObj->getAllChefsFiltered($filters);
                        $chefsList = [];
                        if (!empty($chefRes['success']) && !empty($chefRes['data'])) {
                            $chefsList = $chefRes['data'];
                            if ($minRating > 0.0 || $minOrders > 0) {
                                $chefsList = array_values(array_filter($chefsList, function($c) use ($minRating, $minOrders) {
                                    $r = isset($c['rating_average']) ? floatval($c['rating_average']) : 0.0;
                                    $o = isset($c['total_orders']) ? intval($c['total_orders']) : 0;
                                    return $r >= $minRating && $o >= $minOrders;
                                }));
                            }
                        }
                    ?>
                    <form method="get" class="chef-search-filter" action="">
                        <div class="search-box">
                            <input type="text" name="search" placeholder="Search chefs by name or address" value="<?php echo htmlspecialchars($searchQuery); ?>">
                            <select name="sortBy">
                                <option value="">Sort</option>
                                <option value="rating_desc" <?php if($sortBy==='rating_desc') echo 'selected'; ?>>Rating ↓</option>
                                <option value="rating_asc" <?php if($sortBy==='rating_asc') echo 'selected'; ?>>Rating ↑</option>
                                <option value="newest" <?php if($sortBy==='newest') echo 'selected'; ?>>Newest</option>
                                <option value="oldest" <?php if($sortBy==='oldest') echo 'selected'; ?>>Oldest</option>
                                <option value="total_orders_desc" <?php if($sortBy==='total_orders_desc') echo 'selected'; ?>>Most orders</option>
                            </select>
                            <input type="number" step="0.1" min="0" name="minRating" placeholder="Min rating" value="<?php echo ($minRating>0)?htmlspecialchars($minRating):''; ?>">
                            <input type="number" min="0" name="minOrders" placeholder="Min orders" value="<?php echo ($minOrders>0)?htmlspecialchars($minOrders):''; ?>">
                        </div>
                        <div class="actions">
                            <button type="submit" class="btn-action-small">Apply</button>
                            <a href="index.php" class="btn-action-small">Reset</a>
                        </div>
                    </form>
                    <?php
                        if ($searchQuery !== '') {
                            echo '<h4 class="feed-title-title">Chefs results for "'.htmlspecialchars($searchQuery).'"</h4>';
                        } else {
                            echo '<h4 class="feed-title-title">Our Top Chefs</h4>';
                        }
                    ?>
                </div>
                <?php
                        if(!empty($chefsList)) {
                            echo '<div class="profiles-feed"><div class="chefs-profiles-profiles">';
                            foreach($chefsList as $chef) {
                                $chef["profile_image"] = $chef["profile_image"] ?? "default_kitchen_pic.jpg";
                                $rating_display = isset($chef["rating_average"]) ? $chef["rating_average"] : '0';
                                $orders_display = isset($chef["total_orders"]) ? $chef["total_orders"] : '0';
                                ?>
                                <div class="chef-profile">
                                    <div class="chef-profile-image"><img src="../uploads/chef/profiles_images/<?php echo htmlspecialchars($chef['profile_image']); ?>" alt="Chef profile image"></div>
                                    <div style="flex:1">
                                        <div style="display:flex;align-items:center;justify-content:space-between">
                                            <div class="chef-profile-name"><h5 class="chef-profile-name-name"><?php echo htmlspecialchars($chef["business_name"]); ?></h5></div>
                                            <div class="chef-profile-rating">Rating: <?php echo htmlspecialchars($rating_display); ?> (<?php echo htmlspecialchars($chef['ratings_count'] ?? 0); ?>)</div>
                                        </div>
                                        <div style="color:#666;font-size:0.9rem;margin-top:6px">Location: <?php echo htmlspecialchars($chef['kitchen_address'] ?? $chef['city'] ?? ''); ?></div>
                                        <div style="margin-top:8px;display:flex;gap:8px;align-items:center">
                                            <a href="profile.php?chef_id=<?php echo htmlspecialchars($chef["user_id"]); ?>">
                                                <button type="button" class="check-chef-profile-check btn-action-small"><p>See Profile</p></button></a>
                                            <div style="color:#666;font-size:0.85rem">Orders: <?php echo htmlspecialchars($orders_display); ?></div>
                                        </div>
                                    </div>
                                </div>
                                <?php
                            }
                            echo '</div></div>';
                        } else {
                            echo "<p style='text-align: center;'> No results.</p>";
                        }
                    ?>
            </div>
        </div>
    </div>
    <?php include '../includes/components/footer.php'; ?>

</body>

</html>