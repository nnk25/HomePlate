<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Methods - HomeMade Delivery</title>
    <link rel="stylesheet" href="../assets/css/driver/payment_methods.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="header-content">
                <h1 class="page-title">Payment Methods</h1>
                <button class="edit-btn">Add New</button>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <!-- Current Balance -->
            <section class="info-section">
                <div class="card balance-card">
                    <h3 class="section-title">Current Balance</h3>
                    <div class="balance-amount">$1,247.50</div>
                    <div class="balance-actions">
                        <button class="action-btn primary">Cash Out</button>
                        <button class="action-btn secondary">View History</button>
                    </div>
                </div>
            </section>

            <!-- Payment Methods -->
            <section class="info-section">
                <div class="card">
                    <h3 class="section-title">Bank Accounts</h3>
                    <div class="payment-item">
                        <div class="payment-icon bank">
                            <svg width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M11.5 1L2 6v2h20V6l-9.5-5zM2 10v8c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2v-8H2zm4 6H4v-2h2v2zm4 0H8v-2h2v2zm4 0h-2v-2h2v2z"/>
                            </svg>
                        </div>
                        <div class="payment-details">
                            <h4>People's Bank</h4>
                            <p>****1234 • Saving Account</p>
                        </div>
                        <div class="payment-status">
                            <span class="status-badge verified">Verified</span>
                        </div>
                    </div>
                    <div class="payment-item">
                        <div class="payment-icon bank">
                            <svg width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M11.5 1L2 6v2h20V6l-9.5-5zM2 10v8c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2v-8H2zm4 6H4v-2h2v2zm4 0H8v-2h2v2zm4 0h-2v-2h2v2z"/>
                            </svg>
                        </div>
                        <div class="payment-details">
                            <h4>Bank of Ceylon</h4>
                            <p>****5678 • Savings Account</p>
                        </div>
                        <div class="payment-status">
                            <span class="status-badge pending">Pending</span>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Digital Wallets -->
            <section class="info-section">
                <div class="card">
                    <h3 class="section-title">Digital Wallets</h3>
                    <div class="payment-item">
                        <div class="payment-icon paypal">
                            <svg width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M7.076 21.337H2.47a.641.641 0 0 1-.633-.74L4.944.901C5.026.382 5.474 0 5.998 0h7.46c2.57 0 4.578.543 5.69 1.81 1.01 1.15 1.304 2.42 1.012 4.287-.023.143-.047.288-.077.437-.983 5.05-4.349 6.797-8.647 6.797h-2.19c-.524 0-.968.382-1.05.9l-1.12 7.106zm14.146-14.42a3.35 3.35 0 0 0-.607-.541c-.013.076-.026.175-.041.26-.93 4.778-4.005 7.201-9.138 7.201h-2.19a.9.9 0 0 0-.89.756l-1.195 7.583a.47.47 0 0 0 .465.549h3.514a.75.75 0 0 0 .741-.64l.543-3.44.034-.2a.75.75 0 0 1 .741-.64h.467c3.707 0 6.616-1.506 7.461-5.864.352-1.814.2-3.33-.906-4.424z"/>
                            </svg>
                        </div>
                        <div class="payment-details">
                            <h4>PayPal</h4>
                            <p>radeeshmigara@email.com</p>
                        </div>
                        <div class="payment-status">
                            <span class="status-badge verified">Connected</span>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Payment Settings -->
            <section class="info-section">
                <div class="card">
                    <h3 class="section-title">Payment Settings</h3>
                    <div class="settings-item">
                        <div class="settings-content">
                            <span class="settings-text">Auto Cash Out</span>
                            <span class="settings-desc">Automatically transfer earnings daily</span>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" checked>
                            <span class="slider"></span>
                        </label>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Cash Out Threshold</span>
                        <span class="info-value">$100.00</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Processing Time</span>
                        <span class="info-value">1-2 Business Days</span>
                    </div>
                </div>
            </section>
        </div>
    </main>

    <!-- Footer Navigation -->
    <nav class="footer-nav">
        <div class="nav-items">
            <a href="dashboard.html" class="nav-item">
                <svg class="nav-icon" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
                </svg>
                <span class="nav-text">Dashboard</span>
            </a>
            <a href="orders.html" class="nav-item">
                <svg class="nav-icon" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M19 7h-3V6a4 4 0 0 0-8 0v1H5a1 1 0 0 0-1 1v11a3 3 0 0 0 3 3h10a3 3 0 0 0 3-3V8a1 1 0 0 0-1-1z"/>
                </svg>
                <span class="nav-text">Orders</span>
            </a>
            <a href="earnings.html" class="nav-item">
                <svg class="nav-icon" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M11.8 10.9c-2.27-.59-3-1.2-3-2.15 0-1.09 1.01-1.85 2.7-1.85 1.78 0 2.44.85 2.5 2.1h2.21c-.07-1.72-1.12-3.3-3.21-3.81V3h-3v2.16c-1.94.42-3.5 1.68-3.5 3.61 0 2.31 1.91 3.46 4.7 4.13 2.5.6 3 1.48 3 2.41 0 .69-.49 1.79-2.7 1.79-2.06 0-2.87-.92-2.98-2.10h-2.2c.12 2.19 1.76 3.42 3.68 3.83V21h3v-2.15c1.95-.37 3.5-1.5 3.5-3.55 0-2.84-2.43-3.81-4.7-4.4z"/>
                </svg>
                <span class="nav-text">Earnings</span>
            </a>
            <a href="profile.html" class="nav-item">
                <svg class="nav-icon" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                </svg>
                <span class="nav-text">Profile</span>
            </a>
        </div>
    </nav>
</body>
</html>
