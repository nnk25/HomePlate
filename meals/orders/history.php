<?php
require_once '../../includes/Auth.php';
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Past Orders - HomePlate</title>
    <link rel="stylesheet" href="../../assets/css/customer/order-history.css">
    <link rel="stylesheet" href="../../assets/css/vars.css">
</head>

<body>
    <?php include('../../includes/components/searchnav.php'); ?>
    <div class="container">
        
        <div class="header">
            <h1>Past Orders</h1>
            <p class="subtitle">View and reorder from your previous meals</p>
        </div>

        <div class="controls">
            <div class="search-box">
                <input type="text" id="searchInput" placeholder="Search orders by chef name or meal...">
            </div>
            <div class="filters">
                <select id="sortFilter">
                    <option value="recent">Most Recent</option>
                    <option value="oldest">Oldest First</option>
                    <option value="price-high">Price: High to Low</option>
                    <option value="price-low">Price: Low to High</option>
                </select>
            </div>
        </div>

        <div class="orders-container" id="ordersContainer">
            <?php
require_once '../../includes/Database.php';
require_once '../../includes/Order.php';
require_once '../../includes/Meal.php';

// Initialize classes
$db = new Database();
$orderObj = new Order();
$mealObj = new Meal();

// Fetch customer_id from session
$customerId = $_SESSION['user_id'];

// Fetch orders for the customer
$orders = $db->runQuery(
    "SELECT o.id, o.order_number, o.created_at AS order_date 
     FROM orders o 
     WHERE o.customer_id = ? 
     ORDER BY o.created_at DESC",
    [$customerId]
);

