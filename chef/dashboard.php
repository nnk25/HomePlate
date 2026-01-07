<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/chef/new_dashboard.css">
    <title>Dashboard</title>
</head>
<body>
    <?php include '../includes/components/navbar.php'; ?>
    <?php include '../includes/components/chef_sidebar.php'; ?>
    <div class="main-container">
        <div class="container">
            <div class="overview">
                <div class="overview-item">
                    Orders
                    <div  class="overview-item-value">132</div>
                </div>    
                <div class="overview-item">
                    Meals
                    <div  class="overview-item-value">132</div>
                </div>    
                <div class="overview-item">
                    Earnings
                    <div  class="overview-item-value">132</div>
                </div>    
            </div>

            <div class="ad">
                <span class="ad-title"></span>
            </div>
            <div class="ad">
                <span class="ad-title"></span>
            </div>
            
            
        </div>
    </div>
    <div id="footer">
        
        <?php include '../includes/components/footer.php' ?>
    </div>
    
</body>
</html>