<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delivery Agent Dashboard - FreshBites</title>
    <link rel="stylesheet" href="../driver/dashboard/driver-dashboard.css">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo">🍽️ FreshBites</div>
                <div class="header-actions">
                    <div class="status-toggle">
                        <span>Online Status</span>
                        <div class="toggle-switch active" onclick="toggleOnlineStatus(this)"></div>
                    </div>
                    <div class="notification-bell" onclick="openNotifications()">
                        🔔
                        <div class="notification-badge">3</div>
                    </div>
                    <div class="profile-menu" onclick="openProfileMenu()">
                        <div class="profile-avatar">JD</div>
                        <span>John Doe</span>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="container">
        <!-- Dashboard Stats -->
        <div class="dashboard-grid">
            <div class="stat-card">
                <div class="stat-icon earnings">💰</div>
                <div class="stat-content">
                    <h3>Today's Earnings</h3>
                    <div class="stat-value">$156.50</div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon deliveries">📦</div>
                <div class="stat-content">
                    <h3>Deliveries Today</h3>
                    <div class="stat-value">12</div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon rating">⭐</div>
                <div class="stat-content">
                    <h3>Your Rating</h3>
                    <div class="stat-value">4.8</div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Left Column -->
            <div>
                <!-- Active Delivery -->
                <div class="section">
                    <div class="section-header">
                        <div class="section-title">🚗 Current Delivery</div>
                    </div>
                    
                    <div class="active-delivery">
                        <div class="delivery-status">Delivery in Progress</div>
                        <div class="delivery-customer">Sarah Johnson</div>
                        <div class="delivery-address">📍 123 Oak Street, Downtown</div>
                        <div class="delivery-actions">
                            <button class="btn btn-primary" onclick="openDeliveryDetails()">View Details</button>
                            <button class="btn btn-secondary" onclick="openContactCustomer()">📞 Contact</button>
                            <button class="btn btn-danger" onclick="openCancelDelivery()">Cancel</button>
                        </div>
                    </div>
                </div>

                <!-- Available Orders -->
                <div class="section" style="margin-top: 20px;">
                    <div class="section-header">
                        <div class="section-title">📋 Available Orders</div>
                        <a class="section-action" onclick="refreshOrders()">Refresh</a>
                    </div>

                    <div class="order-item" onclick="acceptOrder(this)">
                        <div class="order-header">
                            <div class="order-id">#ORD-2024-001</div>
                            <div class="order-distance">2.5 km</div>
                        </div>
                        <div class="customer-info">
                            <div class="customer-name">Mike Chen</div>
                            <div class="customer-address">456 Pine Avenue, Midtown</div>
                        </div>
                        <div class="order-details">
                            <span class="order-amount">$28.75</span>
                            <span class="order-time">⏱️ 20 min</span>
                        </div>
                    </div>

                    <div class="order-item" onclick="acceptOrder(this)">
                        <div class="order-header">
                            <div class="order-id">#ORD-2024-002</div>
                            <div class="order-distance far">5.2 km</div>
                        </div>
                        <div class="customer-info">
                            <div class="customer-name">Emma Davis</div>
                            <div class="customer-address">789 Maple Drive, Uptown</div>
                        </div>
                        <div class="order-details">
                            <span class="order-amount">$35.20</span>
                            <span class="order-time">⏱️ 25 min</span>
                        </div>
                    </div>

                    <div class="order-item" onclick="acceptOrder(this)">
                        <div class="order-header">
                            <div class="order-id">#ORD-2024-003</div>
                            <div class="order-distance">1.8 km</div>
                        </div>
                        <div class="customer-info">
                            <div class="customer-name">David Kim</div>
                            <div class="customer-address">654 Birch Street, Eastside</div>
                        </div>
                        <div class="order-details">
                            <span class="order-amount">$31.45</span>
                            <span class="order-time">⏱️ 15 min</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column (Sidebar) -->
            <div class="sidebar">
                <!-- Profile Card -->
                <div class="profile-card">
                    <div class="profile-avatar-large">JD</div>
                    <div class="profile-name">John Doe</div>
                    <div class="profile-status">🟢 Online</div>
                    
                    <div class="profile-stats">
                        <div class="profile-stat">
                            <div class="profile-stat-value">4.8</div>
                            <div class="profile-stat-label">Rating</div>
                        </div>
                        <div class="profile-stat">
                            <div class="profile-stat-value">156</div>
                            <div class="profile-stat-label">Deliveries</div>
                        </div>
                    </div>

                    <div class="profile-actions">
                        <button class="btn btn-outline" onclick="openEditProfile()">Edit Profile</button>
                        <button class="btn btn-outline" onclick="openVehicleInfo()">Vehicle Info</button>
                        <button class="btn btn-outline" onclick="openDeliveryHistory()">History</button>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="quick-actions">
                    <div class="section-title" style="margin-bottom: 16px;">Quick Actions</div>
                    <div class="action-grid">
                        <button class="action-btn" onclick="openContactCustomer()">
                            <div class="action-icon">📞</div>
                            <div>Contact Customer</div>
                        </button>
                        <button class="action-btn" onclick="openContactChef()">
                            <div class="action-icon">👨‍🍳</div>
                            <div>Contact Chef</div>
                        </button>
                        <button class="action-btn" onclick="openRateCustomer()">
                            <div class="action-icon">⭐</div>
                            <div>Rate Customer</div>
                        </button>
                        <button class="action-btn" onclick="openComplaint()">
                            <div class="action-icon">⚠️</div>
                            <div>File Complaint</div>
                        </button>
                        <button class="action-btn" onclick="openMarkDelivery()">
                            <div class="action-icon">✅</div>
                            <div>Mark Delivered</div>
                        </button>
                        <button class="action-btn" onclick="openNotifications()">
                            <div class="action-icon">🔔</div>
                            <div>Notifications</div>
                        </button>
                    </div>
                </div>

                <!-- Recent Deliveries -->
                <div class="section">
                    <div class="section-header">
                        <div class="section-title">Recent Deliveries</div>
                    </div>

                    <div class="history-item">
                        <div class="history-info">
                            <div class="history-customer">Sarah Johnson</div>
                            <div class="history-time">2 hours ago</div>
                        </div>
                        <div class="history-status completed">Completed</div>
                    </div>

                    <div class="history-item">
                        <div class="history-info">
                            <div class="history-customer">Mike Chen</div>
                            <div class="history-time">4 hours ago</div>
                        </div>
                        <div class="history-status completed">Completed</div>
                    </div>

                    <div class="history-item">
                        <div class="history-info">
                            <div class="history-customer">Lisa Thompson</div>
                            <div class="history-time">6 hours ago</div>
                        </div>
                        <div class="history-status cancelled">Cancelled</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modals -->

    <!-- Edit Profile Modal -->
    <div class="modal-overlay" id="editProfileModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">Edit Delivery Profile</h2>
                <button class="close-btn" onclick="closeModal('editProfileModal')">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Full Name</label>
                    <input type="text" class="form-input" value="John Doe">
                </div>
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-input" value="john@example.com">
                </div>
                <div class="form-group">
                    <label class="form-label">Phone Number</label>
                    <input type="tel" class="form-input" value="(555) 123-4567">
                </div>
                <div class="form-group">
                    <label class="form-label">Address</label>
                    <input type="text" class="form-input" value="123 Main Street">
                </div>
                <div class="modal-actions">
                    <button class="btn btn-outline" onclick="closeModal('editProfileModal')">Cancel</button>
                    <button class="btn btn-primary" onclick="saveProfile()">Save Changes</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Vehicle Info Modal -->
    <div class="modal-overlay" id="vehicleInfoModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">Vehicle Information</h2>
                <button class="close-btn" onclick="closeModal('vehicleInfoModal')">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Vehicle Type</label>
                    <select class="form-select">
                        <option>Motorcycle</option>
                        <option selected>Car</option>
                        <option>Bicycle</option>
                        <option>Scooter</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Vehicle Make & Model</label>
                    <input type="text" class="form-input" value="Honda Civic">
                </div>
                <div class="form-group">
                    <label class="form-label">License Plate</label>
                    <input type="text" class="form-input" value="ABC-123">
                </div>
                <div class="form-group">
                    <label class="form-label">Registration Document</label>
                    <input type="file" class="form-input">
                </div>
                <div class="modal-actions">
                    <button class="btn btn-outline" onclick="closeModal('vehicleInfoModal')">Cancel</button>
                    <button class="btn btn-primary" onclick="saveVehicleInfo()">Update Vehicle</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Contact Customer Modal -->
    <div class="modal-overlay" id="contactCustomerModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">Contact Customer</h2>
                <button class="close-btn" onclick="closeModal('contactCustomerModal')">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Customer Name</label>
                    <input type="text" class="form-input" value="Sarah Johnson" disabled>
                </div>
                <div class="form-group">
                    <label class="form-label">Phone</label>
                    <input type="tel" class="form-input" value="(555) 987-6543">
                </div>
                <div class="form-group">
                    <label class="form-label">Message</label>
                    <textarea class="form-textarea" placeholder="Type your message..."></textarea>
                </div>
                <div class="modal-actions">
                    <button class="btn btn-outline" onclick="closeModal('contactCustomerModal')">Cancel</button>
                    <button class="btn btn-primary" onclick="sendMessage()">Send Message</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Rate Customer Modal -->
    <div class="modal-overlay" id="rateCustomerModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">Rate Customer</h2>
                <button class="close-btn" onclick="closeModal('rateCustomerModal')">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Customer Name</label>
                    <input type="text" class="form-input" value="Sarah Johnson" disabled>
                </div>
                <div class="form-group">
                    <label class="form-label">Rating</label>
                    <div style="font-size: 32px; margin: 16px 0;">
                        <span class="rating-star" onclick="setRating(1)">⭐</span>
                        <span class="rating-star" onclick="setRating(2)">⭐</span>
                        <span class="rating-star" onclick="setRating(3)">⭐</span>
                        <span class="rating-star" onclick="setRating(4)">⭐</span>
                        <span class="rating-star" onclick="setRating(5)">⭐</span>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Comments</label>
                    <textarea class="form-textarea" placeholder="Share your feedback..."></textarea>
                </div>
                <div class="modal-actions">
                    <button class="btn btn-outline" onclick="closeModal('rateCustomerModal')">Cancel</button>
                    <button class="btn btn-primary" onclick="submitRating()">Submit Rating</button>
                </div>
            </div>
        </div>
    </div>

    <!-- File Complaint Modal -->
    <div class="modal-overlay" id="complaintModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">File a Complaint</h2>
                <button class="close-btn" onclick="closeModal('complaintModal')">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Complaint Type</label>
                    <select class="form-select">
                        <option>Select a reason...</option>
                        <option>Customer Behavior</option>
                        <option>Payment Issue</option>
                        <option>Order Problem</option>
                        <option>Safety Concern</option>
                        <option>Other</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Description</label>
                    <textarea class="form-textarea" placeholder="Describe the issue in detail..."></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Attach Evidence (Optional)</label>
                    <input type="file" class="form-input">
                </div>
                <div class="modal-actions">
                    <button class="btn btn-outline" onclick="closeModal('complaintModal')">Cancel</button>
                    <button class="btn btn-primary" onclick="submitComplaint()">Submit Complaint</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Mark Delivered Modal -->
    <div class="modal-overlay" id="markDeliveredModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">Mark Delivery Complete</h2>
                <button class="close-btn" onclick="closeModal('markDeliveredModal')">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Delivery Status</label>
                    <select class="form-select">
                        <option>Select status...</option>
                        <option selected>Delivered</option>
                        <option>Partially Delivered</option>
                        <option>Customer Not Available</option>
                        <option>Delivery Failed</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Notes</label>
                    <textarea class="form-textarea" placeholder="Add any notes about the delivery..."></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Proof of Delivery (Photo)</label>
                    <input type="file" class="form-input" accept="image/*">
                </div>
                <div class="modal-actions">
                    <button class="btn btn-outline" onclick="closeModal('markDeliveredModal')">Cancel</button>
                    <button class="btn btn-primary" onclick="confirmDelivery()">Confirm Delivery</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Cancel Delivery Modal -->
    <div class="modal-overlay" id="cancelDeliveryModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">Cancel Delivery</h2>
                <button class="close-btn" onclick="closeModal('cancelDeliveryModal')">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Cancellation Reason</label>
                    <select class="form-select">
                        <option>Select a reason...</option>
                        <option>Vehicle Breakdown</option>
                        <option>Emergency</option>
                        <option>Customer Request</option>
                        <option>Order Issue</option>
                        <option>Other</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Additional Details</label>
                    <textarea class="form-textarea" placeholder="Explain the reason for cancellation..."></textarea>
                </div>
                <div class="modal-actions">
                    <button class="btn btn-outline" onclick="closeModal('cancelDeliveryModal')">Keep Delivery</button>
                    <button class="btn btn-danger" onclick="confirmCancellation()">Cancel Delivery</button>
                </div>
            </div>
        </div>
    </div>

    <script src="delivery-agent-dashboard.js"></script>
</body>
</html>