if ($orders['success'] && count($orders['data']) > 0) {
    foreach ($orders['data'] as $order) {
        $orderId = $order['id'];
        $orderDate = $order['order_date'];

        // Fetch order items for the current order
        $orderItems = $orderObj->getOrderItemsByOrderId($orderId);
        if ($orderItems['success'] && count($orderItems['data']) > 0) {
            $items = [];
            $totalPrice = 0;
            $chefName = '';
            $mealName = '';
            $mealImage = '';

            foreach ($orderItems['data'] as $item) {
                $mealDetails = $mealObj->getMealById($item['meal_id']);
                if ($mealDetails['success'] && count($mealDetails['data']) > 0) {
                    $meal = $mealDetails['data'][0];
                    $items[] = [
                        'name' => $meal['name'],
                        'quantity' => $item['quantity'],
                        'subtotal' => $item['subtotal']
                    ];
                    $totalPrice += $item['subtotal'];
                    $chefName = $meal['cook_id']; // Assuming `chef_name` is part of the meal details
                    $mealName = $meal['name'];
                    $mealImage = "../../uploads/meal_images/default-meal.png"; // Assuming `image` is part of the meal details
                }
            }

            // Display the order in the specified table format
            echo '
            <div class="order-card" onclick="openOrderModal(' . $orderId . ')">
                <img src="' . htmlspecialchars($mealImage) . '" alt="' . htmlspecialchars("img") . '" class="order-image">
                <div class="order-info">
                    <div class="order-header">
                        <div>
                            <div class="order-title">' . htmlspecialchars($order['order_number']) . '</div>
                        </div>
                        <div class="order-date">' . date("M d, Y", strtotime($orderDate)) . '</div>
                    </div>
                    <div class="order-items">';
            
            // List each order item
            foreach ($items as $item) {
                echo '<div class="order-item">
                        <span class="item-name">' . htmlspecialchars($item['name']) . '</span>
                        <span class="item-quantity">x' . htmlspecialchars($item['quantity']) . '</span>
                        <span class="item-subtotal">Rs. ' . number_format($item['subtotal'], 2) . '</span>
                      </div>';
            }

            echo '</div>
                    <div class="order-footer">
                        <div class="order-price">$' . number_format($totalPrice, 2) . '</div>
                        <div class="order-actions">
                            <button class="btn-small btn-view" onclick="event.stopPropagation(); openOrderModal(' . $orderId . ')">View Details</button>
                            <a href="checkout.php?orderId='.$orderId.'">
                            <button class="btn-small btn-reorder">Reorder</button>
                            </a>
                        </div>
                    </div>
                </div>
            </div>';
        }
    }
} else {
    echo '<p>No orders found.</p>';
}
?>
        </div>


    </div>

    <div class="empty-state" id="emptyState" style="display: none;">
        <div class="empty-icon">📦</div>
        <h2>No Orders Yet</h2>
        <p>You haven't placed any orders yet. Start exploring delicious meals!</p>
        <button class="btn-primary" onclick="window.location.href='browse-meals.html'">Browse Meals</button>
    </div>
    </div>

    <!-- Order Details Modal -->
    <div class="modal" id="orderModal">
        <div class="modal-content">
            <button class="modal-close" onclick="closeOrderModal()">&times;</button>
            <div class="modal-header">
                <h2>Order Details</h2>
            </div>
            <div class="modal-body" id="modalBody">
                <!-- Order details will be populated here -->
            </div>
            <div class="modal-footer">
                <button class="btn-secondary" onclick="closeOrderModal()">Close</button>
                <button class="btn-primary" onclick="reorderItems()">Reorder</button>
            </div>
        </div>
    </div>

    <script>
    // Sample past orders data
    const pastOrders = [{
            id: 1,
            chefName: "Chef Maria",
            mealName: "Chicken Tikka Masala",
            items: ["Chicken Tikka Masala", "Basmati Rice", "Garlic Naan"],
            image: "/chicken-tikka-masala.jpg",
            price: 24.99,
            date: "2024-10-15",
            deliveryAddress: "123 Main St, Apt 4B, New York, NY 10001",
            paymentMethod: "Credit Card ending in 4242",
            quantity: 1,
            rating: 4.5,
        },
        {
            id: 2,
            chefName: "Chef Marco",
            mealName: "Margherita Pizza",
            items: ["Margherita Pizza", "Caesar Salad"],
            image: "/margherita-pizza.png",
            price: 18.99,
            date: "2024-10-10",
            deliveryAddress: "456 Oak Ave, New York, NY 10002",
            paymentMethod: "Apple Pay",
            quantity: 1,
            rating: 5,
        },
        {
            id: 3,
            chefName: "Chef Priya",
            mealName: "Butter Chicken",
            items: ["Butter Chicken", "Jasmine Rice", "Naan Bread"],
            image: "/butter-chicken.jpg",
            price: 22.99,
            date: "2024-10-05",
            deliveryAddress: "789 Pine Rd, New York, NY 10003",
            paymentMethod: "Credit Card ending in 5555",
            quantity: 2,
            rating: 4,
        },
        {
            id: 4,
            chefName: "Chef James",
            mealName: "Grilled Salmon",
            items: ["Grilled Salmon", "Roasted Vegetables", "Quinoa"],
            image: "/grilled-salmon.jpg",
            price: 28.99,
            date: "2024-09-28",
            deliveryAddress: "321 Elm St, New York, NY 10004",
            paymentMethod: "Google Pay",
            quantity: 1,
            rating: 4.5,
        },
    ]

    let filteredOrders = [...pastOrders]
    let selectedOrder = null

    // Initialize page
    document.addEventListener("DOMContentLoaded", () => {
        renderOrders()
        setupEventListeners()
    })

    function setupEventListeners() {
        document.getElementById("searchInput").addEventListener("input", filterOrders)
        document.getElementById("sortFilter").addEventListener("change", sortOrders)
    }

    function renderOrders() {
        const container = document.getElementById("ordersContainer")
        const emptyState = document.getElementById("emptyState")

        if (filteredOrders.length === 0) {
            container.style.display = "none"
            emptyState.style.display = "block"
            return
        }

        container.style.display = "grid"
        emptyState.style.display = "none"

        // container.innerHTML = filteredOrders
        //   .map(
        //     (order) => `
        // <div class="order-card" onclick="openOrderModal(${order.id})">
        //     <img src="${order.image}" alt="${order.mealName}" class="order-image">
        //     <div class="order-info">
        //         <div class="order-header">
        //             <div>
        //                 <div class="order-title">${order.mealName}</div>
        //                 <div class="order-chef">by ${order.chefName}</div>
        //             </div>
        //             <div class="order-date">${formatDate(order.date)}</div>
        //         </div>
        //         <div class="order-items">${order.items.join(", ")}</div>
        //         <div class="order-footer">
        //             <div class="order-price">$${order.price.toFixed(2)}</div>
        //             <div class="order-actions">
        //                 <button class="btn-small btn-view" onclick="event.stopPropagation(); openOrderModal(${order.id})">View Details</button>
        //                 <button class="btn-small btn-reorder" onclick="event.stopPropagation(); reorderOrder(${order.id})">Reorder</button>
        //             </div>
        //         </div>
        //     </div>
        // </div>
        //   `,
        //   )
        //   .join("")
    }

    function filterOrders() {
        const searchTerm = document.getElementById("searchInput").value.toLowerCase()
        filteredOrders = pastOrders.filter(
            (order) =>
            order.chefName.toLowerCase().includes(searchTerm) ||
            order.mealName.toLowerCase().includes(searchTerm) ||
            order.items.some((item) => item.toLowerCase().includes(searchTerm)),
        )
        renderOrders()
    }

    function sortOrders() {
        const sortValue = document.getElementById("sortFilter").value

        switch (sortValue) {
            case "recent":
                filteredOrders.sort((a, b) => new Date(b.date) - new Date(a.date))
                break
            case "oldest":
                filteredOrders.sort((a, b) => new Date(a.date) - new Date(b.date))
                break
            case "price-high":
                filteredOrders.sort((a, b) => b.price - a.price)
                break
            case "price-low":
                filteredOrders.sort((a, b) => a.price - b.price)
                break
        }
        renderOrders()
    }

    function openOrderModal(orderId) {
        selectedOrder = pastOrders.find((order) => order.id === orderId)
        const modalBody = document.getElementById("modalBody")

        modalBody.innerHTML = `
        <div class="detail-section">
            <h3>Order Information</h3>
            <div class="detail-item">
                <span class="detail-item-label">Order Date:</span>
                <span>${formatDate(selectedOrder.date)}</span>
            </div>
            <div class="detail-item">
                <span class="detail-item-label">Chef:</span>
                <span>${selectedOrder.chefName}</span>
            </div>
            <div class="detail-item">
                <span class="detail-item-label">Rating:</span>
                <span>⭐ ${selectedOrder.rating}/5</span>
            </div>
        </div>

        <div class="detail-section">
            <h3>Items Ordered</h3>
            ${selectedOrder.items
              .map(
                (item) => `
                <div class="detail-item">
                    <span>${item}</span>
                </div>
            `,
              )
              .join("")}
        </div>

        <div class="detail-section">
            <h3>Delivery Details</h3>
            <div class="detail-item">
                <span class="detail-item-label">Address:</span>
                <span>${selectedOrder.deliveryAddress}</span>
            </div>
        </div>

        <div class="detail-section">
            <h3>Payment</h3>
            <div class="detail-item">
                <span class="detail-item-label">Method:</span>
                <span>${selectedOrder.paymentMethod}</span>
            </div>
            <div class="detail-item">
                <span class="detail-item-label">Total:</span>
                <span style="font-weight: 600; color: #3bb44a;">$${selectedOrder.price.toFixed(2)}</span>
            </div>
        </div>
    `

        document.getElementById("orderModal").classList.add("active")
    }

    function closeOrderModal() {
        document.getElementById("orderModal").classList.remove("active")
        selectedOrder = null
    }

    function reorderItems() {
        if (selectedOrder) {
            alert(`Reordering ${selectedOrder.mealName} from ${selectedOrder.chefName}. Redirecting to checkout...`)
            closeOrderModal()
            // In a real app, this would add items to cart and redirect to checkout
        }
    }

    function reorderOrder(orderId) {
        const order = pastOrders.find((o) => o.id === orderId)
        alert(`Reordering ${order.mealName} from ${order.chefName}. Redirecting to checkout...`)
        // In a real app, this would add items to cart and redirect to checkout
    }

    function formatDate(dateString) {
        const options = {
            year: "numeric",
            month: "short",
            day: "numeric"
        }
        return new Date(dateString).toLocaleDateString("en-US", options)
    }

    // Close modal when clicking outside
    document.addEventListener("click", (e) => {
        const modal = document.getElementById("orderModal")
        if (e.target === modal) {
            closeOrderModal()
        }
    })
    </script>
</body>

</html>