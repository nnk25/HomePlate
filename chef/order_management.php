<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Management</title>
    <link rel="stylesheet" href="../assets/css/chef/orders/orders.css">
</head>
<body>
    <?php include '../includes/components/navbar.php' ?>
    <div class="main-container">
        <div class="sidebar">
            <?php include '../includes/components/chef_sidebar.php' ?>
        </div>
        <div class="container">
            <!-- Header -->
            <header class="header">
                <h1><b>Order Management</b></h1>
                <p class="subtitle">Manage customer meal orders</p>
            </header>

            <!-- Navigation -->


            <!-- Added tabs for filtering orders by status -->
            <div class="tabs-container">
                <button class="tab-btn active" onclick="filterOrders('all')">All Orders</button>
                <button class="tab-btn" onclick="filterOrders('pending')">Pending</button>
                <button class="tab-btn" onclick="filterOrders('preparing')">Preparing</button>
                <button class="tab-btn" onclick="filterOrders('finished')">Finished</button>
                <button class="tab-btn" onclick="filterOrders('rejected')">Rejected</button>
            </div>

            <!-- Orders List -->
            <section class="meals-section">
                <div class="meals-list" id="orders-container">
                    <?php
                    // Sample orders data - Replace with database queries
                    $orders = [
                        [
                            'id' => 1,
                            'customer' => 'John Doe',
                            'meals' => 'Grilled Salmon x2, Caesar Salad x1',
                            'image' => '../uploads/meals/grilled-salmon.jpg',
                            'quantity' => 3,
                            'subtotal' => 62.97,
                            'status' => 'pending'
                        ],
                        [
                            'id' => 2,
                            'customer' => 'Jane Smith',
                            'meals' => 'Chocolate Cake x1',
                            'image' => '../uploads/meals/triple-chocolate-cake-4.jpg',
                            'quantity' => 1,
                            'subtotal' => 8.99,
                            'status' => 'preparing'
                        ],
                        [
                            'id' => 3,
                            'customer' => 'Mike Johnson',
                            'meals' => 'Pasta Carbonara x2',
                            'image' => '../uploads/meals/Spaghetti-carbonara.jpg',
                            'quantity' => 2,
                            'subtotal' => 35.98,
                            'status' => 'finished'
                        ],
                        [
                            'id' => 4,
                            'customer' => 'Sarah Williams',
                            'meals' => 'Grilled Chicken x1',
                            'image' => '../uploads/meals/Grilled-Chicken.jpg',
                            'quantity' => 1,
                            'subtotal' => 18.99,
                            'status' => 'rejected'
                        ],
                        [
                            'id' => 5,
                            'customer' => 'Emily Brown',
                            'meals' => 'Vegetable Stir Fry x1',
                            'image' => '../uploads/meals/VegetableStirFry_9.jpg',
                            'quantity' => 1,
                            'subtotal' => 12.99,
                            'status' => 'pending'
                        ],
                        [
                            'id' => 6,
                            'customer' => 'David Lee',
                            'meals' => 'Beef Steak x1, Mashed Potatoes x1',
                            'image' => '../uploads/meals/mashed-potatoes.jpg',
                            'quantity' => 2,
                            'subtotal' => 45.98,
                            'status' => 'preparing'
                        ]
                    ];

                    if (empty($orders)) {
                        echo '<p class="no-meals">No orders yet.</p>';
                    } else {
                        foreach ($orders as $order) {
                            $statusClass = 'status-' . $order['status'];
                            $statusLabel = ucfirst($order['status']);
                            ?>
                            <div class="order-row" data-status="<?php echo $order['status']; ?>">
                                <div class="order-info">
                                    <div class="order-meals">
                                        <h3><?php echo htmlspecialchars($order['meals']); ?></h3>
                                        <p class="order-customer">Customer: <strong><?php echo htmlspecialchars($order['customer']); ?></strong></p>
                                    </div>
                                </div>

                                <div class="order-middle">
                                    <div class="order-subtotal">
                                        <span class="label">Subtotal:</span>
                                        <span class="amount">$<?php echo number_format($order['subtotal'], 2); ?></span>
                                    </div>
                                    <div class="order-status <?php echo $statusClass; ?>">
                                        <?php echo $statusLabel; ?>
                                    </div>
                                </div>

                                <div class="order-right">
                                    <img src="<?php echo htmlspecialchars($order['image']); ?>" alt="Meal" class="order-image">
                                    <span class="order-quantity">Qty: <?php echo $order['quantity']; ?></span>
                                </div>

                                <div class="order-actions">
                                    <div class="dropdown">
                                        <button class="btn-menu" onclick="toggleMenu(this)">⋮</button>
                                        <div class="dropdown-menu">
                                            <?php
                                            if ($order['status'] === 'pending') {
                                                ?>
                                                <a href="handlers/accept-order.php?id=<?php echo $order['id']; ?>" class="dropdown-item accept">Accept</a>
                                                <a href="handlers/reject-order.php?id=<?php echo $order['id']; ?>" class="dropdown-item reject">Reject</a>
                                                <?php
                                            } elseif ($order['status'] === 'preparing') {
                                                ?>
                                                <a href="handlers/finish-order.php?id=<?php echo $order['id']; ?>" class="dropdown-item finish">Finish</a>
                                                <?php
                                            } elseif ($order['status'] === 'finished') {
                                                ?>
                                                <a href="handlers/remove-order.php?id=<?php echo $order['id']; ?>" class="dropdown-item remove" onclick="return confirm('Are you sure?');">Remove</a>
                                                <?php
                                            }
                                            ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php
                        }
                    }
                    ?>
                </div>
            </section>
        </div>
    </div>

    <script>
        function toggleMenu(button) {
            const menu = button.nextElementSibling;
            // Close all other menus
            document.querySelectorAll('.dropdown-menu').forEach(m => {
                if (m !== menu) m.style.display = 'none';
            });
            // Toggle current menu
            menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
        }

        // Close menu when clicking outside
        document.addEventListener('click', function(event) {
            if (!event.target.closest('.dropdown')) {
                document.querySelectorAll('.dropdown-menu').forEach(m => {
                    m.style.display = 'none';
                });
            }
        });

        function filterOrders(status) {
            const orders = document.querySelectorAll('.order-row');
            const tabs = document.querySelectorAll('.tab-btn');

            // Update active tab
            tabs.forEach(tab => tab.classList.remove('active'));
            event.target.classList.add('active');

            // Filter orders
            orders.forEach(order => {
                if (status === 'all') {
                    order.style.display = 'flex';
                } else {
                    order.style.display = order.dataset.status === status ? 'flex' : 'none';
                }
            });
        }
    </script>
    <?php include '../includes/components/footer.php' ?>
</body>
</html>
