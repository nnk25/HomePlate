<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chefs - HomePlate</title>
    <link rel="stylesheet" href="../assets/css/browse-meals.css">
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
                        $chefs = $chefObj->getAllChefs();
                            if(!empty($_GET["search"])) {
                                echo '<h4 class="feed-title-title">Chefs results for "'.htmlspecialchars($_GET["search"] ?: "").'"</h4>';
                            
                                if(empty($chefs)) {
                                    echo "<p style='text-align: center;'> No results.</p>";
                                }
                                $chefs = $chefs ?: [];
                            } else {
                                echo '<h4 class="feed-title-title">Our Top Chefs</h4>';
                                $chefs = $chefObj->getChefs();
                                if(!$chefs["rowCount"]) {
                                    echo "<p>No chefs.</p>"; 
                                }
                                $chefs = $chefs["data"];
                            }
                        ?>
                </div>
                <?php
                        if(!empty($chefs)) {
                            echo '
                             <div class="profiles-feed">
                        <div class="chefs-profiles-profiles">';
    
                                foreach($chefs as $chef) {
                                    $chef["profile_image"] = $chef["profile_image"] ?? "default_kitchen_pic.jpg";
                                    echo '
                                    <div class="chef-profile">
                                        <div class="chef-profile-image"><img src="../uploads/kitchen_profile/'.$chef['profile_image'].'" alt="Chef profile image"></div>
                                        <div class="chef-profile-name"><h5 class="chef-profile-name-name">'.$chef["business_name"].'</h5></div>
                                        <div class="chef-profile-rating"><img src="../assets/img/Customer/index page/rating-star.png" alt="Star"><h6 class="chef-profile-rating-rating">'.$chef["rating_average"].' ('.$chef["ratings_count"].')</h6></div>
                                        <div class="check-chef-profile">
                                        <a href="profile.php?chef_id='.$chef["user_id"].'">
                                        <button type="button" class="check-chef-profile-check"><p>See Profile</p></button></a></div>
                                    </div>
                                    ';
                                }
                        }
                    ?>
            </div>
        </div>
    </div>
    <?php include '../includes/components/footer.php'; ?>

</body>

</html>