<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complaints - HomePlate Admin</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: #f8f9fa;
            color: #333;
        }

        .admin-container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar Styles */
        .sidebar {
            width: 250px;
            background-color: #fff;
            border-right: 1px solid #e9ecef;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
        }

      

        .sidebar-header h2 {
            color: #3BB44A;
            font-size: 24px;
            font-weight: 600;
        }

        .sidebar-nav {
            list-style: none;
        }

        

        .sidebar-nav a {
            display: block;
            padding: 12px 20px;
            text-decoration: none;
            color: #333;
            transition: background-color 0.2s;
        }

        .sidebar-nav a:hover,
        .sidebar-nav a.active {
            background-color: #3BB44A;
            color: white;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: 250px;
            padding: 0 60px;
        }

        .page-header {
            padding: 30px 0;
            border-bottom: 1px solid #e9ecef;
            margin-bottom: 30px;
        }

        .page-title h1 {
            font-size: 32px;
            font-weight: bold;
            color: #333;
        }
        /* Search and Filters */
        .search-filters {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }

        .search-row {
            display: flex;
            gap: 15px;
            align-items: center;
            flex-wrap: wrap;
        }

        .search-box {
            flex: 1;
            min-width: 300px;
        }

        .search-box input {
            width: 100%;
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
        }

        .filter-group {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .filter-group select,
        .filter-group input {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            background: white;
        }

        .filter-group label {
            font-size: 14px;
            font-weight: 500;
            color: #666;
        }

        /* Table Styles */
        .table-container {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background-color: #f8f9fa;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        th {
            padding: 15px 12px;
            text-align: left;
            font-weight: 600;
            color: #333;
            border-bottom: 2px solid #e9ecef;
            font-size: 14px;
        }

        tbody tr {
            border-bottom: 1px solid #e9ecef;
        }

        tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        tbody tr:hover {
            background-color: #e8f5e8;
        }

        td {
            padding: 12px;
            font-size: 14px;
            vertical-align: middle;
        }

        /* Priority Badges */
        .priority-badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 500;
            text-transform: uppercase;
        }

        .priority-low {
            background-color: #6c757d;
            color: white;
        }

        .priority-medium {
            background-color: #007bff;
            color: white;
        }

        .priority-high {
            background-color: #fd7e14;
            color: white;
        }

        .priority-urgent {
            background-color: #dc3545;
            color: white;
        }

        /* Status Dropdown */
        .status-dropdown {
            padding: 6px 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 500;
        }

        .status-open {
            background-color: #dc3545;
            color: white;
        }

        .status-investigating {
            background-color: #ffc107;
            color: #000;
        }

        .status-resolved {
            background-color: #28a745;
            color: white;
        }

        .status-closed {
            background-color: #6c757d;
            color: white;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 5px;
        }

        .btn {
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background-color: #3BB44A;
            color: white;
        }

        .btn-primary:hover {
            background-color: #2d8f37;
        }

        .btn-outline {
            background-color: transparent;
            color: #666;
            border: 1px solid #ddd;
        }

        .btn-outline:hover {
            background-color: #f8f9fa;
            border-color: #999;
        }

        .btn-danger {
            background-color: #dc3545;
            color: white;
        }

        .btn-danger:hover {
            background-color: #c82333;
        }

        /* Complainant Info */
        .complainant-info {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .complainant-name {
            font-weight: 500;
            color: #333;
        }

        .complainant-role {
            font-size: 12px;
            color: #666;
            text-transform: capitalize;
        }

        /* Against Info */
        .against-info {
            font-size: 13px;
            color: #666;
        }

        /* Order Link */
        .order-link {
            color: #3BB44A;
            text-decoration: none;
            font-weight: 500;
        }

        .order-link:hover {
            text-decoration: underline;
        }

        /* Pagination */
        .pagination {
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid #e9ecef;
        }

        .pagination-info {
            color: #666;
            font-size: 14px;
        }

        .pagination-controls {
            display: flex;
            gap: 10px;
        }

        .pagination-controls button {
            padding: 8px 12px;
            border: 1px solid #ddd;
            background: white;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }

        .pagination-controls button:hover {
            background-color: #f8f9fa;
        }

        .pagination-controls button:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }

        .modal-content {
            background-color: #fff;
            margin: 5% auto;
            padding: 0;
            border-radius: 8px;
            width: 90%;
            max-width: 600px;
            max-height: 80vh;
            overflow-y: auto;
        }

        .modal-header {
            padding: 20px;
            border-bottom: 1px solid #e9ecef;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-header h3 {
            margin: 0;
            color: #333;
        }

        .close {
            color: #aaa;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }

        .close:hover {
            color: #000;
        }

        .modal-body {
            padding: 20px;
        }

        .complaint-details {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .detail-row {
            display: flex;
            gap: 10px;
        }

        .detail-label {
            font-weight: 600;
            color: #333;
            min-width: 120px;
        }

        .detail-value {
            color: #666;
            flex: 1;
        }

        .admin-notes {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #e9ecef;
        }

        .notes-header {
            font-weight: 600;
            margin-bottom: 10px;
            color: #333;
        }

        .note-item {
            background-color: #f8f9fa;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 10px;
            border-left: 3px solid #3BB44A;
        }

        .note-meta {
            font-size: 12px;
            color: #666;
            margin-bottom: 5px;
        }

        .add-note {
            margin-top: 15px;
        }

        .add-note textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
            resize: vertical;
            min-height: 80px;
        }

        .modal-footer {
            padding: 20px;
            border-top: 1px solid #e9ecef;
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
                padding: 0 20px;
            }

            .sidebar {
                transform: translateX(-100%);
            }

            .search-row {
                flex-direction: column;
                align-items: stretch;
            }

            .search-box {
                min-width: auto;
            }

            .filter-group {
                justify-content: space-between;
            }
        }
    </style>
