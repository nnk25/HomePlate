<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HomePlate Admin Dashboard</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body>
    
    <header>
        <div class="logo-section">
            <div class="brand">
                <svg class="logo" viewBox="0 0 24 24" width="24" height="24">
                    <path a="M12 2L2 12h3v8h6v-6h2v6h6v-8h3L12 2z" fill="white"/>
                </svg>
                <span class="brand-name">HomePlate</span>
            </div>
            <div class="search-bar">
                <button class="dropdown-toggle">Browse Chefs, Meals & Locations</button>
                <input type="text" placeholder="Browse Chefs, Meals & Locations...">
            </div>
        </div>
        <div class="user-section">
            <div class="notifications">
                

            </div>
            <div class="user-info">
                <span class="welcome">Welcome,</span>
                <span class="username">Migara</span>
                <img src="user-avatar.png" alt="User" class="user-avatar">
            </div>
        </div>
    </header>

    <nav class="main-nav">
        <div class="nav-container">
            <a href="#" class="nav-item active">Orders</a>
            <a href="#" class="nav-item">Users</a>
            <a href="#" class="nav-item">Users</a>
            <a href="#" class="nav-item">Content</a>
            <a href="#" class="nav-item">Reports</a>
        </div>
    </nav>

    <main>
        <section class="stats-grid">
            <div class="stat-card">
                <h3>Orders Today</h3>
                <div class="stat-value">127</div>
                <div class="stat-subtext">$3,247 Value</div>
            </div>
            <div class="stat-card">
                <h3>Daily Revenue</h3>
                <div class="stat-value">$47,892</div>
                <div class="stat-subtext">+15% from last month</div>
            </div>
            <div class="stat-card">
                <h3>Active Users</h3>
                <div class="stat-value">1,247</div>
                <div class="stat-subtext">+42 new VIP Customers</div>
            </div>
            <div class="stat-card">
                <h3>Server Health</h3>
                <div class="stat-value">Online</div>
                <div class="stat-subtext">99.9% uptime</div>
            </div>
        </section>

        <section class="quick-actions">
            <h2>Quick Actions</h2>
            <div class="action-buttons">
                <button class="action-btn">Ban User</button>
                <button class="action-btn">Set Delivery Fee</button>
                <button class="action-btn">Export CSV Report</button>
                <button class="action-btn">Content</button>
            </div>
        </section>

        <div class="grid-container">
            <section class="inspection-summary">
                <h2>Hygiene Inspection Summary</h2>
                <div class="inspection-list">
                    <div class="inspection-item">
                        <div class="restaurant">Maria's Kitchen</div>
                        <div class="date">Scheduled Dec 15, 2024</div>
                        <span class="status pending">Pending</span>
                    </div>
                    <div class="inspection-item">
                        <div class="restaurant">Tony's Pizzeria</div>
                        <div class="date">Completed Dec 10, 2024</div>
                        <span class="status pass">Pass</span>
                    </div>
                    <div class="inspection-item">
                        <div class="restaurant">Spice House</div>
                        <div class="date">Completed Dec 8, 2024</div>
                        <span class="status failed">Failed</span>
                    </div>
                </div>
            </section>

            <section class="moderation-queue">
                <h2>Moderation Queue</h2>
                <div class="queue-items">
                    <div class="queue-item">
                        <div class="content">
                            <h4>Beef Tacos - Featured Request</h4>
                            <p class="submitter">By Chef Rodriguez</p>
                        </div>
                        <div class="actions">
                            <button class="approve">Approve</button>
                            <button class="reject">Reject</button>
                        </div>
                    </div>
                    <div class="queue-item">
                        <div class="content">
                            <h4>Customer Review - "Amazing food!"</h4>
                            <p class="submitter">5-star rating pending</p>
                        </div>
                        <div class="actions">
                            <button class="approve">Approve</button>
                            <button class="reject">Reject</button>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <section class="pending-reports">
            <h2>Pending User Reports</h2>
            <div class="reports-list">
                <div class="report-item">
                    <img src="user-avatar.png" alt="User Avatar" class="user-avatar">
                    <div class="report-content">
                        <h4>Chirath Kavidu (Cook)</h4>
                        <p>Reported for hygiene issues</p>
                    </div>
                    <div class="actions">
                        <button class="review">Review</button>
                        <button class="warn">Warn</button>
                        <button class="ban">Ban</button>
                    </div>
                </div>
                <div class="report-item">
                    <img src="user-avatar.png" alt="User Avatar" class="user-avatar">
                    <div class="report-content">
                        <h4>Radeesh (Customer)</h4>
                        <p>Reported for inappropriate behavior</p>
                    </div>
                    <div class="actions">
                        <button class="review">Review</button>
                        <button class="warn">Warn</button>
                        <button class="ban">Ban</button>
                    </div>
                </div>
            </div>
        </section>

        <div class="bottom-grid">
            <section class="calendar">
                <h2>System Maintenance Calendar</h2>
                <div class="calendar-grid">
                    <div class="calendar-header">
                        <div>Sun</div>
                        <div>Mon</div>
                        <div>Tue</div>
                        <div>Wed</div>
                        <div>Thu</div>
                        <div>Fri</div>
                        <div>Sat</div>
                    </div>
                    <div class="calendar-days">
                        <div>1</div>
                        <div>2</div>
                        <div>3</div>
                        <div>4</div>
                        <div>5</div>
                        <div>6</div>
                        <div>7</div>
                        <div>8</div>
                        <div>9</div>
                        <div>10</div>
                        <div>11</div>
                        <div>12</div>
                        <div>13</div>
                        <div>14</div>
                        <div class="maintenance">15</div>
                        <div>16</div>
                        <div>17</div>
                        <div>18</div>
                        <div>19</div>
                        <div class="maintenance">20</div>
                        <div>21</div>
                        <div>22</div>
                        <div>23</div>
                        <div>24</div>
                        <div>25</div>
                        <div>26</div>
                        <div>27</div>
                        <div>28</div>
                        <div>29</div>
                        <div>30</div>
                        <div>31</div>
                    </div>
                </div>
            </section>

            <section class="complaints">
                <h2>Recent Complaints</h2>
                <div class="complaints-list">
                    <div class="complaint-item resolved">
                        <h4>Order #1247 - Cold Food</h4>
                        <p>Customer: Mike Johnson</p>
                    </div>
                    <div class="complaint-item pending">
                        <h4>Late Delivery - Order #1251</h4>
                        <p>Customer: Emma Davis</p>
                    </div>
                    <div class="complaint-item pending">
                        <h4>Wrong Order - Order #1249</h4>
                        <p>Customer: Alex Chan</p>
                    </div>
                </div>
            </section>
        </div>
    </main>

    <footer>
        <p>2025 HomePlate, All rights reserved</p>
    </footer>
</body>
</html>
