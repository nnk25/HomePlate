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
            header("Location: login.php");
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
                        <input type="text" id="searchComplaints" placeholder="Search complaints...">
                    </div>
                    <div class="filter-group">
                        <label>Status:</label>
                        <select id="filterComplaintStatus">
                            <option value="">All</option>
                            <option value="open">Open</option>
                            <option value="investigating">Investigating</option>
                            <option value="resolved">Resolved</option>
                            <option value="closed">Closed</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label>From:</label>
                        <input type="date" id="filterComplaintFrom">
                        <label>To:</label>
                        <input type="date" id="filterComplaintTo">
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
                                <th>Description</th>
                                <th>Complainant</th>
                                <th>Against</th>
                                <th>Order ID</th>
                                <th>Status</th>
                                <th>Created At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            
                                <?php
                                require_once __DIR__ . '/../config.php';
                                require_once __DIR__ . '/../includes/complaints.php';

                                $complaint = new Complaint();
                                $limit = 20;
                                $page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int) $_GET['page'] : 1;
                                $page = max(1, $page);
                                $offset = ($page - 1) * $limit;

                                $filters = [
                                    'q' => $_GET['q'] ?? '',
                                    'status' => $_GET['status'] ?? '',
                                    'from' => $_GET['from'] ?? '',
                                    'to' => $_GET['to'] ?? '',
                                ];
                                $totalRows = $complaint->countAll($filters);
                                $complains = $complaint->getAll($filters, $limit, $offset);

                                if($complains['success']) {
                                    $result = $complains['data'];
                                    foreach($result as $row) {
                                        $statusClass = '';
                                        switch($row['status']) {
                                            case 'open': $statusClass = 'status-open'; break;
                                            case 'investigating': $statusClass = 'status-investigating'; break;
                                            case 'resolved': $statusClass = 'status-resolved'; break;
                                            case 'closed': $statusClass = 'status-closed'; break;
                                        }
                                        $againstInfo = $row['complaint_against_type'];
                                        if ($row['complaint_against_id']) {
                                            $againstInfo .= ' #' . $row['complaint_against_id'];
                                        }

                                        echo "
                                        <tr>
                                            <td>{$row['id']}</td>
                                            <td>" . htmlspecialchars(substr($row['description'], 0, 50)) . "...</td>
                                            <td>{$row['complainant_name']} (ID: {$row['complainant_id']})</td>
                                            <td>{$againstInfo}</td>
                                            <td><a href='#' class='order-link'>{$row['order_id']}</a></td>
                                            <td><span class='status-badge $statusClass'>" . ucfirst($row['status']) . "</span></td>
                                            <td>{$row['created_at']}</td>
                                            <td>
                                                <div class='action-buttons'>
                                                    <button class='btn btn-outline' onclick='viewComplaint({$row['id']})'>View</button>
                                                    <button class='btn btn-primary' onclick='resolveComplaint({$row['id']})'>Resolve</button>
                                                    <button class='btn btn-danger' onclick='deleteComplaint({$row['id']})'>Delete</button>
                                                </div>
                                            </td>
                                        </tr>
                                        ";
                                    };
                                }

                                ?>
                                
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
                        <span class="detail-value" id="view_id"></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Description:</span>
                        <span class="detail-value" id="view_description"></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Complainant:</span>
                        <span class="detail-value" id="view_complainant"></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Against:</span>
                        <span class="detail-value" id="view_against"></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Order ID:</span>
                        <span class="detail-value" id="view_order"></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Status:</span>
                        <span class="detail-value" id="view_status"></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Created:</span>
                        <span class="detail-value" id="view_created"></span>
                    </div>
                </div>

                <div class="admin-notes">
                    <div class="notes-header">Resolution Notes</div>
                    <div class="note-item">
                        <div id="view_notes"></div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-outline" onclick="closeModal('viewModal')">Close</button>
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
            fetch('handle/handle-complaints.php?action=get&id=' + id)
                .then(res => res.json())
                .then(data => {
                    if (data.ok) {
                        const c = data.data;
                        document.getElementById('view_id').textContent = '#' + c.id;
                        document.getElementById('view_description').textContent = c.description;
                        document.getElementById('view_complainant').textContent = c.complainant_name + ' (ID: ' + c.complainant_id + ')';
                        document.getElementById('view_against').textContent = c.complaint_against_type + ' (ID: ' + c.complaint_against_id + ')';
                        document.getElementById('view_order').textContent = c.order_id;
                        document.getElementById('view_status').textContent = c.status.charAt(0).toUpperCase() + c.status.slice(1);
                        document.getElementById('view_created').textContent = c.created_at;
                        document.getElementById('view_notes').textContent = c.admin_notes || 'No notes available.';
                        
                        document.getElementById('viewModal').style.display = 'block';
                    } else {
                        alert('Failed to fetch complaint details.');
                    }
                })
                .catch(err => {
                    console.error(err);
                    alert('Error fetching details.');
                });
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
            
            const fd = new FormData();
            fd.append('action', 'resolve');
            fd.append('id', id);
            fd.append('notes', notes);

            fetch('handle/handle-complaints.php', {
                method: 'POST',
                body: fd
            })
            .then(res => res.json())
            .then(data => {
                if (data.ok) {
                    alert('Complaint resolved successfully.');
                    window.location.reload();
                } else {
                    alert('Failed to resolve: ' + (data.errors ? data.errors.join('\n') : 'Unknown error'));
                }
            })
            .catch(err => {
                console.error(err);
                alert('Error resolving complaint.');
            });
        }

        // Delete Complaint
        function deleteComplaint(id) {
            if (confirm('Are you sure you want to delete this complaint? This action cannot be undone.')) {
                const fd = new FormData();
                fd.append('action', 'delete');
                fd.append('id', id);

                fetch('handle/handle-complaints.php', {
                    method: 'POST',
                    body: fd
                })
                .then(res => res.json())
                .then(data => {
                    if (data.ok) {
                        alert('Complaint deleted successfully.');
                        window.location.reload();
                    } else {
                        alert('Failed to delete: ' + (data.errors ? data.errors.join('\n') : 'Unknown error'));
                    }
                })
                .catch(err => {
                    console.error(err);
                    alert('Error deleting complaint.');
                });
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
    <script src="../assets/js/admin/table-filters.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof window.initTableFilters !== 'function') return;
            window.initTableFilters({
                bindings: [
                    { selector: '#searchComplaints', param: 'q' },
                    { selector: '#filterComplaintStatus', param: 'status' },
                    { selector: '#filterComplaintFrom', param: 'from' },
                    { selector: '#filterComplaintTo', param: 'to' }
                ],
                debounceMs: 350
            });
        });
    </script>
</body>
</html>
