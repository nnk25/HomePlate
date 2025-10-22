<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complaints - HomePlate Admin</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link rel="stylesheet" href="../assets/css/admin/styles.css">
    <link rel="stylesheet" href="../assets/css/admin/complaints.css?v=3">

</head>
<body>
     <?php
          require_once __DIR__ . '/../includes/Auth.php';
        $auth = new Auth();
        if(!$auth->isLoggedIn("admin")) {
            header("Location: index.php");
            exit;
        }
    ?>
    <?php
        include "../includes/components/navbar.php";
        ?>
    <div class="admin-container">
       <?php
        include "../includes/components/sidebar.php";
        ?> 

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

                <?php
                include "../includes/components/pagination.php";
                ?>
            </div>
        </main>
    </div>

    <!-- Complaint Details Modal (View) -->
    <div id="viewModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Complaint Details</h3>
                <span class="close" onclick="closeModal('viewModal')">&times;</span>
            </div>
            <div class="modal-body">
                <div class="complaint-details">
                    <div class="detail-row">
                        <span class="detail-label">Complaint ID:</span>
                        <span class="detail-value" id="view_id">#001</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Subject:</span>
                        <span class="detail-value" id="view_subject">Food quality issue</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Description:</span>
                        <span class="detail-value" id="view_description">The food I received was cold and tasted stale. The chicken seemed undercooked and the vegetables were soggy. This is not the quality I expected from your service.</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Complainant:</span>
                        <span class="detail-value" id="view_complainant">John Smith (Customer)</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Against:</span>
                        <span class="detail-value" id="view_against">Cook #45</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Order ID:</span>
                        <span class="detail-value" id="view_order"><a href="#" class="order-link">#ORD-2024-001</a></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Priority:</span>
                        <span class="detail-value" id="view_priority"><span class="priority-badge priority-high">High</span></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Status:</span>
                        <span class="detail-value" id="view_status">Open</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Created:</span>
                        <span class="detail-value" id="view_created">January 15, 2024 at 10:30 AM</span>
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
                <button class="btn btn-outline" onclick="closeModal('viewModal')">Close</button>
                <button class="btn btn-primary">Add Note</button>
                <button class="btn btn-primary">Update Status</button>
            </div>
        </div>
    </div>

    <!-- Resolve Complaint Modal -->
    <div id="resolveModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Resolve Complaint</h3>
                <span class="close" onclick="closeModal('resolveModal')">&times;</span>
            </div>
            <div class="modal-body">
                <p style="margin-bottom: 20px; font-size: 16px;">Are you sure you want to mark this complaint as resolved?</p>
                <input type="hidden" id="resolve_id">
                <div class="form-group">
                    <label class="detail-label">Resolution Notes:</label>
                    <textarea id="resolution_notes" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; min-height: 100px;" placeholder="Enter resolution details..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-outline" onclick="closeModal('resolveModal')">Cancel</button>
                <button class="btn btn-primary" onclick="confirmResolve()">Mark as Resolved</button>
            </div>
        </div>
    </div>

    <script>
        // Open View Modal
        function viewComplaint(id) {
            document.getElementById('viewModal').style.display = 'block';
            // In a real application, you would fetch complaint details via AJAX here
        }

        // Open Resolve Modal
        function resolveComplaint(id) {
            document.getElementById('resolve_id').value = id;
            document.getElementById('resolveModal').style.display = 'block';
        }

        // Confirm Resolve
        function confirmResolve() {
            const id = document.getElementById('resolve_id').value;
            const notes = document.getElementById('resolution_notes').value;
            
            if (!notes.trim()) {
                alert('Please enter resolution notes before resolving the complaint.');
                return;
            }
            
            alert('Complaint #' + id + ' has been marked as resolved.\nNotes: ' + notes);
            closeModal('resolveModal');
            
            // In a real application, you would send an AJAX request here
            // fetch('handle-complaint.php', {
            //     method: 'POST',
            //     body: JSON.stringify({ action: 'resolve', id: id, notes: notes })
            // });
        }

        // Delete Complaint
        function deleteComplaint(id) {
            if (confirm('Are you sure you want to delete this complaint? This action cannot be undone.')) {
                alert('Complaint #' + id + ' has been deleted.');
                // In a real application, you would send an AJAX request here
            }
        }

        // Close Modal
        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
            if (modalId === 'resolveModal') {
                document.getElementById('resolution_notes').value = '';
            }
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = 'none';
            }
        }
    </script>
</body>
</html>
