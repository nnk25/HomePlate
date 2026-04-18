<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complaints - HomePlate</title>
    <link rel="stylesheet" href="../../../assets/css/customer/complaints.css" />
    <link rel="stylesheet" href="../../../assets/css/customer/orders.css">
</head>

<body>
    <?php 
        include "../../../includes/components/searchnav.php";
        require_once "../../../includes/Complaints.php"; 
        require_once "../../../includes/Auth.php";
        $auth = new Auth();
        $complaints = new Complaint();
        $session = $auth->isLoggedIn('customer');
        $userId = $session['user_id'];
        $userComplaints = $complaints->getByComplainantId($userId);
    ?>

    <div class="container" style="padding:1rem;">
        <div style="display: flex; justify-content: space-between; margin:2rem;">
            <div>
                <h1 style="margin-bottom:1rem;">My Complaints</h1>
                <p class="subtitle">Track and manage all your complaints</p>
            </div>
            <div style="margin:1.5rem 0;">
                <a href="add.php" class="btn btn-primary">
                    <button class="btn-action" style="display:inline-flex; align-items:center; gap:6px;">
                        + Submit New Complaint
                    </button>
                </a>
            </div>
        </div>
        <div class="">
            <?php
            $rows = [];
            if (!empty($userComplaints) && !empty($userComplaints['success']) && !empty($userComplaints['data'])) {
                $rows = $userComplaints['data'];
            }
        ?>

            <?php if (count($rows) < 1): ?>
            <div class="empty-notice">You have not submitted any complaints yet. <a href="add.php">Submit a
                    complaint</a></div>
            <?php else: ?>
            <div style="overflow-x:auto;margin: 2rem 0;">
                <table class="complaints-table" style="width:100%; border-collapse:collapse;">
                    <thead>
                        <tr style="text-align:left; border-bottom:1px solid #e6e6e6;">
                            <th style="padding:8px 12px;">Order</th>
                            <th style="padding:8px 12px;">Against</th>
                            <th style="padding:8px 12px;">Description</th>
                            <th style="padding:8px 12px;">Status</th>
                            <th style="padding:8px 12px;">Submitted</th>
                            <th style="padding:8px 12px;">Resolved</th>
                            <th style="padding:8px 12px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($rows as $r): ?>
                        <tr style="border-bottom:1px solid #f2f2f2;">

                            <td style="padding:10px 12px; vertical-align:top;">
                                <?php echo htmlspecialchars($r['order_id'] ?? ''); ?></td>
                            <td style="padding:10px 12px; vertical-align:top;">
                                <?php echo htmlspecialchars(ucfirst($r['complaint_against_type'] ?? '')); ?>
                                <?php echo htmlspecialchars($r['complaint_against_id'] ? '(' . $r['complaint_against_id'] . ')' : ''); ?>
                            </td>

                            <td
                                style="padding:10px 12px; vertical-align:top; max-width:360px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                                <?php echo htmlspecialchars(mb_strimwidth($r['description'] ?? '', 0, 160, '...')); ?>
                            </td>
                            <td style="padding:10px 12px; vertical-align:top;">
                                <span
                                    style="display:inline-block; padding:4px 8px; border-radius:6px; background:<?php echo ($r['status'] === 'resolved') ? '#daf5dd' : '#fff4ce'; ?>; color:#333; font-weight:600;">
                                    <?php echo htmlspecialchars(ucfirst($r['status'] ?? 'pending')); ?>
                                </span>
                            </td>
                            <td style="padding:10px 12px; vertical-align:top;">
                                <?php echo htmlspecialchars(date('Y-m-d H:i', strtotime($r['created_at'] ?? ''))); ?>
                            </td>
                            <td style="padding:10px 12px; vertical-align:top;">
                                <?php echo !empty($r['resolved_at']) ? htmlspecialchars(date('Y-m-d H:i', strtotime($r['resolved_at']))) : '-'; ?>
                            </td>

                            <!-- Complaint Detail Modal -->
                            <div id="complaintModal" class="modal"
                                style="display:none; position:fixed; z-index:1000; left:0; top:0; width:100%; height:100%; background:rgba(0,0,0,0.5); align-items:center; justify-content:center;">
                                <div class="modal-content"
                                    style="background:#fff; border-radius:8px; width:90%; max-width:800px; max-height:90%; overflow:auto; padding:1rem; position:relative;">
                                    <button id="closeComplaintModal"
                                        style="position:absolute; right:12px; top:12px; background:none; border:none; font-size:20px;">&times;</button>
                                    <div id="complaintModalBody">Loading...</div>
                                </div>
                            </div>
            </div>


            <script>
            document.addEventListener('DOMContentLoaded', function() {
                function openModal() {
                    document.getElementById('complaintModal').style.display = 'flex';
                }

                function closeModal() {
                    document.getElementById('complaintModal').style.display = 'none';
                }

                document.getElementById('closeComplaintModal').addEventListener('click', closeModal);
                document.getElementById('complaintModal').addEventListener('click', function(e) {
                    if (e.target === this) closeModal();
                });

                document.querySelectorAll('.view-complaint').forEach(function(btn) {
                    btn.addEventListener('click', function(e) {
                        e.preventDefault();
                        var id = this.dataset.id;
                        if (!id) return;
                        var body = document.getElementById('complaintModalBody');
                        body.innerHTML = 'Loading...';
                        openModal();
                        fetch('view.php?id=' + encodeURIComponent(id))
                            .then(function(res) {
                                return res.text();
                            })
                            .then(function(html) {
                                body.innerHTML = html;
                            })
                            .catch(function(err) {
                                body.innerHTML =
                                    '<div style="color:#b42318">Failed to load complaint.</div>';
                                console.error(err);
                            });
                    });
                });
            });
            </script>
            <td style="padding:10px 12px; vertical-align:top;">
                <a href="#">
                    <button class="btn btn-action-small view-complaint" href="#"
                        data-id="<?php echo htmlspecialchars($r['id']); ?>">View</button>
                </a>
            </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>



</body>

</html>