</head>
<body>
    <?php
        include "../includes/components/navbar.php";
        ?>
    <div class="admin-container">
        <!-- Sidebar -->
        <nav class="sidebar">

            <ul class="sidebar-nav">
                <li><a href="index.php">Users</a></li>
                <li><a href="category.php">Categories</a></li>
                <li><a href="complaints.php" class="active">Complaints</a></li>
                <li><a href="orders.php">Orders</a></li>
                <li><a href="settings.php">Settings</a></li>
            </ul>
        </nav>

        <!-- Main Content -->
        <main class="main-content">
            <div class="page-header">
                <h1>Complaints Management</h1>
            </div>

            <!-- Search and Filters -->
            <div class="search-filters">
                <div class="search-row">
                    <div class="search-box">
                        <input type="text" placeholder="Search by subject, complainant name, or order ID...">
                    </div>
                    <div class="filter-group">
                        <label>Status:</label>
                        <select>
                            <option value="">All</option>
                            <option value="open">Open</option>
                            <option value="investigating">Investigating</option>
                            <option value="resolved">Resolved</option>
                            <option value="closed">Closed</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label>Priority:</label>
                        <select>
                            <option value="">All</option>
                            <option value="low">Low</option>
                            <option value="medium">Medium</option>
                            <option value="high">High</option>
                            <option value="urgent">Urgent</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label>From:</label>
                        <input type="date">
                        <label>To:</label>
                        <input type="date">
                    </div>
                </div>
            </div>

            <!-- Complaints Table -->
            <div class="table-container">
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Subject</th>
                                <th>Complainant</th>
                                <th>Against</th>
                                <th>Order ID</th>
                                <th>Priority</th>
                                <th>Status</th>
                                <th>Created At</th>
                                <th>Updated At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>#001</td>
                                <td>Food quality issue</td>
                                <td>
                                    <div class="complainant-info">
                                        <span class="complainant-name">John Smith</span>
                                        <span class="complainant-role">customer</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="against-info">Cook #45</div>
                                </td>
                                <td><a href="#" class="order-link">#ORD-2024-001</a></td>
                                <td><span class="priority-badge priority-high">High</span></td>
                                <td>
                                    <select class="status-dropdown status-open">
                                        <option value="open">Open</option>
                                        <option value="investigating">Investigating</option>
                                        <option value="resolved">Resolved</option>
                                        <option value="closed">Closed</option>
                                    </select>
                                </td>
                                <td>2024-01-15 10:30</td>
                                <td>2024-01-15 10:30</td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn btn-outline" onclick="viewComplaint(1)">View</button>
                                        <button class="btn btn-primary" onclick="resolveComplaint(1)">Resolve</button>
                                        <button class="btn btn-danger" onclick="deleteComplaint(1)">Delete</button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>#002</td>
                                <td>Late delivery</td>
                                <td>
                                    <div class="complainant-info">
                                        <span class="complainant-name">Sarah Johnson</span>
                                        <span class="complainant-role">customer</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="against-info">Delivery Agent #23</div>
                                </td>
                                <td><a href="#" class="order-link">#ORD-2024-002</a></td>
                                <td><span class="priority-badge priority-medium">Medium</span></td>
                                <td>
                                    <select class="status-dropdown status-investigating">
                                        <option value="open">Open</option>
                                        <option value="investigating" selected>Investigating</option>
                                        <option value="resolved">Resolved</option>
                                        <option value="closed">Closed</option>
                                    </select>
                                </td>
                                <td>2024-01-14 15:45</td>
                                <td>2024-01-15 09:20</td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn btn-outline" onclick="viewComplaint(2)">View</button>
                                        <button class="btn btn-primary" onclick="resolveComplaint(2)">Resolve</button>
                                        <button class="btn btn-danger" onclick="deleteComplaint(2)">Delete</button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>#003</td>
                                <td>Wrong order received</td>
                                <td>
                                    <div class="complainant-info">
                                        <span class="complainant-name">Mike Davis</span>
                                        <span class="complainant-role">customer</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="against-info">Restaurant #12</div>
                                </td>
                                <td><a href="#" class="order-link">#ORD-2024-003</a></td>
                                <td><span class="priority-badge priority-urgent">Urgent</span></td>
                                <td>
                                    <select class="status-dropdown status-resolved">
                                        <option value="open">Open</option>
                                        <option value="investigating">Investigating</option>
                                        <option value="resolved" selected>Resolved</option>
                                        <option value="closed">Closed</option>
                                    </select>
                                </td>
                                <td>2024-01-13 12:20</td>
                                <td>2024-01-14 16:30</td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn btn-outline" onclick="viewComplaint(3)">View</button>
                                        <button class="btn btn-primary" onclick="resolveComplaint(3)">Resolve</button>
                                        <button class="btn btn-danger" onclick="deleteComplaint(3)">Delete</button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>#004</td>
                                <td>Rude behavior from cook</td>
                                <td>
                                    <div class="complainant-info">
                                        <span class="complainant-name">Lisa Wilson</span>
                                        <span class="complainant-role">customer</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="against-info">Cook #78</div>
                                </td>
                                <td><a href="#" class="order-link">#ORD-2024-004</a></td>
                                <td><span class="priority-badge priority-low">Low</span></td>
                                <td>
                                    <select class="status-dropdown status-closed">
                                        <option value="open">Open</option>
                                        <option value="investigating">Investigating</option>
                                        <option value="resolved">Resolved</option>
                                        <option value="closed" selected>Closed</option>
                                    </select>
                                </td>
                                <td>2024-01-12 09:15</td>
                                <td>2024-01-13 14:45</td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn btn-outline" onclick="viewComplaint(4)">View</button>
                                        <button class="btn btn-primary" onclick="resolveComplaint(4)">Resolve</button>
                                        <button class="btn btn-danger" onclick="deleteComplaint(4)">Delete</button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>#005</td>
                                <td>Payment issue</td>
                                <td>
                                    <div class="complainant-info">
                                        <span class="complainant-name">Tom Brown</span>
                                        <span class="complainant-role">customer</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="against-info">System</div>
                                </td>
                                <td><a href="#" class="order-link">#ORD-2024-005</a></td>
                                <td><span class="priority-badge priority-high">High</span></td>
                                <td>
                                    <select class="status-dropdown status-open">
                                        <option value="open" selected>Open</option>
                                        <option value="investigating">Investigating</option>
                                        <option value="resolved">Resolved</option>
                                        <option value="closed">Closed</option>
                                    </select>
                                </td>
                                <td>2024-01-15 14:20</td>
                                <td>2024-01-15 14:20</td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn btn-outline" onclick="viewComplaint(5)">View</button>
                                        <button class="btn btn-primary" onclick="resolveComplaint(5)">Resolve</button>
                                        <button class="btn btn-danger" onclick="deleteComplaint(5)">Delete</button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="pagination">
                    <div class="pagination-info">
                        Showing 1-5 of 25 complaints
                    </div>
                    <div class="pagination-controls">
                        <button disabled>Previous</button>
                        <button>1</button>
                        <button>2</button>
                        <button>3</button>
                        <button>Next</button>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Complaint Details Modal -->
    <div id="complaintModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Complaint Details</h3>
                <span class="close" onclick="closeModal()">&times;</span>
            </div>
            <div class="modal-body">
                <div class="complaint-details">
                    <div class="detail-row">
                        <span class="detail-label">Complaint ID:</span>
                        <span class="detail-value">#001</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Subject:</span>
                        <span class="detail-value">Food quality issue</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Description:</span>
                        <span class="detail-value">The food I received was cold and tasted stale. The chicken seemed undercooked and the vegetables were soggy. This is not the quality I expected from your service.</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Complainant:</span>
                        <span class="detail-value">John Smith (Customer)</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Against:</span>
                        <span class="detail-value">Cook #45</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Order ID:</span>
                        <span class="detail-value"><a href="#" class="order-link">#ORD-2024-001</a></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Priority:</span>
                        <span class="detail-value"><span class="priority-badge priority-high">High</span></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Status:</span>
                        <span class="detail-value">
                            <select class="status-dropdown status-open">
                                <option value="open" selected>Open</option>
                                <option value="investigating">Investigating</option>
                                <option value="resolved">Resolved</option>
                                <option value="closed">Closed</option>
                            </select>
                        </span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Created:</span>
                        <span class="detail-value">January 15, 2024 at 10:30 AM</span>
                    </div>
                </div>

                <div class="admin-notes">
                    <div class="notes-header">Admin Notes</div>
                    <div class="note-item">
                        <div class="note-meta">Admin John - January 15, 2024 at 11:00 AM</div>
                        <div>Contacted the cook regarding food quality standards. Investigating the kitchen procedures.</div>
                    </div>
                    <div class="note-item">
                        <div class="note-meta">Admin Sarah - January 15, 2024 at 2:30 PM</div>
                        <div>Reviewed kitchen logs. Found temperature control issue. Scheduling maintenance.</div>
                    </div>
                    
                    <div class="add-note">
                        <textarea placeholder="Add a new admin note..."></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-outline" onclick="closeModal()">Close</button>
                <button class="btn btn-primary">Add Note</button>
                <button class="btn btn-primary">Update Status</button>
            </div>
        </div>
    </div>

   <!--  <script>
        function viewComplaint(id) {
            document.getElementById('complaintModal').style.display = 'block';
        }

        function resolveComplaint(id) {
            if (confirm('Are you sure you want to mark this complaint as resolved?')) {
                alert('Complaint #' + id + ' has been marked as resolved.');
            }
        }

        function deleteComplaint(id) {
            if (confirm('Are you sure you want to delete this complaint? This action cannot be undone.')) {
                alert('Complaint #' + id + ' has been deleted.');
            }
        }

        function closeModal() {
            document.getElementById('complaintModal').style.display = 'none';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('complaintModal');
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }
    </script> -->
</body>
</html>
