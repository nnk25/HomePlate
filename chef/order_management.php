<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Management</title>
    <link rel="stylesheet" href="../assets/css/chef/orders/order_management2.css">
</head>
<body>
    <?php include '../includes/components/navbar.php' ?>
    <div class="main-container">
        <div class="side-bar">
            <?php include '../includes/components/chef_sidebar.php' ?>
        </div>
        <div class="container">
            <div class="page-title">
                <span class="page-title">Order Mangement</span>
            </div>
            <div class="page-description">
                <span class="page-description">Manage all customer orders in one place. View order details,
                     track preparation and delivery status, and update orders easily to ensure timely and accurate homemade food delivery.
                </span>
            </div>
    
            <!-- Status tabs -->
    
            <div class="tab-box">
                <button class="tab-button active">Pending</button>
                <button class="tab-button">Preparing</button>
                <button class="tab-button">Finished</button>
                <button class="tab-button">Delivered</button>
            </div>
    
            <div class="content-box">
                <div class="content active">
                    <div class="order">
                        <div class="order-request">
                            <div class="profile-image">
                                <img src="../uploads/meal_images/profile-image.jpg" alt="Profile Image" class="profile-image">
                            </div>
                            <div class="customer-name-order">
                                <div class="customer-name">Shen Van</div>
                                <div class="order-details">
                                    Grilled Chicken x2, Chicken Buriyani x 1
                                </div>
                            </div>
                        </div>
                        <div class="order-item-quantity">Qty: 2</div>
                        <div class="order-total">Rs. 800.00</div>
                    </div>
                    <div class="order">
                        <div class="order-request">
                            <div class="profile-image">
                                <img src="" alt="Profile Image" class="profile-image">
                            </div>
                            <div class="customer-name-order">
                                <div class="customer-name">Shen Van</div>
                                <div class="order-details">
                                    Grilled Chicken x2, Chicken Buriyani x 1
                                </div>
                            </div>
                        </div>
                        <div class="order-item-quantity">Qty: 2</div>
                        <div class="order-total">Rs. 800.00</div>
                    </div>
                    <div class="order">
                        <div class="order-request">
                            <div class="profile-image">
                                <img src="" alt="Profile Image" class="profile-image">
                            </div>
                            <div class="customer-name-order">
                                <div class="customer-name">Shen Van</div>
                                <div class="order-details">
                                    Grilled Chicken x2, Chicken Buriyani x 1
                                </div>
                            </div>
                        </div>
                        <div class="order-item-quantity">Qty: 2</div>
                        <div class="order-total">Rs. 800.00</div>
                    </div>
                    <div class="order">
                        <div class="order-request">
                            <div class="profile-image">
                                <img src="" alt="Profile Image" class="profile-image">
                            </div>
                            <div class="customer-name-order">
                                <div class="customer-name">Shen Van</div>
                                <div class="order-details">
                                    Grilled Chicken x2, Chicken Buriyani x 1
                                </div>
                            </div>
                        </div>
                        <div class="order-item-quantity">Qty: 2</div>
                        <div class="order-total">Rs. 800.00</div>
                    </div>
                </div>

                <!--Preparing-->
                <div class="content">
                    <div class="order">
                        <div class="order-request">
                            <div class="profile-image">
                                <img src="../uploads/meal_images/profile-image.jpg" alt="Profile Image" class="profile-image">
                            </div>
                            <div class="customer-name-order">
                                <div class="customer-name">Shen Van</div>
                                <div class="order-details">
                                    Grilled Chicken x2, Chicken Buriyani x 1
                                </div>
                            </div>
                        </div>
                        <div class="order-item-quantity">Qty: 2</div>
                        <div class="order-total">Rs. 800.00</div>
                    </div>
                </div>

                <!--Finished-->
                <div class="content"></div>

                <!--Delivered-->
                <div class="content"></div>

            </div>
        </div>        
    </div>
</body>
</html>

<script>
    const tabs = document.querySelectorAll('.tab-button');
    const all_content = document.querySelectorAll('.content');

    tabs.forEach((tab, index) => {
        tab.addEventListener('click', () => {
            tabs.forEach(tab=>{tab.classList.remove('active')});
            tab.classList.add('active');

            all_content.forEach(content=>{content.classList.remove('active')});
            all_content[index].classList.add('active');
        })
        
    })


</script>